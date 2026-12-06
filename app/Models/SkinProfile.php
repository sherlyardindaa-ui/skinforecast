<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SkinProfile extends Model
{
    public const SKIN_TYPES = [
        'berminyak' => 'Berminyak',
        'kering' => 'Kering',
        'kombinasi' => 'Kombinasi',
        'normal' => 'Normal',
        'sensitif' => 'Sensitif',
    ];

    public const SKIN_TYPE_DESCRIPTIONS = [
        'berminyak' => 'Kulit cenderung mengilap.',
        'kering' => 'Kulit terasa kencang atau kasar.',
        'kombinasi' => 'Berminyak di T-zone, normal di area lain.',
        'normal' => 'Terasa seimbang dan nyaman.',
        'sensitif' => 'Mudah bereaksi atau kemerahan.',
    ];

    public const CONCERNS = [
        'jerawat' => 'Jerawat',
        'minyak_berlebih' => 'Minyak berlebih',
        'kemerahan' => 'Kemerahan',
        'kulit_kering' => 'Kulit kering',
        'lainnya' => 'Lainnya',
    ];

    protected $fillable = [
        'skin_type',
        'concerns',
        'city',
        'latitude',
        'longitude',
        'monthly_budget',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'concerns' => 'array',
            'monthly_budget' => 'integer',
            'completed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isComplete(): bool
    {
        return $this->completed_at !== null;
    }

    public function skinTypeLabel(): ?string
    {
        return self::SKIN_TYPES[$this->skin_type] ?? null;
    }

    public function concernLabels(): array
    {
        return collect($this->concerns ?? [])
            ->map(fn ($key) => self::CONCERNS[$key] ?? $key)
            ->all();
    }
}