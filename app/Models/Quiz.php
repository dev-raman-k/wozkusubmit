<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    protected $fillable = ['title', 'description', 'total_marks', 'is_published'];

    public function questions()
    {
        return $this->hasMany(Question::class)->orderBy('order');
    }

    public function attempts()
    {
        return $this->hasMany(Attempt::class);
    }

    public function submittedAttempts()
    {
        return $this->attempts()->where('is_submitted', true);
    }

    public function getTotalMarks()
    {
        return $this->questions()->sum('marks');
    }
}
