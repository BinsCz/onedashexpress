<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FlashSale extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'starts_at',
        'ends_at',
        'flash_price',
        'stock_limit',
        'sold_count',
        'is_active',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'flash_price' => 'decimal:2',
        'stock_limit' => 'integer',
        'sold_count' => 'integer',
        'is_active' => 'boolean',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function getRemainingStockAttribute(): int
    {
        return max(0, (int) $this->stock_limit - (int) $this->sold_count);
    }
}

