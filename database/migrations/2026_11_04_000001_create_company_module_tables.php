<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Company portal tables. Every step is guarded, so it is safe to run on a
 * database where some of these tables/columns already exist.
 */
return new class extends Migration
{
    private function addIfMissing(string $table, string $column, Closure $define): void
    {
        if (! Schema::hasColumn($table, $column)) {
            Schema::table($table, fn (Blueprint $t) => $define($t));
        }
    }

    public function up(): void
    {
        // ---- vehicles -------------------------------------------------
        if (! Schema::hasTable('vehicles')) {
            Schema::create('vehicles', function (Blueprint $t) {
                $t->id();
                $t->timestamps();
            });
        }
        $this->addIfMissing('vehicles', 'user_id',  fn ($t) => $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete());
        $this->addIfMissing('vehicles', 'name',     fn ($t) => $t->string('name')->nullable());
        $this->addIfMissing('vehicles', 'plate_no', fn ($t) => $t->string('plate_no', 20)->nullable());
        $this->addIfMissing('vehicles', 'type',     fn ($t) => $t->string('type', 20)->nullable()->default('Bus'));
        $this->addIfMissing('vehicles', 'seats',    fn ($t) => $t->unsignedSmallInteger('seats')->nullable()->default(45));
        $this->addIfMissing('vehicles', 'status',   fn ($t) => $t->string('status', 20)->nullable()->default('active'));

        // ---- routes, stops, fares ------------------------------------
        if (! Schema::hasTable('terminal_routes')) {
            Schema::create('terminal_routes', function (Blueprint $t) {
                $t->id();
                $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $t->string('origin');
                $t->string('destination');
                $t->timestamps();
            });
        }
        if (! Schema::hasTable('route_stops')) {
            Schema::create('route_stops', function (Blueprint $t) {
                $t->id();
                $t->foreignId('terminal_route_id')->constrained('terminal_routes')->cascadeOnDelete();
                $t->string('name');
                $t->unsignedSmallInteger('position')->default(0);
                $t->timestamps();
            });
        }
        if (! Schema::hasTable('route_fares')) {
            Schema::create('route_fares', function (Blueprint $t) {
                $t->id();
                $t->foreignId('route_stop_id')->constrained('route_stops')->cascadeOnDelete();
                $t->string('vehicle_type', 20);
                $t->decimal('amount', 8, 2)->nullable();
                $t->timestamps();
                $t->unique(['route_stop_id', 'vehicle_type']);
            });
        }

        // ---- drivers & conductors ------------------------------------
        if (! Schema::hasTable('staff')) {
            Schema::create('staff', function (Blueprint $t) {
                $t->id();
                $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $t->string('name');
                $t->string('role', 20);                       // Driver | Conductor
                $t->string('contact', 30);
                $t->string('license_no', 40)->nullable();
                $t->foreignId('terminal_route_id')->nullable()->constrained('terminal_routes')->nullOnDelete();
                $t->string('status', 20)->default('active');
                $t->timestamps();
            });
        }
        if (! Schema::hasTable('assignments')) {
            Schema::create('assignments', function (Blueprint $t) {
                $t->id();
                $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $t->foreignId('staff_id')->constrained('staff')->cascadeOnDelete();
                $t->foreignId('vehicle_id')->constrained('vehicles')->cascadeOnDelete();
                $t->foreignId('terminal_route_id')->constrained('terminal_routes')->cascadeOnDelete();
                $t->string('status', 20)->default('active');
                $t->timestamps();
            });
        }

        // ---- sales & fees --------------------------------------------
        if (! Schema::hasTable('sales_records')) {
            Schema::create('sales_records', function (Blueprint $t) {
                $t->id();
                $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $t->dateTime('recorded_at');
                $t->foreignId('terminal_route_id')->nullable()->constrained('terminal_routes')->nullOnDelete();
                $t->foreignId('vehicle_id')->nullable()->constrained('vehicles')->nullOnDelete();
                $t->string('type', 20);                        // ticket_sales | fees
                $t->unsignedInteger('quantity')->default(0);   // tickets sold (ticket_sales only)
                $t->decimal('amount', 10, 2);
                $t->string('status', 20)->default('completed'); // fees start as 'pending' (= owed)
                $t->timestamps();
            });
        }

        // ---- existing tables ----------------------------------------
        $this->addIfMissing('trips', 'user_id',           fn ($t) => $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete());
        $this->addIfMissing('trips', 'vehicle_id',        fn ($t) => $t->foreignId('vehicle_id')->nullable()->constrained('vehicles')->nullOnDelete());
        $this->addIfMissing('trips', 'terminal_route_id', fn ($t) => $t->foreignId('terminal_route_id')->nullable()->constrained('terminal_routes')->nullOnDelete());
        $this->addIfMissing('trips', 'standby_at',        fn ($t) => $t->timestamp('standby_at')->nullable());
        $this->addIfMissing('tickets', 'boarded_at',      fn ($t) => $t->timestamp('boarded_at')->nullable());
    }

    public function down(): void
    {
        foreach (['sales_records', 'assignments', 'staff', 'route_fares', 'route_stops', 'terminal_routes'] as $table) {
            Schema::dropIfExists($table);
        }
        // Columns added to existing tables are left in place on purpose.
    }
};
