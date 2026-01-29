<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SiteImage;

class SiteImageSeeder extends Seeder
{
    public function run(): void
    {
        // Clear existing data
        SiteImage::truncate();

        // Create banner images
        SiteImage::create([
            'type' => 'banner',
            'key' => 'banner_1',
            'title' => 'Nội thất hiện đại',
            'image_path' => asset('img/banner1.jpg'),
            'link' => route('products.index'),
            'order' => 1,
            'is_active' => true
        ]);

        SiteImage::create([
            'type' => 'banner',
            'key' => 'banner_2',
            'title' => 'Chất lượng cao cấp',
            'image_path' => asset('img/banner2.jpg'),
            'link' => route('products.index'),
            'order' => 2,
            'is_active' => true
        ]);

        SiteImage::create([
            'type' => 'banner',
            'key' => 'banner_3',
            'title' => 'Phong cách tối giản',
            'image_path' => asset('img/banner3.jpg'),
            'link' => route('products.index'),
            'order' => 3,
            'is_active' => true
        ]);

        // Create popup promotion
        SiteImage::create([
            'type' => 'popup',
            'key' => 'popup_promo',
            'title' => 'Khuyến mãi đặc biệt',
            'image_path' => asset('img/promo-banner.jpg'),
            'link' => route('products.index', ['sale' => 1]),
            'order' => 1,
            'is_active' => true
        ]);

        $this->command->info('✅ Đã tạo dữ liệu mẫu cho hình ảnh website!');
    }
}
