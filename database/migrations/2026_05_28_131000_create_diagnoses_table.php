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
        Schema::create('diagnoses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('symptom_id')->constrained('sub_categories')->onDelete('cascade');
            $table->string('diagnosis');
            $table->text('associated_symptoms');
            $table->string('progression')->nullable();
            $table->string('severity')->nullable();
            $table->string('age')->nullable();
            $table->string('gender')->nullable();
            $table->text('risk_factors')->nullable();
            $table->timestamps();
        });
    }
 
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('diagnoses');
    }
};
