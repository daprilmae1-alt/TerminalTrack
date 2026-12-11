<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('assignments', function (Blueprint $t) {
            if (! Schema::hasColumn('assignments', 'shift'))         $t->string('shift', 10)->nullable()->default('AM');
            if (! Schema::hasColumn('assignments', 'assigned_date')) $t->date('assigned_date')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('assignments', function (Blueprint $t) {
            foreach (['shift', 'assigned_date'] as $c) {
                if (Schema::hasColumn('assignments', $c)) $t->dropColumn($c);
            }
        });
    }
};