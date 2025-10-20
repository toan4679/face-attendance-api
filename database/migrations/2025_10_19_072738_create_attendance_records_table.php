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
        Schema::create('attendance_records', function (Blueprint $table) {
            $table->id('record_id');
            $table->unsignedBigInteger('session_id');
            $table->unsignedBigInteger('student_id');

            $table->foreign('session_id')->references('session_id')->on('attendance_sessions')->cascadeOnDelete();
            $table->foreign('student_id')->references('student_id')->on('students')->cascadeOnDelete();

            $table->dateTime('attendance_time')->nullable();
            $table->enum('status', ['Present', 'Absent', 'Late'])->default('Absent');
            $table->boolean('verified_by_face')->default(true);
            $table->float('confidence_score')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance_records');
    }
};
