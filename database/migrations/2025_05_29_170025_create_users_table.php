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
            $table->bigIncrements('id');
            
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->integer('otp_token')->nullable();
            $table->timestamp('otp_time')->nullable();
            $table->string('image', 200)->nullable();
            $table->integer('status')->nullable();
            $table->text('password')->nullable();

            $table->text('height')->nullable();
            $table->text('weight')->nullable();
            $table->text('target_weight')->nullable();

            $table->string('gender', 11)->nullable();
            $table->string('goal', 55)->nullable();
            $table->integer('age')->nullable();
            $table->string('focus_area', 60)->nullable();
            $table->string('injury', 11)->nullable();
            $table->string('equipment', 60)->nullable();
            $table->string('workoutarea', 60)->nullable();
            $table->string('fitness_level', 60)->nullable();
            $table->string('workout_routine', 60)->nullable();
            $table->text('workout_plans')->nullable();
            $table->integer('profile_compl_status')->nullable();
            $table->text('country')->nullable();

            $table->enum('role', ['admin', 'user'])->default('user');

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
