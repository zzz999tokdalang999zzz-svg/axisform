<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReviewImage extends Model
{
    protected $fillable = [
        'review_id',
        'image_path',
        'cloudinary_public_id',
        'display_order'
    ];

    // Relationship: Thuộc về 1 review
    public function review()
    {
        return $this->belongsTo(Review::class);
    }

    // Get full URL của ảnh
    public function getImageUrlAttribute()
    {
        return asset('storage/' . $this->image_path);
    }
}
