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
        Schema::create('oil_levels', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->integer('total_family_count')->nullable();
            $table->integer('adults_count')->nullable();
            $table->integer('child_count')->nullable();
            $table->json('child_age')->nullable();
            $table->integer('estimated_monthly_oil')->nullable();
            $table->float('perday_oil_usage')->nullable();
            $table->integer('real_time_monthly_oil')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('oil_levels');
    }
};
