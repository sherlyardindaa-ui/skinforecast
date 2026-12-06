<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SkinJournal extends Model
{
    protected $fillable = [
        'entry_date',
        'oil_score',
        'dryness_score',
        'redness_score',
        'acne_score',
        'routine_used',
        'notes',
        'photo_path',
    ];

    protected function casts(): array
    {
        return [
            'entry_date' => 'date',
            'oil_score' => 'integer',
            'dryness_score' => 'integer',
            'redness_score' => 'integer',
            'acne_score' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scoreSummary(): string
    {
        return "Minyak {$this->oil_score} · Kering {$this->dryness_score} · Merah {$this->redness_score} · Jerawat {$this->acne_score}";
    }
}