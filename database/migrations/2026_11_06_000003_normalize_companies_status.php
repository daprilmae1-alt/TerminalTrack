<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Himuon nga text (VARCHAR) ang companies.status ug i-normalize ang daan nga values
     * ngadto sa: pending, active, suspended.
     */
    public function up(): void
    {
        if (! Schema::hasTable('companies') || ! Schema::hasColumn('companies', 'status')) {
            return;
        }

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE companies MODIFY status VARCHAR(20) NOT NULL DEFAULT 'pending'");
        }

        DB::statement("UPDATE companies SET status = LOWER(status)");
        DB::statement("UPDATE companies SET status = 'suspended' WHERE status IN ('inactive','disabled','blocked','rejected')");
        DB::statement("UPDATE companies SET status = 'active' WHERE status NOT IN ('pending','active','suspended')");
    }

    public function down(): void
    {
        // Gituyo nga walay gibalik.
    }
};
