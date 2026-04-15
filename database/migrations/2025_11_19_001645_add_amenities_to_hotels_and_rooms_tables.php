<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('hotels', 'amenities')) {
            Schema::table('hotels', function (Blueprint $table) {
                $table->json('amenities')->nullable()->after('star_rating');
            });
        }

        if (!Schema::hasColumn('rooms', 'amenities')) {
            Schema::table('rooms', function (Blueprint $table) {
                $table->json('amenities')->nullable()->after('features');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('hotels', 'amenities')) {
            Schema::table('hotels', function (Blueprint $table) {
                $table->dropColumn('amenities');
            });
        }

        if (Schema::hasColumn('rooms', 'amenities')) {
            Schema::table('rooms', function (Blueprint $table) {
                $table->dropColumn('amenities');
            });
        }
    }
};
