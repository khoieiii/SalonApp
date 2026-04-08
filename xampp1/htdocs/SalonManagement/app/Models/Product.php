<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'name', 'description', 'category', 'brand',
        'price', 'stock_quantity', 'min_stock', 'unit', 'is_active',
    ];

    protected $casts = [
        'price'           => 'decimal:0',
        'stock_quantity'  => 'integer',
        'min_stock'       => 'integer',
        'is_active'       => 'boolean',
    ];

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function primaryImage()
    {
        return $this->hasOne(ProductImage::class)->orderByRaw('is_primary DESC, sort_order ASC');
    }

    public function isLowStock(): bool
    {
        return $this->stock_quantity <= $this->min_stock;
    }

    public function scopeActive($q)
    {
        return $q->where('is_active', true);
    }

    public function scopeInCategory($q, string $cat)
    {
        return $q->where('category', $cat);
    }

    public function scopeHair($q)  { return $q->where('category', 'hair'); }
    public function scopeNail($q)  { return $q->where('category', 'nail'); }
    public function scopeSkincare($q) { return $q->where('category', 'skincare'); }
}
