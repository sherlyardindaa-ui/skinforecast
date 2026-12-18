<?php

namespace App\Models;

use App\Models\Concerns\TracksAdmin;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use TracksAdmin;

    protected $fillable = [
        'category_id',
        'name',
        'brand',
        'price',
        'bpom_number',
        'description',
        'image_path',
        'skin_types',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'skin_types' => 'array',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // Produk yang cocok untuk tipe kulit tertentu (skin_types kosong = cocok untuk semua)
    public function scopeSuitableFor(Builder $query, ?string $skinType): Builder
    {
        if (! $skinType) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($skinType) {
            $q->whereNull('skin_types')
                ->orWhereJsonLength('skin_types', 0)
                ->orWhereJsonContains('skin_types', $skinType);
        });
    }

    public function formattedPrice(): string
    {
        return 'Rp '.number_format($this->price, 0, ',', '.');
    }

    public function imageUrl(): ?string
    {
        return $this->image_path ? asset('storage/'.ltrim($this->image_path, '/')) : null;
    }
}