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
        Schema::create('user_profiles', function (Blueprint $table) {
               $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->string('image')->nullable();
                $table->date('dob')->nullable();
                $table->integer('age')->nullable();
                $table->string('gender')->nullable();
                $table->string('occupation')->nullable();
                $table->string('marital_status')->nullable();
                $table->integer('child_count')->nullable();
                $table->string('religion')->nullable();
                $table->string('location')->nullable();
                $table->string('citizenship')->nullable();
                $table->string('past_medical_status')->nullable();
                $table->string('past_medical_history_type')->nullable();
                $table->string('current_medical_status')->nullable();
                $table->string('current_medical_history_type')->nullable();
                $table->string('past_sugar_status')->nullable();
                $table->string('past_sugar_history')->nullable();
                $table->string('allergies_to')->nullable();
                $table->string('how_cause_allergies')->nullable();
                $table->string('previous_hospitalization')->nullable();
                $table->string('previous_hospitalization_location')->nullable();
                $table->string('blood_group')->nullable();
                $table->string('height')->nullable();
                $table->string('weight')->nullable();
                $table->string('medical_conditions')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_profiles');
    }
};
