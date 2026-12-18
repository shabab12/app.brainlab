<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Routing\UrlGenerator;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Jetstream\HasTeams;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens;
    use HasFactory;
    use HasProfilePhoto;
    use HasTeams;
    use Notifiable;
    use TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $guarded = [];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'locale' => 'array'
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    protected $appends = [
        'profile_photo_url',
    ];

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function allowedLocale()
    {
        return $this->allowedAllLocale() || $this->locale[app()->getLocale()];
    }

    public function allowedAllLocale()
    {
        return true;
    }

    public function codes(): HasMany
    {
        return $this->hasMany(Code::class , 'counselor_id');
    }


    public function counselorInvitation(): HasMany
    {
        return $this->hasMany(QuizInvitation::class , 'counselor_id');
    }

    public function counselor(): BelongsTo
    {
        return $this->belongsTo(User::class , 'counselor_id');
    }

    public function students(): HasMany
    {
        return $this->hasMany(User::class , 'id');
    }

    public function availableQuizzes(): HasMany
    {
        return $this->hasMany(AvailableQuiz::class);
    }

    public function quizSubmissions(): HasMany
    {
        return $this->hasMany(QuizSubmission::class);
    }

    public function quizReports(): HasMany
    {
        return $this->hasMany(QuizReport::class);
    }

    public function code(): BelongsTo
    {
        return $this->belongsTo(Code::class);
    }

    public function getProfilePhotoPathAttribute($value): string|UrlGenerator|Application
    {
        return $value ?? 'avatar.png';
    }
}
