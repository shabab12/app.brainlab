<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AnswerSubmission extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function quizSubmission(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(QuizSubmission::class);
    }

    public function answer(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Answer::class);
    }

    public function question():BelongsTo
    {
        return $this->belongsTo(Question::class);
    }
}
