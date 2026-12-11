<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            if (!Schema::hasColumn('users', 'phone'))      $t->string('phone')->nullable()->after('email');
            if (!Schema::hasColumn('users', 'gender'))     $t->string('gender')->nullable()->after('phone');
            if (!Schema::hasColumn('users', 'birth_date')) $t->date('birth_date')->nullable()->after('gender');
        });

        Schema::table('trips', function (Blueprint $t) {
            if (!Schema::hasColumn('trips', 'fare')) $t->decimal('fare', 8, 2)->default(250)->after('route');
        });

        Schema::table('tickets', function (Blueprint $t) {
            if (!Schema::hasColumn('tickets', 'user_id'))  $t->foreignId('user_id')->nullable()->after('id')->constrained()->nullOnDelete();
            if (!Schema::hasColumn('tickets', 'trip_id'))  $t->foreignId('trip_id')->nullable()->after('user_id')->constrained()->nullOnDelete();
            if (!Schema::hasColumn('tickets', 'seat_no'))  $t->string('seat_no', 8)->nullable()->after('trip_id');
        });

        Schema::table('complaints', function (Blueprint $t) {
            if (!Schema::hasColumn('complaints', 'user_id'))     $t->foreignId('user_id')->nullable()->after('id')->constrained()->nullOnDelete();
            if (!Schema::hasColumn('complaints', 'category'))    $t->string('category')->nullable()->after('subject');
            if (!Schema::hasColumn('complaints', 'description')) $t->text('description')->nullable()->after('category');
        });

        Schema::table('lost_items', function (Blueprint $t) {
            if (!Schema::hasColumn('lost_items', 'user_id'))  $t->foreignId('user_id')->nullable()->after('id')->constrained()->nullOnDelete();
            if (!Schema::hasColumn('lost_items', 'category')) $t->string('category')->nullable()->after('item');
            if (!Schema::hasColumn('lost_items', 'location')) $t->string('location')->nullable()->after('category');
            if (!Schema::hasColumn('lost_items', 'found_on')) $t->date('found_on')->nullable()->after('location');
        });
    }

    public function down(): void
    {
        Schema::table('lost_items', function (Blueprint $t) {
            if (Schema::hasColumn('lost_items', 'user_id')) $t->dropConstrainedForeignId('user_id');
            $cols = array_filter(['category', 'location', 'found_on'], fn ($c) => Schema::hasColumn('lost_items', $c));
            if ($cols) $t->dropColumn($cols);
        });

        Schema::table('complaints', function (Blueprint $t) {
            if (Schema::hasColumn('complaints', 'user_id')) $t->dropConstrainedForeignId('user_id');
            $cols = array_filter(['category', 'description'], fn ($c) => Schema::hasColumn('complaints', $c));
            if ($cols) $t->dropColumn($cols);
        });

        Schema::table('tickets', function (Blueprint $t) {
            if (Schema::hasColumn('tickets', 'trip_id')) $t->dropConstrainedForeignId('trip_id');
            if (Schema::hasColumn('tickets', 'user_id')) $t->dropConstrainedForeignId('user_id');
            if (Schema::hasColumn('tickets', 'seat_no')) $t->dropColumn('seat_no');
        });

        Schema::table('trips', function (Blueprint $t) {
            if (Schema::hasColumn('trips', 'fare')) $t->dropColumn('fare');
        });

        Schema::table('users', function (Blueprint $t) {
            $cols = array_filter(['phone', 'gender', 'birth_date'], fn ($c) => Schema::hasColumn('users', $c));
            if ($cols) $t->dropColumn($cols);
        });
    }
};