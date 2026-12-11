<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('terminal_fees')) {
            return;
        }

        Schema::create('terminal_fees', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id')->nullable()->index();
            $table->unsignedBigInteger('vehicle_id')->nullable()->index();
            $table->dateTime('fee_date');
            $table->string('fee_type', 50);
            $table->string('route', 150)->nullable();
            $table->decimal('amount', 10, 2);
            $table->string('status', 20)->default('pending');   // pending | paid
            $table->string('notes', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('terminal_fees');
    }
};