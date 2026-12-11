<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Who posted the announcement (null = posted by admin)
        if (! Schema::hasColumn('announcements', 'user_id')) {
            Schema::table('announcements', function (Blueprint $t) {
                $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            });
        }

        // Allow the 'inactive' status; new companies start inactive until their first login
        DB::statement("ALTER TABLE companies MODIFY status VARCHAR(20) NOT NULL DEFAULT 'inactive'");
    }

    public function down(): void
    {
        if (Schema::hasColumn('announcements', 'user_id')) {
            Schema::table('announcements', function (Blueprint $t) {
                $t->dropConstrainedForeignId('user_id');
            });
        }

        DB::statement("ALTER TABLE companies MODIFY status VARCHAR(20) NOT NULL DEFAULT 'pending'");
    }
};
