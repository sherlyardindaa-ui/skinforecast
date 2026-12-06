<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PrivacySetting extends Model
{
    protected $fillable = [
        'private_tracking_enabled',
        'enabled_at',
    ];

    protected function casts(): array
    {
        return [
            'private_tracking_enabled' => 'boolean',
            'enabled_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}