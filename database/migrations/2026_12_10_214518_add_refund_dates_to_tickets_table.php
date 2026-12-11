<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $t) {
            if (! Schema::hasColumn('tickets', 'cancelled_at')) $t->timestamp('cancelled_at')->nullable();
            if (! Schema::hasColumn('tickets', 'refunded_at'))  $t->timestamp('refunded_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $t) {
            foreach (['cancelled_at', 'refunded_at'] as $col) {
                if (Schema::hasColumn('tickets', $col)) $t->dropColumn($col);
            }
        });
    }
};
