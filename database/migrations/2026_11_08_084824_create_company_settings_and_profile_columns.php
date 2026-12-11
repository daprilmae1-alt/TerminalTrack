<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Profile columns (only added if missing)
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'phone'))        $table->string('phone', 30)->nullable();
            if (!Schema::hasColumn('users', 'company_name')) $table->string('company_name')->nullable();
            if (!Schema::hasColumn('users', 'address'))      $table->string('address')->nullable();
        });

        Schema::create('company_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();

            $table->boolean('notify_trips')->default(true);
            $table->boolean('notify_unassigned')->default(true);
            $table->boolean('notify_daily')->default(true);

            $table->string('language', 10)->default('en');
            $table->string('timezone', 64)->default('Asia/Manila');
            $table->string('currency', 5)->default('PHP');
            $table->string('date_format', 20)->default('M j, Y');

            $table->string('default_range', 20)->default('last_7');
            $table->foreignId('default_route_id')->nullable();
            $table->unsignedSmallInteger('rows_per_page')->default(10);
            $table->boolean('include_fees')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('company_settings');
    }
};