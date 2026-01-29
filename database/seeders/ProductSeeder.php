<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'anh_sanpham' => 'nike-air-max.jpg',
                'loai_sanpham' => 'Giày thể thao',
                'thuong_hieu' => 'Nike',
                'ten_sanpham' => 'Nike Air Max 270',
                'kich_thuoc' => '39, 40, 41, 42, 43',
                'chat_lieu' => 'Vải mesh, đế cao su',
                'gia' => 2500000,
                'mo_ta' => 'Giày thể thao Nike Air Max 270 với công nghệ đệm khí tiên tiến, mang lại sự thoải mái tối đa cho người mặc. Thiết kế năng động, phù hợp cho hoạt động thể thao và đi bộ hàng ngày.',
                'so_luong' => 50
            ],
            [
                'anh_sanpham' => 'adidas-ultraboost.jpg',
                'loai_sanpham' => 'Giày chạy bộ',
                'thuong_hieu' => 'Adidas',
                'ten_sanpham' => 'Adidas Ultraboost 22',
                'kich_thuoc' => '38, 39, 40, 41, 42',
                'chat_lieu' => 'Primeknit, đế Boost',
                'gia' => 3200000,
                'mo_ta' => 'Giày chạy bộ cao cấp với công nghệ đế Boost độc quyền của Adidas, mang lại sự đàn hồi và năng lượng phản hồi tuyệt vời. Phần upper Primeknit ôm chân, thoáng khí.',
                'so_luong' => 35
            ],
            [
                'anh_sanpham' => 'converse-classic.jpg',
                'loai_sanpham' => 'Giày sneaker',
                'thuong_hieu' => 'Converse',
                'ten_sanpham' => 'Converse Chuck Taylor All Star',
                'kich_thuoc' => '36, 37, 38, 39, 40, 41, 42',
                'chat_lieu' => 'Vải canvas, đế cao su',
                'gia' => 1200000,
                'mo_ta' => 'Giày sneaker cổ điển Converse Chuck Taylor, biểu tượng thời trang không bao giờ lỗi mốt. Thiết kế đơn giản, dễ phối đồ, phù hợp mọi phong cách.',
                'so_luong' => 100
            ],
            [
                'anh_sanpham' => 'vans-old-skool.jpg',
                'loai_sanpham' => 'Giày sneaker',
                'thuong_hieu' => 'Vans',
                'ten_sanpham' => 'Vans Old Skool Classic',
                'kich_thuoc' => '37, 38, 39, 40, 41, 42, 43',
                'chat_lieu' => 'Vải canvas, da lộn, đế cao su',
                'gia' => 1500000,
                'mo_ta' => 'Vans Old Skool với thiết kế sọc da lộn đặc trưng, phong cách skate cổ điển. Bền bỉ, thoải mái và thời trang.',
                'so_luong' => 60
            ],
            [
                'anh_sanpham' => 'puma-suede.jpg',
                'loai_sanpham' => 'Giày lifestyle',
                'thuong_hieu' => 'Puma',
                'ten_sanpham' => 'Puma Suede Classic',
                'kich_thuoc' => '38, 39, 40, 41, 42',
                'chat_lieu' => 'Da lộn, đế cao su',
                'gia' => 1800000,
                'mo_ta' => 'Giày Puma Suede Classic với chất liệu da lộn cao cấp, phong cách retro thanh lịch. Phù hợp cho các hoạt động hàng ngày và dạo phố.',
                'so_luong' => 45
            ],
            [
                'anh_sanpham' => 'new-balance-574.jpg',
                'loai_sanpham' => 'Giày thể thao',
                'thuong_hieu' => 'New Balance',
                'ten_sanpham' => 'New Balance 574 Core',
                'kich_thuoc' => '39, 40, 41, 42, 43',
                'chat_lieu' => 'Da lộn, mesh, đế EVA',
                'gia' => 2200000,
                'mo_ta' => 'New Balance 574 với thiết kế cổ điển, đế EVA êm ái. Sự kết hợp hoàn hảo giữa phong cách retro và sự thoải mái hiện đại.',
                'so_luong' => 40
            ],
            [
                'anh_sanpham' => 'reebok-classic.jpg',
                'loai_sanpham' => 'Giày lifestyle',
                'thuong_hieu' => 'Reebok',
                'ten_sanpham' => 'Reebok Classic Leather',
                'kich_thuoc' => '38, 39, 40, 41, 42',
                'chat_lieu' => 'Da thật, đế cao su',
                'gia' => 1900000,
                'mo_ta' => 'Giày Reebok Classic Leather với chất liệu da mềm mại, thiết kế tối giản và thanh lịch. Biểu tượng thời trang thập niên 80.',
                'so_luong' => 55
            ],
            [
                'anh_sanpham' => 'jordan-1-mid.jpg',
                'loai_sanpham' => 'Giày bóng rổ',
                'thuong_hieu' => 'Nike',
                'ten_sanpham' => 'Air Jordan 1 Mid',
                'kich_thuoc' => '39, 40, 41, 42, 43, 44',
                'chat_lieu' => 'Da tổng hợp, đế cao su',
                'gia' => 3500000,
                'mo_ta' => 'Giày bóng rổ huyền thoại Air Jordan 1 Mid, kế thừa tinh thần của dòng giày biểu tượng. Thiết kế cổ cao, hỗ trợ tốt cho mắt cá chân.',
                'so_luong' => 30
            ],
            [
                'anh_sanpham' => 'asics-gel.jpg',
                'loai_sanpham' => 'Giày chạy bộ',
                'thuong_hieu' => 'Asics',
                'ten_sanpham' => 'Asics Gel-Kayano 28',
                'kich_thuoc' => '39, 40, 41, 42, 43',
                'chat_lieu' => 'Mesh thoáng khí, đế GEL',
                'gia' => 2800000,
                'mo_ta' => 'Giày chạy bộ chuyên nghiệp với công nghệ GEL độc quyền, giảm chấn tuyệt vời. Hỗ trợ ổn định cho người có lối chạy pronation.',
                'so_luong' => 25
            ],
            [
                'anh_sanpham' => 'fila-disruptor.jpg',
                'loai_sanpham' => 'Giày sneaker',
                'thuong_hieu' => 'Fila',
                'ten_sanpham' => 'Fila Disruptor II',
                'kich_thuoc' => '36, 37, 38, 39, 40, 41',
                'chat_lieu' => 'Da tổng hợp, đế chunky',
                'gia' => 1600000,
                'mo_ta' => 'Giày Fila Disruptor II với thiết kế đế chunky độc đáo, phong cách thời trang đường phố. Tạo điểm nhấn cho outfit.',
                'so_luong' => 70
            ]
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
