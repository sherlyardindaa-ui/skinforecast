<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BodyTemperatureLog extends Model
{
    protected $fillable = [
        'temperature',
        'unit',
        'measured_at',
    ];

    protected function casts(): array
    {
        return [
            'temperature' => 'decimal:1',
            'measured_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}