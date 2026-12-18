<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Skill extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function skillReports(): BelongsToMany
    {
        return $this->belongsToMany(SkillReport::class);
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class);
    }
}
