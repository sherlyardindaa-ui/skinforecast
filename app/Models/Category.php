<?php

namespace App\Models;

use App\Models\Concerns\TracksAdmin;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use TracksAdmin;

    protected $fillable = [
        'name',
        'slug',
        'step_order',
        'use_morning',
        'use_night',
    ];

    protected function casts(): array
    {
        return [
            'step_order' => 'integer',
            'use_morning' => 'boolean',
            'use_night' => 'boolean',
        ];
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function scopeForTime(Builder $query, string $time): Builder
    {
        return $query->where($time === 'night' ? 'use_night' : 'use_morning', true);
    }

    public function timeLabel(): string
    {
        return match (true) {
            $this->use_morning && $this->use_night => 'Pagi & malam',
            $this->use_morning => 'Pagi',
            $this->use_night => 'Malam',
            default => '-',
        };
    }
}