<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQuestionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quiz_id');
            $table->string('question')->nullable();
            $table->integer('order')->nullable();
            $table->foreignId('domain_id')->nullable();
            $table->foreignId('symbol_id')->nullable();
            $table->string('most_phrase')->nullable();
            $table->string('least_phrase')->nullable();
            $table->foreignId('skill_id')->nullable();
            $table->json('answers')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('questions');
    }
}
