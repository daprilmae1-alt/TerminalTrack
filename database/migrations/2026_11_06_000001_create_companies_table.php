<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Kung naa nay companies table nimo, ayaw ni i-run; gamita ra ang
        // "add missing columns" nga bahin sa ubos.
        if (! Schema::hasTable('companies')) {
            Schema::create('companies', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('contact_person')->nullable();
                $table->string('contact_number', 50)->nullable();
                $table->string('email')->unique();
                $table->string('address')->nullable();
                // pending = bag-ong nag-register, wala pa na-approve sa admin
                $table->enum('status', ['pending', 'active', 'suspended'])->default('pending');
                $table->timestamps();
            });
            return;
        }

        Schema::table('companies', function (Blueprint $table) {
            if (! Schema::hasColumn('companies', 'contact_person')) $table->string('contact_person')->nullable();
            if (! Schema::hasColumn('companies', 'contact_number')) $table->string('contact_number', 50)->nullable();
            if (! Schema::hasColumn('companies', 'address'))        $table->string('address')->nullable();
            if (! Schema::hasColumn('companies', 'status'))         $table->string('status', 20)->default('pending');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
