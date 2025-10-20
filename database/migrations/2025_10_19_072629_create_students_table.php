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
        Schema::create('students', function (Blueprint $table) {
            $table->id('student_id');
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('user_id')->on('users')->cascadeOnDelete();

            $table->string('student_code', 20)->unique();
            $table->string('full_name', 100);
            $table->enum('gender', ['Nam', 'Nữ'])->nullable();
            $table->string('class_name', 50)->nullable();
            $table->date('dob')->nullable();
            $table->string('email_school', 100)->nullable();
            $table->string('phone', 20)->nullable();

            $table->unsignedBigInteger('face_id')->nullable();
            $table->foreign('face_id')->references('face_id')->on('face_data')->nullOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
