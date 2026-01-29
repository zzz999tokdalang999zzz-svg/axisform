<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes; // Enable Soft Delete
    
    protected $table = 'products'; // Chỉ định tên bảng (mặc định Laravel sẽ dùng 'products')

    protected $fillable = [
        'anh_sanpham',
        'cloudinary_public_id',
        'loai_sanpham',
        'thuong_hieu',
        'ten_sanpham',
        'kich_thuoc',
        'chat_lieu',
        'gia',
        'gia_goc',
        'mo_ta',
        'so_luong',
        'sold_count',
        'rating_avg',
        'rating_count',
        'is_new',
        'free_ship',
        'loai_hien_thi'
    ];

    protected $casts = [
        'gia' => 'decimal:2',
        'gia_goc' => 'decimal:2',
        'so_luong' => 'integer',
        'sold_count' => 'integer',
        'rating_avg' => 'decimal:2',
        'rating_count' => 'integer',
        'is_new' => 'boolean',
        'free_ship' => 'boolean',
        'deleted_at' => 'datetime' // Cast deleted_at to datetime
    ];

    protected $dates = ['deleted_at']; // Soft delete column

    // Relationships
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function approvedReviews()
    {
        return $this->hasMany(Review::class)->where('status', 'approved');
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function wishlistUsers()
    {
        return $this->belongsToMany(User::class, 'wishlists')->withTimestamps();
    }

    public function flashSale()
    {
        return $this->hasOne(FlashSale::class);
    }

    public function activeFlashSale()
    {
        return $this->hasOne(FlashSale::class)->ongoing();
    }

    // Helper methods
    
    public function hasActiveFlashSale(): bool
    {
        return $this->activeFlashSale()->exists();
    }

    public function getFlashSalePrice(): ?float
    {
        $flashSale = $this->activeFlashSale;
        if ($flashSale) {
            return $flashSale->calculateDiscountedPrice($this->gia);
        }
        return null;
    }

    public function getDisplayPrice(): float
    {
        return $this->getFlashSalePrice() ?? $this->gia;
    }
    public function getAverageRatingAttribute()
    {
        return $this->approvedReviews()->avg('rating') ?? 0;
    }

    public function getTotalReviewsAttribute()
    {
        return $this->approvedReviews()->count();
    }

    public function getSalePercentageAttribute()
    {
        if ($this->gia_goc && $this->gia_goc > $this->gia) {
            return round((($this->gia_goc - $this->gia) / $this->gia_goc) * 100);
        }
        return 0;
    }

    public function getIsOnSaleAttribute()
    {
        return $this->gia_goc && $this->gia_goc > $this->gia;
    }

    // Relationships with OrderItems (for sales reports)
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Get total revenue (including deleted products)
    public function getTotalRevenueAttribute()
    {
        return $this->orderItems()->sum(\DB::raw('price * quantity'));
    }

    // Get total sold count (including deleted products)
    public function getTotalSoldAttribute()
    {
        return $this->orderItems()->sum('quantity');
    }
}
