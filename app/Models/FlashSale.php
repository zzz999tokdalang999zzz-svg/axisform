<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class FlashSale extends Model
{
    protected $fillable = [
        'product_id',
        'discount_percentage',
        'start_time',
        'end_time',
        'is_active'
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'discount_percentage' => 'decimal:2',
        'is_active' => 'boolean'
    ];

    /**
     * Relationship với Product
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Scope: Chỉ lấy flash sale đang active
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope: Flash sale đang diễn ra (trong khoảng thời gian)
     */
    public function scopeOngoing($query)
    {
        $now = Carbon::now();
        return $query->where('is_active', true)
                    ->where('start_time', '<=', $now)
                    ->where('end_time', '>=', $now);
    }

    /**
     * Kiểm tra flash sale có đang diễn ra không
     */
    public function isOngoing(): bool
    {
        $now = Carbon::now();
        return $this->is_active 
            && $this->start_time <= $now 
            && $this->end_time >= $now;
    }

    /**
     * Tính giá sau khi giảm
     */
    public function calculateDiscountedPrice(float $originalPrice): float
    {
        $discount = ($originalPrice * $this->discount_percentage) / 100;
        return max(0, $originalPrice - $discount);
    }
}
