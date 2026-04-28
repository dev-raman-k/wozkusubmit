<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateQuestionsTable extends Migration
{
    public function up()
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('quiz_id');
            $table->string('type'); // binary, single_choice, multiple_choice, number_input, text_input
            $table->longText('question_text');
            $table->string('question_image')->nullable();
            $table->string('video_url')->nullable();
            $table->integer('marks')->default(1);
            $table->integer('order')->default(0);
            $table->boolean('is_required')->default(true);
            $table->timestamps();

            $table->foreign('quiz_id')->references('id')->on('quizzes')->onDelete('cascade');
            $table->index('type');
        });
    }

    public function down()
    {
        Schema::dropIfExists('questions');
    }
}
