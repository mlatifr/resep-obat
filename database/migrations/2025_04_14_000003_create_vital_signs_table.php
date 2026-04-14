<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vital_signs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('examination_id')->nullable()->constrained('examinations')->onDelete('cascade');
            $table->decimal('height', 5, 2)->nullable(); // cm
            $table->decimal('weight', 5, 2)->nullable(); // kg
            $table->integer('systole')->nullable(); // mmHg
            $table->integer('diastole')->nullable(); // mmHg
            $table->integer('heart_rate')->nullable(); // bpm
            $table->integer('respiration_rate')->nullable(); // rpm
            $table->decimal('temperature', 5, 2)->nullable(); // Celsius
            $table->string('blood_type')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vital_signs');
    }
};
