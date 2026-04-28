<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = [
        'quiz_id',
        'type',
        'question_text',
        'question_image',
        'video_url',
        'marks',
        'order',
        'is_required'
    ];

    protected $casts = [
        'marks' => 'integer',
        'is_required' => 'boolean',
    ];

    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }

    public function options()
    {
        return $this->hasMany(Option::class)->orderBy('order');
    }

    public function answers()
    {
        return $this->hasMany(Answer::class);
    }

    public function getQuestionHandler()
    {
        return app('QuestionHandler')->getHandler($this->type);
    }
}
