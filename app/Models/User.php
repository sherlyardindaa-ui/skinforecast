<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'birth_date',
        'google_id',
        'avatar',
        'privacy_consent_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'birth_date' => 'date',
            'privacy_consent_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function homeRoute(): string
    {
        return $this->isAdmin() ? route('admin.dashboard') : route('dashboard');
    }

    public function skinProfile(): HasOne
    {
        return $this->hasOne(SkinProfile::class);
    }

    public function photoAnalyses(): HasMany
    {
        return $this->hasMany(PhotoAnalysis::class);
    }

    public function skinJournals(): HasMany
    {
        return $this->hasMany(SkinJournal::class);
    }

    public function privacySetting(): HasOne
    {
        return $this->hasOne(PrivacySetting::class);
    }

    public function bodyTemperatureLogs(): HasMany
    {
        return $this->hasMany(BodyTemperatureLog::class);
    }

    public function menstrualCycles(): HasMany
    {
        return $this->hasMany(MenstrualCycle::class);
    }
}