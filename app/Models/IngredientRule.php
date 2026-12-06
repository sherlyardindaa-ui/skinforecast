<?php

namespace App\Models;

use App\Models\Concerns\TracksAdmin;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IngredientRule extends Model
{
    use TracksAdmin;

    public const STATUSES = [
        'aman' => 'Aman',
        'hati_hati' => 'Hati-hati',
        'dipisah' => 'Dipisah',
    ];

    protected $fillable = [
        'ingredient_a_id',
        'ingredient_b_id',
        'status',
        'reason',
        'usage_guide',
    ];

    protected static function booted(): void
    {
        // Urutan pasangan selalu dinormalkan: a < b
        static::saving(function (self $rule) {
            if ($rule->ingredient_a_id > $rule->ingredient_b_id) {
                [$rule->ingredient_a_id, $rule->ingredient_b_id] = [$rule->ingredient_b_id, $rule->ingredient_a_id];
            }
        });
    }

    public static function findForPair(int $first, int $second): ?self
    {
        [$a, $b] = $first <= $second ? [$first, $second] : [$second, $first];

        return static::where('ingredient_a_id', $a)
            ->where('ingredient_b_id', $b)
            ->first();
    }

    public function ingredientA(): BelongsTo
    {
        return $this->belongsTo(ActiveIngredient::class, 'ingredient_a_id');
    }

    public function ingredientB(): BelongsTo
    {
        return $this->belongsTo(ActiveIngredient::class, 'ingredient_b_id');
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }
}