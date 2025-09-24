<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'name', 'description', 'buying_price', 'selling_price', 'quantity', 'image', 'shop_id'
    ];

    protected $casts = [
        'buying_price' => 'decimal:2',
        'selling_price' => 'decimal:2',
    ];

    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class);
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    public function getProfitPerUnitAttribute()
    {
        return $this->selling_price - $this->buying_price;
    }

    public function getTotalValueAttribute()
    {
        return $this->quantity * $this->buying_price;
    }
}