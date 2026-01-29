<?php

/**
 * Cloudinary Helper Functions
 * Sử dụng khi không có Cloudinary SDK
 */

if (!function_exists('cloudinary_url')) {
    /**
     * Generate Cloudinary image URL
     * 
     * @param string $publicId
     * @param array $options
     * @return string
     */
    function cloudinary_url($publicId, $options = []) {
        $cloudName = env('CLOUDINARY_CLOUD_NAME');
        
        if (empty($cloudName) || empty($publicId)) {
            return '';
        }

        $baseUrl = "https://res.cloudinary.com/{$cloudName}/image/upload";
        
        // Build transformation string
        $transformations = [];
        
        if (isset($options['width'])) {
            $transformations[] = "w_{$options['width']}";
        }
        
        if (isset($options['height'])) {
            $transformations[] = "h_{$options['height']}";
        }
        
        if (isset($options['crop'])) {
            $transformations[] = "c_{$options['crop']}";
        }
        
        if (isset($options['quality'])) {
            $transformations[] = "q_{$options['quality']}";
        }
        
        if (isset($options['fetch_format'])) {
            $transformations[] = "f_{$options['fetch_format']}";
        }
        
        if (isset($options['gravity'])) {
            $transformations[] = "g_{$options['gravity']}";
        }
        
        if (isset($options['radius'])) {
            $transformations[] = "r_{$options['radius']}";
        }
        
        if (isset($options['effect'])) {
            $transformations[] = "e_{$options['effect']}";
        }
        
        $transformationString = implode(',', $transformations);
        
        if (!empty($transformationString)) {
            return "{$baseUrl}/{$transformationString}/{$publicId}";
        }
        
        return "{$baseUrl}/{$publicId}";
    }
}

if (!function_exists('cloudinary_upload')) {
    /**
     * Upload image to Cloudinary
     * 
     * @param string $filePath
     * @param array $options
     * @return array|false
     */
    function cloudinary_upload($filePath, $options = []) {
        // Use config() which reads from environment variables properly
        $cloudName = config('cloudinary.cloud_name') ?? env('CLOUDINARY_CLOUD_NAME');
        $apiKey = config('cloudinary.api_key') ?? env('CLOUDINARY_API_KEY');
        $apiSecret = config('cloudinary.api_secret') ?? env('CLOUDINARY_API_SECRET');
        
        if (empty($cloudName) || empty($apiKey) || empty($apiSecret)) {
            \Log::error('Cloudinary credentials missing');
            return false;
        }
        
        if (!file_exists($filePath)) {
            return false;
        }
        
        $url = "https://api.cloudinary.com/v1_1/{$cloudName}/image/upload";
        
        $timestamp = time();
        $folder = $options['folder'] ?? 'uploads';
        
        // Generate signature - parameters must be sorted alphabetically
        $signatureParams = [
            'folder' => $folder,
            'timestamp' => $timestamp,
        ];
        
        ksort($signatureParams);
        $signatureString = http_build_query($signatureParams) . $apiSecret;
        $signature = sha1($signatureString);
        
        $postData = [
            'file' => new \CURLFile($filePath),
            'api_key' => $apiKey,
            'timestamp' => $timestamp,
            'folder' => $folder,
            'signature' => $signature,
        ];
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // For Windows/XAMPP
        curl_setopt($ch, CURLOPT_TIMEOUT, 30); // 30 seconds timeout
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10); // 10 seconds connection timeout
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);
        
        if ($curlError || $httpCode !== 200) {
            // Store error for debugging
            $GLOBALS['cloudinary_last_error'] = [
                'curl_error' => $curlError,
                'http_code' => $httpCode,
                'response' => $response,
                'url' => $url,
                'cloudinary_config' => [
                    'cloud_name' => $cloudName,
                    'has_api_key' => !empty($apiKey),
                    'has_api_secret' => !empty($apiSecret),
                ]
            ];
            \Log::error('Cloudinary upload failed', $GLOBALS['cloudinary_last_error']);
            return false;
        }
        
        return json_decode($response, true);
    }
}

if (!function_exists('cloudinary_delete')) {
    /**
     * Delete image from Cloudinary
     * 
     * @param string $publicId
     * @return bool
     */
    function cloudinary_delete($publicId) {
        $cloudName = env('CLOUDINARY_CLOUD_NAME');
        $apiKey = env('CLOUDINARY_API_KEY');
        $apiSecret = env('CLOUDINARY_API_SECRET');
        
        if (empty($cloudName) || empty($apiKey) || empty($apiSecret) || empty($publicId)) {
            return false;
        }
        
        $url = "https://api.cloudinary.com/v1_1/{$cloudName}/image/destroy";
        
        $timestamp = time();
        
        // Generate signature
        $signatureString = "public_id={$publicId}&timestamp={$timestamp}{$apiSecret}";
        $signature = sha1($signatureString);
        
        $postData = [
            'public_id' => $publicId,
            'api_key' => $apiKey,
            'timestamp' => $timestamp,
            'signature' => $signature,
        ];
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode === 200) {
            $result = json_decode($response, true);
            return isset($result['result']) && $result['result'] === 'ok';
        }
        
        return false;
    }
}

if (!function_exists('get_product_image_url')) {
    /**
     * Get optimized product image URL (supports both Cloudinary and local)
     * 
     * @param string|null $imagePath
     * @param string|null $size 'thumbnail'|'small'|'medium'|'large'
     * @return string
     */
    function get_product_image_url($imagePath, $size = null) {
        if (empty($imagePath)) {
            return asset('img/default-product.png');
        }
        
        // If it's a Cloudinary URL, optimize it
        if (str_starts_with($imagePath, 'http://') || str_starts_with($imagePath, 'https://')) {
            if (str_contains($imagePath, 'cloudinary.com')) {
                $sizes = [
                    'thumbnail' => 'w_150,h_150,c_fill,q_auto:good,f_auto',
                    'small' => 'w_300,h_300,c_fill,q_auto:good,f_auto',
                    'medium' => 'w_600,h_600,c_limit,q_auto:good,f_auto',
                    'large' => 'w_1200,h_1200,c_limit,q_auto:best,f_auto',
                ];
                
                $transformation = $sizes[$size] ?? 'q_auto:good,f_auto';
                
                // Insert transformation into URL (avoid duplicate if exists)
                if (!str_contains($imagePath, 'q_auto')) {
                    return str_replace('/upload/', '/upload/' . $transformation . '/', $imagePath);
                }
            }
            
            return $imagePath;
        }
        
        // Local image
        return asset('img/products/' . $imagePath);
    }
}
