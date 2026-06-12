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
        Schema::create('associated_symptoms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('symptom_id')->constrained('sub_categories')->onDelete('cascade');
            $table->string('associated_symptom');
            $table->timestamps();
        });
    }
 
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('associated_symptoms');
    }
};
