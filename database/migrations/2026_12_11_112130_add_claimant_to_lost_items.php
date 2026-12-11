<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lost_items', function (Blueprint $t) {
            if (! Schema::hasColumn('lost_items', 'claimant_name'))    $t->string('claimant_name')->nullable();
            if (! Schema::hasColumn('lost_items', 'claimant_contact')) $t->string('claimant_contact', 30)->nullable();
            if (! Schema::hasColumn('lost_items', 'claimed_by'))       $t->unsignedBigInteger('claimed_by')->nullable();
            if (! Schema::hasColumn('lost_items', 'claimed_at'))       $t->timestamp('claimed_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('lost_items', function (Blueprint $t) {
            $t->dropColumn(['claimant_name', 'claimant_contact']);
        });
    }
};