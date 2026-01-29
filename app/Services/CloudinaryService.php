<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;

class CloudinaryService
{
    public function __construct()
    {
        // Using helper functions - no initialization needed
    }

    /**
     * Upload image to Cloudinary
     * 
     * @param UploadedFile $file
     * @param string $folder
     * @param array $options
     * @return array ['url' => string, 'public_id' => string]
     */
    public function uploadImage(UploadedFile $file, string $folder = 'products', array $options = []): array
    {
        try {
            $options['folder'] = $folder;
            
            // Upload using helper function
            $result = cloudinary_upload($file->getRealPath(), $options);

            if (!$result) {
                throw new \Exception('Cloudinary upload failed');
            }

            return [
                'url' => $result['secure_url'],
                'public_id' => $result['public_id'],
            ];
        } catch (\Exception $e) {
            Log::error('Cloudinary upload error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Delete image from Cloudinary
     * 
     * @param string $publicId
     * @return bool
     */
    public function deleteImage(string $publicId): bool
    {
        try {
            if (empty($publicId)) {
                return false;
            }

            return cloudinary_delete($publicId);
        } catch (\Exception $e) {
            Log::error('Cloudinary delete error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get optimized image URL with transformations
     * 
     * @param string $publicId
     * @param array $transformations
     * @return string
     */
    public function getImageUrl(string $publicId, array $transformations = []): string
    {
        try {
            $defaultTransformations = [
                'quality' => 'auto',
                'fetch_format' => 'auto',
            ];

            $transformations = array_merge($defaultTransformations, $transformations);

            return cloudinary_url($publicId, $transformations);
        } catch (\Exception $e) {
            Log::error('Cloudinary getUrl error: ' . $e->getMessage());
            return '';
        }
    }

    /**
     * Get responsive image URL (for different screen sizes)
     * 
     * @param string $publicId
     * @param string $size ('thumbnail'|'small'|'medium'|'large')
     * @return string
     */
    public function getResponsiveUrl(string $publicId, string $size = 'medium'): string
    {
        $sizes = [
            'thumbnail' => ['width' => 150, 'height' => 150, 'crop' => 'fill'],
            'small' => ['width' => 300, 'height' => 300, 'crop' => 'fill'],
            'medium' => ['width' => 600, 'height' => 600, 'crop' => 'limit'],
            'large' => ['width' => 1200, 'height' => 1200, 'crop' => 'limit'],
        ];

        $transformation = $sizes[$size] ?? $sizes['medium'];

        return $this->getImageUrl($publicId, $transformation);
    }

    /**
     * Upload multiple images
     * 
     * @param array $files
     * @param string $folder
     * @return array
     */
    public function uploadMultiple(array $files, string $folder = 'products'): array
    {
        $results = [];

        foreach ($files as $file) {
            if ($file instanceof UploadedFile) {
                $results[] = $this->uploadImage($file, $folder);
            }
        }

        return $results;
    }

    /**
     * Delete multiple images
     * 
     * @param array $publicIds
     * @return array
     */
    public function deleteMultiple(array $publicIds): array
    {
        $results = [];

        foreach ($publicIds as $publicId) {
            $results[$publicId] = $this->deleteImage($publicId);
        }

        return $results;
    }
}
