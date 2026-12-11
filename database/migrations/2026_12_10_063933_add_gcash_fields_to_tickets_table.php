<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $t) {
            if (! Schema::hasColumn('tickets', 'payer_number'))      $t->string('payer_number', 20)->nullable();
            if (! Schema::hasColumn('tickets', 'payment_reference')) $t->string('payment_reference', 32)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $t) {
            foreach (['payer_number', 'payment_reference'] as $col) {
                if (Schema::hasColumn('tickets', $col)) $t->dropColumn($col);
            }
        });
    }
};