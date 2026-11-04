<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Company portal tables + the extra columns that link companies to your trips / bookings / routes. */
return new class extends Migration {
    public function up(): void
    {
        Schema::create('companies', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();   // owner login
            $t->string('name');
            $t->string('status')->default('Pending');                                // Pending | Active | Suspended
            $t->timestamps();
        });

        Schema::create('vehicles', function (Blueprint $t) {
            $t->id();
            $t->foreignId('company_id')->constrained()->cascadeOnDelete();
            $t->string('name');
            $t->string('plate_no');
            $t->string('type')->default('Bus');                                      // Bus | Van
            $t->unsignedSmallInteger('seats')->default(45);
            $t->string('status')->default('Active');                                 // Active | Inactive
            $t->timestamps();
        });

        Schema::create('personnel', function (Blueprint $t) {                        // drivers & conductors
            $t->id();
            $t->foreignId('company_id')->constrained()->cascadeOnDelete();
            $t->string('name');
            $t->string('role');                                                      // Driver | Conductor
            $t->string('contact');
            $t->string('license_no')->nullable();
            $t->foreignId('bus_route_id')->nullable()->constrained()->nullOnDelete();
            $t->string('status')->default('Active');
            $t->timestamps();
        });

        Schema::create('assignments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('company_id')->constrained()->cascadeOnDelete();
            $t->foreignId('personnel_id')->constrained('personnel')->cascadeOnDelete();
            $t->foreignId('vehicle_id')->constrained()->cascadeOnDelete();
            $t->foreignId('bus_route_id')->constrained()->cascadeOnDelete();
            $t->string('status')->default('Active');
            $t->timestamps();
        });

        Schema::create('route_stops', function (Blueprint $t) {
            $t->id();
            $t->foreignId('bus_route_id')->constrained()->cascadeOnDelete();
            $t->string('name');
            $t->unsignedSmallInteger('sort')->default(0);                            // 0 = origin, last = destination
        });

        Schema::create('fares', function (Blueprint $t) {
            $t->id();
            $t->foreignId('company_id')->constrained()->cascadeOnDelete();
            $t->foreignId('route_stop_id')->constrained()->cascadeOnDelete();
            $t->string('vehicle_type');
            $t->decimal('amount', 8, 2)->default(0);
            $t->unique(['company_id', 'route_stop_id', 'vehicle_type']);
        });

        Schema::create('transactions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('company_id')->constrained()->cascadeOnDelete();
            $t->foreignId('bus_route_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('vehicle_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('booking_id')->nullable()->constrained()->nullOnDelete();
            $t->string('type');                                                      // Ticket Sales | Fees
            $t->decimal('amount', 10, 2);
            $t->string('status')->default('Completed');                              // Completed | Pending (fee owed) | Cancelled
            $t->dateTime('occurred_at');
            $t->timestamps();
        });

        // These three tables must already exist (see database/migrations_optional if they don't).
        Schema::table('bus_routes', function (Blueprint $t) {
            if (! Schema::hasColumn('bus_routes', 'company_id')) { $t->foreignId('company_id')->nullable()->constrained()->nullOnDelete(); }
        });

        Schema::table('trips', function (Blueprint $t) {
            if (! Schema::hasColumn('trips', 'company_id')) { $t->foreignId('company_id')->nullable()->constrained()->nullOnDelete(); }
            if (! Schema::hasColumn('trips', 'vehicle_id')) { $t->foreignId('vehicle_id')->nullable()->constrained()->nullOnDelete(); }
            if (! Schema::hasColumn('trips', 'boarding_status')) { $t->string('boarding_status')->default('Scheduled'); }   // Scheduled | Standby | About to depart | Departed
            if (! Schema::hasColumn('trips', 'standby_at')) { $t->dateTime('standby_at')->nullable(); }
        });

        Schema::table('bookings', function (Blueprint $t) {
            if (! Schema::hasColumn('bookings', 'fare')) { $t->decimal('fare', 8, 2)->nullable(); }
            if (! Schema::hasColumn('bookings', 'boarded_at')) { $t->dateTime('boarded_at')->nullable(); }
        });
    }

    public function down(): void
    {
        Schema::table('bookings', fn (Blueprint $t) => $t->dropColumn(['fare', 'boarded_at']));
        Schema::table('trips', function (Blueprint $t) {
            $t->dropConstrainedForeignId('company_id');
            $t->dropConstrainedForeignId('vehicle_id');
            $t->dropColumn(['boarding_status', 'standby_at']);
        });
        Schema::table('bus_routes', fn (Blueprint $t) => $t->dropConstrainedForeignId('company_id'));
        foreach (['transactions', 'fares', 'route_stops', 'assignments', 'personnel', 'vehicles', 'companies'] as $tb) {
            Schema::dropIfExists($tb);
        }
    }
};
