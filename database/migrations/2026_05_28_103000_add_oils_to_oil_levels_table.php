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
        if (!Schema::hasColumn('oil_levels', 'oils')) {
            Schema::table('oil_levels', function (Blueprint $table) {
                $table->json('oils')->nullable()->after('real_time_monthly_oil');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('oil_levels', 'oils')) {
            Schema::table('oil_levels', function (Blueprint $table) {
                $table->dropColumn('oils');
            });
        }
    }
};
