<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ingredient extends Model
{
    protected $fillable = [
        'code',
        'name',
        'name_key',
        'unit',
        'stock',
        'min_stock',
        'price_per_unit',
        'price_updated_at',
    ];

    protected $casts = [
        'stock' => 'decimal:3',
        'min_stock' => 'decimal:3',
        'price_per_unit' => 'decimal:4',
        'price_updated_at' => 'datetime',
    ];

    public function recipeItems()
    {
        return $this->hasMany(RecipeItem::class);
    }

    public function stockIns()
    {
        return $this->hasMany(StockIn::class);
    }

    // Helper: bahan menipis jika stok <= batas minimum (Butir Wajib 2)
    public function isLowStock(): bool
    {
        return $this->stock <= $this->min_stock;
    }
}
