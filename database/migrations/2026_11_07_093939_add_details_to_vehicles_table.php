<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vehicles', function (Blueprint $table) {
            if (! Schema::hasColumn('vehicles', 'make_model'))        $table->string('make_model', 100)->nullable();
            if (! Schema::hasColumn('vehicles', 'year_manufactured')) $table->unsignedSmallInteger('year_manufactured')->nullable();
            if (! Schema::hasColumn('vehicles', 'fuel_type'))         $table->string('fuel_type', 30)->nullable();
            if (! Schema::hasColumn('vehicles', 'route'))             $table->string('route', 150)->nullable();
            if (! Schema::hasColumn('vehicles', 'description'))       $table->text('description')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('vehicles', function (Blueprint $table) {
            $table->dropColumn(['make_model', 'year_manufactured', 'fuel_type', 'route', 'description']);
        });
    }
};