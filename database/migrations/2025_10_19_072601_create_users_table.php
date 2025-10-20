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
       Schema::create('users', function (Blueprint $table) {
    $table->id('user_id');
    $table->string('username', 50)->unique();
    $table->string('name', 100)->nullable();
    $table->string('email', 100)->unique()->nullable();
    $table->string('password', 255);
    $table->unsignedBigInteger('role_id');
    $table->foreign('role_id')->references('role_id')->on('roles')->cascadeOnDelete();
    $table->rememberToken();
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
