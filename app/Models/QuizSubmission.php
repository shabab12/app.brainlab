<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @property HasMany $answerSubmissions
 * @property BelongsTo $quiz
 * @property BelongsTo $user
 * @property int $id
 * @property int $quiz_id
 * @property int $user_id
 */
class QuizSubmission extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'skill_json' => 'array',
    ];



    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    public function availableQuiz(): BelongsTo
    {
        return $this->belongsTo(AvailableQuiz::class);
    }

    public function answerSubmissions(): HasMany
    {
        return $this->hasMany(AnswerSubmission::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function quizReport(): HasOne
    {
        return $this->hasOne(QuizReport::class);
    }
}
