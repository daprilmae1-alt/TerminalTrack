<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Ang account sa company (users table) kinahanglan konektado sa companies table.
        if (Schema::hasTable('users') && ! Schema::hasColumn('users', 'company_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->foreignId('company_id')->nullable()->constrained('companies')->nullOnDelete();
            });
        }

        // Ang vehicles kinahanglan sad nahisakop sa usa ka company.
        if (Schema::hasTable('vehicles') && ! Schema::hasColumn('vehicles', 'company_id')) {
            Schema::table('vehicles', function (Blueprint $table) {
                $table->foreignId('company_id')->nullable()->constrained('companies')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        foreach (['users', 'vehicles'] as $t) {
            if (Schema::hasTable($t) && Schema::hasColumn($t, 'company_id')) {
                Schema::table($t, function (Blueprint $table) use ($t) {
                    $table->dropConstrainedForeignId('company_id');
                });
            }
        }
    }
};
