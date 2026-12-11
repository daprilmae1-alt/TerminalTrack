<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('terminal_routes', function (Blueprint $t) {
            if (! Schema::hasColumn('terminal_routes', 'distance_km')) $t->unsignedInteger('distance_km')->nullable();
            if (! Schema::hasColumn('terminal_routes', 'status'))      $t->string('status', 20)->default('active');
        });
    }

    public function down(): void
    {
        Schema::table('terminal_routes', function (Blueprint $t) {
            foreach (['distance_km', 'status'] as $c) {
                if (Schema::hasColumn('terminal_routes', $c)) $t->dropColumn($c);
            }
        });
    }
};