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
        Schema::create('classes', function (Blueprint $table) {
            $table->id('class_id');
            $table->string('class_name', 50);
            $table->unsignedBigInteger('subject_id');
            $table->unsignedBigInteger('lecturer_id');

            $table->foreign('subject_id')->references('subject_id')->on('subjects')->cascadeOnDelete();
            $table->foreign('lecturer_id')->references('lecturer_id')->on('lecturers')->cascadeOnDelete();

            $table->string('semester', 20)->nullable();
            $table->string('year', 10)->nullable();
            $table->string('room', 50)->nullable();
            $table->string('schedule', 100)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('classes');
    }
};
