<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class QuizReport extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function symbolReport(): BelongsTo
    {
        return $this->belongsTo(SymbolReport::class);
    }

    public function domainReport(): BelongsTo
    {
        return $this->belongsTo(DomainReport::class);
    }

    public function skillReport(): BelongsTo
    {
        return $this->belongsTo(SkillReport::class);
    }

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    public function quizSubmission(): BelongsTo
    {
        return $this->belongsTo(QuizSubmission::class);
    }
}

