<?php

namespace App\Models;

use App\Models\Concerns\TracksAdmin;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ActiveIngredient extends Model
{
    use TracksAdmin;

    protected $fillable = [
        'name',
        'slug',
        'description',
    ];

    public function rulesAsA(): HasMany
    {
        return $this->hasMany(IngredientRule::class, 'ingredient_a_id');
    }

    public function rulesAsB(): HasMany
    {
        return $this->hasMany(IngredientRule::class, 'ingredient_b_id');
    }
}