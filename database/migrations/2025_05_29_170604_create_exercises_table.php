<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
 
    public function up(): void
    {
        Schema::create('exercises', function (Blueprint $table) {
            $table->increments('exercise_id');
            $table->string('exercise_title', 150);
            $table->string('exercise_gender', 11)->nullable();
            $table->text('exercise_goal')->nullable();
            $table->string('exercise_workoutarea', 150)->nullable();
            $table->integer('exercise_minage')->nullable();
            $table->integer('exercise_maxage')->nullable();
            $table->text('exercise_calories')->nullable();
            $table->string('exercise_injury', 150)->nullable();
            $table->string('exercise_reps', 50);
            $table->string('exercise_sets', 50);
            $table->string('exercise_rest', 50);
            $table->integer('exercise_equipment');
            $table->text('week_day')->nullable();
            $table->integer('exercise_level');
            $table->string('exercise_image', 150);
            $table->string('exercise_video', 250);
            $table->string('exercise_image_link', 255)->nullable();
            $table->text('exercise_tips');
            $table->text('exercise_instructions');
            $table->string('video', 500)->nullable();

            $table->timestamps();
        });
    }

  
    public function down(): void
    {
        Schema::dropIfExists('exercises');
    }
};
