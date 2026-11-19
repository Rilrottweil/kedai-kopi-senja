<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $fillable = [
        'code',
        'name',
        'category',
        'price',
        'is_active',
    ];

    protected $casts = [
        'price' => 'integer',
        'is_active' => 'boolean',
    ];

    public function recipeItems()
    {
        return $this->hasMany(RecipeItem::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Hitung HPP dari takaran resep x harga bahan (Butir Wajib 8)
    public function getHppAttribute(): float
    {
        return (float) $this->recipeItems->sum(function ($item) {
            return $item->quantity * ($item->ingredient->price_per_unit ?? 0);
        });
    }

    // Hitung Margin keuntungan
    public function getMarginAttribute(): float
    {
        return $this->price - $this->hpp;
    }

    // Cek apakah bahan cukup untuk 1 porsi (Butir Wajib 5 - Otomatis Habis)
    public function isAvailable(): bool
    {
        if (! $this->is_active || $this->recipeItems->isEmpty()) {
            return false;
        }

        foreach ($this->recipeItems as $recipe) {
            if ($recipe->ingredient && $recipe->ingredient->stock < $recipe->quantity) {
                return false;
            }
        }

        return true;
    }
}
