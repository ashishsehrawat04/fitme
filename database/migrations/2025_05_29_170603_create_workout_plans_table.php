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
       Schema::create('workouts', function (Blueprint $table) {
            $table->increments('workout_id');
            $table->string('workout_title', 150)->nullable();
            $table->text('workout_description')->nullable();
            $table->integer('workout_goal')->nullable();
            $table->integer('workout_level')->nullable();
            $table->integer('workout_bodypart')->nullable();
            $table->string('workout_gender', 200)->nullable();
            $table->integer('workout_minage')->nullable();
            $table->integer('workout_maxage')->nullable();
            $table->string('workout_injury', 150)->nullable();
            $table->string('workout_area', 150)->nullable();
            $table->integer('workout_equipment')->nullable();
            $table->string('workout_duration', 150)->nullable();
            $table->string('workout_status', 11)->nullable();
            $table->string('workout_price', 11)->default('free');
            $table->string('workout_image', 150)->nullable();
            $table->string('workout_image_link', 255)->nullable();
            $table->integer('total_workout_like')->default(0);
            $table->integer('total_workout_views')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('workout_plans');
    }
};
