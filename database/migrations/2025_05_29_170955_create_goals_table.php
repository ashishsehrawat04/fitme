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
       Schema::create('goals', function (Blueprint $table) {
            $table->increments('goal_id');
            $table->string('goal_title', 150);
            $table->text('gender')->nullable();
            $table->string('goal_image_link', 150)->nullable();
            $table->string('goal_image', 150);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('goals');
    }
};
