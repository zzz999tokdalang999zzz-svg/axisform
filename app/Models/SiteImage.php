<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteImage extends Model
{
    protected $fillable = [
        'type',
        'key',
        'title',
        'image_path',
        'link',
        'order',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order', 'asc');
    }

    // Helpers
    public static function getBanners()
    {
        return self::active()->byType('banner')->ordered()->get();
    }

    public static function getPopup()
    {
        return self::active()->byType('popup')->first();
    }

    public static function getFlashSaleBanner()
    {
        return self::active()->byType('flash_sale')->first();
    }
}
