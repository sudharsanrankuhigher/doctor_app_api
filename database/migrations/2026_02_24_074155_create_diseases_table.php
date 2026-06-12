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
        Schema::create('diseases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('disease_name');
            $table->string('secondary_symptom');
            $table->string('tertiary_symptom');
            $table->string('duration');
            $table->string('progression');
            $table->string('intensity');
            $table->enum('alcohol_use',['yes','no']);
            $table->enum('smoking',['yes','no']);
            $table->enum('hypertens',['yes','no']);
            $table->enum('diabetes',['yes','no']);
            $table->string('diet_type');
            $table->decimal('probability',5,2);
            $table->text('reason');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('diseases');
    }
};
