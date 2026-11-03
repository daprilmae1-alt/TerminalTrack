<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $t) {
            $t->id();
            $t->string('plate_no')->unique();
            $t->string('type');                       // Bus, Van, Mini-bus, Multicab
            $t->string('model')->nullable();
            $t->unsignedSmallInteger('capacity')->default(0);
            // active, on_trip, loading, on_queue, available, inactive
            $t->string('status')->default('active');
            $t->timestamps();
        });

        Schema::create('trips', function (Blueprint $t) {
            $t->id();
            $t->foreignId('vehicle_id')->constrained()->cascadeOnDelete();
            $t->string('route');                      // e.g. "Surigao - Butuan"
            $t->date('trip_date');
            $t->time('departure_time');
            // active, on_trip, loading, pending, on_queue, departed, cancelled
            $t->string('status')->default('pending');
            $t->timestamps();
            $t->index(['trip_date', 'status']);
        });

        Schema::create('tickets', function (Blueprint $t) {
            $t->id();
            $t->string('ticket_no')->unique();
            $t->string('passenger_name');
            $t->string('route');
            $t->decimal('amount', 10, 2);
            $t->string('payment_method')->default('Cash');
            $t->string('status')->default('confirmed'); // confirmed, boarded, cancelled
            $t->timestamp('issued_at');
            $t->timestamps();
            $t->index('issued_at');
        });

        Schema::create('fee_collections', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->decimal('amount', 10, 2);
            $t->date('collected_on');
            $t->timestamps();
            $t->index('collected_on');
        });

        Schema::create('complaints', function (Blueprint $t) {
            $t->id();
            $t->string('complaint_no')->unique();
            $t->string('passenger_name');
            $t->string('subject');
            $t->string('status')->default('open');   // open, pending, resolved
            $t->timestamps();
        });

        Schema::create('lost_items', function (Blueprint $t) {
            $t->id();
            $t->string('reference_no')->unique();
            $t->string('item');
            $t->string('passenger_name')->nullable();
            $t->string('status')->default('found');  // found, pending, claimed
            $t->timestamps();
        });

        Schema::create('announcements', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->text('message');
            $t->string('type')->default('Info');
            $t->string('status')->default('active'); // active, inactive
            $t->timestamp('published_at');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['announcements','lost_items','complaints','fee_collections','tickets','trips','vehicles'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
