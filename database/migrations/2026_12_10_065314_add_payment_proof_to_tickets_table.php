<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $t) {
            if (! Schema::hasColumn('tickets', 'payment_proof')) $t->string('payment_proof')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $t) {
            if (Schema::hasColumn('tickets', 'payment_proof')) $t->dropColumn('payment_proof');
        });
    }
};