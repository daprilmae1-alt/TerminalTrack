<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $t) {
            if (!Schema::hasColumn('tickets', 'payment_method')) {
                $t->string('payment_method', 20)->nullable();   // gcash | cash
            }
            if (!Schema::hasColumn('tickets', 'payment_status')) {
                $t->string('payment_status', 20)->nullable();   // paid | unpaid
            }
            if (!Schema::hasColumn('tickets', 'paid_at')) {
                $t->timestamp('paid_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $t) {
            if (Schema::hasColumn('tickets', 'paid_at')) {
                $t->dropColumn('paid_at');
            }
        });
    }
};