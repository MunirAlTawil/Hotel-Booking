<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Check if column exists, then modify or add it
        if (Schema::hasColumn('users', 'role')) {
            // Use raw SQL to ensure the enum column is properly defined
            // This handles MySQL's strict enum requirements
            DB::statement("ALTER TABLE `users` MODIFY COLUMN `role` ENUM('admin', 'hotel', 'user') NOT NULL DEFAULT 'user'");
        } else {
            // Add the column if it doesn't exist
            Schema::table('users', function (Blueprint $table) {
                $table->enum('role', ['admin', 'hotel', 'user'])->default('user')->after('password');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
