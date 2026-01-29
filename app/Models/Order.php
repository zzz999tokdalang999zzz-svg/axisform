<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'order_number',
        'customer_name',
        'customer_email',
        'customer_phone',
        'shipping_province',
        'shipping_district',
        'shipping_ward',
        'shipping_address',
        'subtotal',
        'shipping_fee',
        'shipping_method',
        'district',
        'province',
        'distance_km',
        'discount',
        'total',
        'payment_method',
        'payment_status',
        'status',
        'customer_note',
        'admin_note',
        'confirmed_at',
        'shipped_at',
        'delivered_at',
        'cancelled_at',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'shipping_fee' => 'decimal:2',
        'discount' => 'decimal:2',
        'total' => 'decimal:2',
        'confirmed_at' => 'datetime',
        'shipped_at' => 'datetime',
        'delivered_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function couponUsage()
    {
        return $this->hasOne(CouponUsage::class);
    }

    public function coupon()
    {
        return $this->hasOneThrough(Coupon::class, CouponUsage::class, 'order_id', 'id', 'id', 'coupon_id');
    }

    // Helper methods
    public function getStatusLabelAttribute()
    {
        $labels = [
            'pending' => 'Chờ xác nhận',
            'confirmed' => 'Đã xác nhận',
            'processing' => 'Đang xử lý',
            'shipping' => 'Đang giao hàng',
            'delivered' => 'Đã giao hàng',
            'completed' => 'Hoàn thành',
            'cancelled' => 'Đã hủy',
            'refunded' => 'Đã hoàn tiền',
        ];
        return $labels[$this->status] ?? $this->status;
    }

    public function getPaymentStatusLabelAttribute()
    {
        $labels = [
            'pending' => 'Chờ thanh toán',
            'paid' => 'Đã thanh toán',
            'failed' => 'Thất bại',
            'refunded' => 'Đã hoàn tiền',
        ];
        return $labels[$this->payment_status] ?? $this->payment_status;
    }

    public function getPaymentMethodLabelAttribute()
    {
        $labels = [
            'cod' => '💵 Thanh toán khi nhận hàng (COD)',
            'bank_transfer' => '🏦 Chuyển khoản ngân hàng',
            'pos' => '💳 Quẹt thẻ khi nhận hàng',
            'vnpay' => 'VNPay',
            'momo' => 'MoMo',
            'zalopay' => 'ZaloPay',
        ];
        return $labels[$this->payment_method] ?? $this->payment_method;
    }

    public function getShippingMethodLabelAttribute()
    {
        $labels = [
            'free' => '� Miễn phí giao hàng & lắp đặt',
            'contact' => '📞 Liên hệ báo giá vận chuyển',
            'pickup' => '🏪 Nhận tại cửa hàng/Kho',
            'standard' => '🚚 Giao hàng tiêu chuẩn',
        ];
        return $labels[$this->shipping_method] ?? $this->shipping_method;
    }

    public function getNotesAttribute()
    {
        return $this->customer_note;
    }
}
