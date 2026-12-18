<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SymbolReport extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function symbols(): BelongsToMany
    {
        return $this->belongsToMany(Symbol::class);
    }

    public function quizReports(): HasMany
    {
        return $this->hasMany(QuizReport::class);
    }
}
