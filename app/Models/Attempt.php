<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attempt extends Model
{
    protected $fillable = ['quiz_id', 'user_identifier', 'started_at', 'submitted_at', 'total_score', 'is_submitted'];

    protected $casts = [
        'started_at' => 'datetime',
        'submitted_at' => 'datetime',
        'is_submitted' => 'boolean',
    ];

    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }

    public function answers()
    {
        return $this->hasMany(Answer::class);
    }

    public function getAnswersForQuestion($questionId)
    {
        return $this->answers()->where('question_id', $questionId)->first();
    }

    public function calculateScore()
    {
        $score = $this->answers()->sum('marks_obtained');
        $this->total_score = $score;
        $this->save();
        return $score;
    }
}
