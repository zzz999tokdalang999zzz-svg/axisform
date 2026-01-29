<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Coupon extends Model
{
    protected $fillable = [
        'code',
        'description',
        'type',
        'value',
        'min_order_amount',
        'max_discount_amount',
        'max_uses',
        'used_count',
        'max_uses_per_user',
        'is_active',
        'starts_at',
        'expires_at',
    ];

    protected $casts = [
        'value' => 'decimal:2',
        'min_order_amount' => 'decimal:2',
        'max_discount_amount' => 'decimal:2',
        'is_active' => 'boolean',
        'starts_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    /**
     * Check if coupon is valid
     */
    public function isValid()
    {
        // Check if active
        if (!$this->is_active) {
            return ['valid' => false, 'message' => 'Mã giảm giá không còn hiệu lực'];
        }

        // Check start date
        if ($this->starts_at && Carbon::now()->isBefore($this->starts_at)) {
            return ['valid' => false, 'message' => 'Mã giảm giá chưa có hiệu lực'];
        }

        // Check expiry date
        if ($this->expires_at && Carbon::now()->isAfter($this->expires_at)) {
            return ['valid' => false, 'message' => 'Mã giảm giá đã hết hạn'];
        }

        // Check max uses
        if ($this->max_uses && $this->used_count >= $this->max_uses) {
            return ['valid' => false, 'message' => 'Mã giảm giá đã hết lượt sử dụng'];
        }

        return ['valid' => true];
    }

    /**
     * Check if user can use this coupon
     */
    public function canBeUsedBy($userId)
    {
        $userUsageCount = $this->usages()->where('user_id', $userId)->count();
        
        if ($userUsageCount >= $this->max_uses_per_user) {
            return ['valid' => false, 'message' => 'Bạn đã sử dụng mã giảm giá này'];
        }

        return ['valid' => true];
    }

    /**
     * Check if coupon can be applied to order
     */
    public function canApplyToOrder($orderAmount)
    {
        if ($orderAmount < $this->min_order_amount) {
            return [
                'valid' => false,
                'message' => 'Đơn hàng tối thiểu ' . number_format($this->min_order_amount, 0, ',', '.') . 'đ'
            ];
        }

        return ['valid' => true];
    }

    /**
     * Calculate discount amount for order
     */
    public function calculateDiscount($orderAmount)
    {
        if ($this->type === 'percent') {
            $discount = $orderAmount * ($this->value / 100);
            
            // Cap at max_discount_amount if set
            if ($this->max_discount_amount && $discount > $this->max_discount_amount) {
                $discount = $this->max_discount_amount;
            }
        } else {
            // Fixed amount
            $discount = $this->value;
            
            // Don't exceed order amount
            if ($discount > $orderAmount) {
                $discount = $orderAmount;
            }
        }

        return round($discount, 2);
    }

    /**
     * Get formatted discount value
     */
    public function getFormattedValueAttribute()
    {
        if ($this->type === 'percent') {
            return $this->value . '%';
        }
        return number_format($this->value, 0, ',', '.') . 'đ';
    }

    /**
     * Get status label
     */
    public function getStatusLabelAttribute()
    {
        if (!$this->is_active) {
            return '<span style="color: #999;">Ngừng hoạt động</span>';
        }

        if ($this->expires_at && Carbon::now()->isAfter($this->expires_at)) {
            return '<span style="color: #d32f2f;">Hết hạn</span>';
        }

        if ($this->max_uses && $this->used_count >= $this->max_uses) {
            return '<span style="color: #f57c00;">Hết lượt</span>';
        }

        return '<span style="color: #4caf50;">Đang hoạt động</span>';
    }

    /**
     * Relationships
     */
    public function usages()
    {
        return $this->hasMany(CouponUsage::class);
    }

    public function orders()
    {
        return $this->hasManyThrough(Order::class, CouponUsage::class);
    }
}

