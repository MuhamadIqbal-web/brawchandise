<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'name', 'slug', 'description', 'price',
        'stock', 'sizes', 'image', 'is_active', 'is_bestseller',
    ];

    protected $casts = [
        'sizes' => 'array',
        'is_active' => 'boolean',
        'is_bestseller' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getPriceFormattedAttribute(): string
{
    return 'Rp '.number_format($this->price, 0, ',', '.');
}

public function getImageUrlAttribute(): ?string
{
    return $this->image ? asset('storage/'.$this->image) : null;
}
}