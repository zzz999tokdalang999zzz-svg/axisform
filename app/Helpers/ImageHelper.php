<?php

namespace App\Helpers;

class ImageHelper
{
    /**
     * Get optimized Cloudinary image URL with auto format and quality
     */
    public static function getOptimizedUrl($imageUrl, $transformation = 'thumbnail')
    {
        if (empty($imageUrl)) {
            return asset('img/placeholder.jpg');
        }

        // If it's already a full URL (Cloudinary), optimize it
        if (str_contains($imageUrl, 'res.cloudinary.com')) {
            // Add optimization parameters
            $url = str_replace('/upload/', '/upload/f_auto,q_auto:good/', $imageUrl);
            
            // Add transformation based on context
            switch ($transformation) {
                case 'thumbnail':
                    $url = str_replace('/f_auto,q_auto:good/', '/c_fill,w_300,h_300,f_auto,q_auto:good/', $url);
                    break;
                case 'card':
                    $url = str_replace('/f_auto,q_auto:good/', '/c_fill,w_400,h_400,f_auto,q_auto:good/', $url);
                    break;
                case 'detail':
                    $url = str_replace('/f_auto,q_auto:good/', '/c_limit,w_800,h_800,f_auto,q_auto:good/', $url);
                    break;
                case 'hero':
                    $url = str_replace('/f_auto,q_auto:good/', '/c_limit,w_1200,h_800,f_auto,q_auto:good/', $url);
                    break;
            }
            
            return $url;
        }

        // If it's a local path, return as asset
        return asset('storage/' . $imageUrl);
    }

    /**
     * Get responsive srcset for images
     */
    public static function getResponsiveSrcset($imageUrl)
    {
        if (empty($imageUrl) || !str_contains($imageUrl, 'res.cloudinary.com')) {
            return null;
        }

        $srcset = [
            str_replace('/upload/', '/upload/w_400,f_auto,q_auto/', $imageUrl) . ' 400w',
            str_replace('/upload/', '/upload/w_800,f_auto,q_auto/', $imageUrl) . ' 800w',
            str_replace('/upload/', '/upload/w_1200,f_auto,q_auto/', $imageUrl) . ' 1200w',
        ];

        return implode(', ', $srcset);
    }

    /**
     * Generate placeholder for lazy loading
     */
    public static function getPlaceholder($width = 300, $height = 300)
    {
        return "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 {$width} {$height}'%3E%3Crect fill='%23f0f0f0' width='{$width}' height='{$height}'/%3E%3C/svg%3E";
    }
}
