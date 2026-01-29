<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = [
        'user_id',
        'product_id',
        'order_id',
        'rating',
        'comment',
        'images',
        'status',
        'admin_note',
    ];

    protected $casts = [
        'rating' => 'integer',
        'images' => 'array',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Relationship: Có nhiều ảnh
    public function images()
    {
        return $this->hasMany(ReviewImage::class)->orderBy('display_order');
    }

    // Helper methods
    public function getStarsHtmlAttribute()
    {
        $html = '';
        for ($i = 1; $i <= 5; $i++) {
            if ($i <= $this->rating) {
                $html .= '⭐';
            } else {
                $html .= '☆';
            }
        }
        return $html;
    }
}
