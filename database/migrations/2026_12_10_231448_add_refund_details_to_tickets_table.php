<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $cols = [
        'refund_gcash_name', 'refund_gcash_number', 'refund_gcash_qr',
        'refund_reference', 'refund_proof',
    ];

    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $t) {
            if (! Schema::hasColumn('tickets', 'refund_gcash_name'))   $t->string('refund_gcash_name')->nullable();
            if (! Schema::hasColumn('tickets', 'refund_gcash_number')) $t->string('refund_gcash_number', 20)->nullable();
            if (! Schema::hasColumn('tickets', 'refund_gcash_qr'))     $t->string('refund_gcash_qr')->nullable();
            if (! Schema::hasColumn('tickets', 'refund_reference'))    $t->string('refund_reference', 30)->nullable();
            if (! Schema::hasColumn('tickets', 'refund_proof'))        $t->string('refund_proof')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $t) {
            foreach ($this->cols as $c) {
                if (Schema::hasColumn('tickets', $c)) $t->dropColumn($c);
            }
        });
    }
};