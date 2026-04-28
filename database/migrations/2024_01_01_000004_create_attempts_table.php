<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAttemptsTable extends Migration
{
    public function up()
    {
        Schema::create('attempts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('quiz_id');
            $table->string('user_identifier'); // Can be email, name, or session ID for non-authenticated users
            $table->dateTime('started_at');
            $table->dateTime('submitted_at')->nullable();
            $table->integer('total_score')->default(0);
            $table->boolean('is_submitted')->default(false);
            $table->timestamps();

            $table->foreign('quiz_id')->references('id')->on('quizzes')->onDelete('cascade');
            $table->index('user_identifier');
            $table->index('is_submitted');
        });
    }

    public function down()
    {
        Schema::dropIfExists('attempts');
    }
}
