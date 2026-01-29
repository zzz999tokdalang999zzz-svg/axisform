<?php

namespace App\Services;

class ShippingService
{
    /**
     * Danh sách tỉnh/thành và zones
     * Zone 1: Nội thành (TP.HCM, Hà Nội core)
     * Zone 2: Ngoại thành (vùng ven)
     * Zone 3: Xa (các tỉnh khác)
     */
    private const SHIPPING_ZONES = [
        'zone1' => [
            'name' => 'Nội thành',
            'provinces' => ['Hồ Chí Minh', 'Hà Nội'],
            'districts' => [
                // TP.HCM nội thành
                'Quận 1', 'Quận 2', 'Quận 3', 'Quận 4', 'Quận 5', 
                'Quận 6', 'Quận 7', 'Quận 8', 'Quận 10', 'Quận 11',
                'Quận Bình Thạnh', 'Quận Phú Nhuận', 'Quận Tân Bình',
                'Quận Tân Phú', 'Quận Gò Vấp',
                // Hà Nội nội thành
                'Quận Ba Đình', 'Quận Hoàn Kiếm', 'Quận Hai Bà Trưng',
                'Quận Đống Đa', 'Quận Cầu Giấy', 'Quận Thanh Xuân',
                'Quận Hoàng Mai', 'Quận Long Biên',
            ],
            'fees' => [
                'standard' => 20000,
                'express' => 35000,
                'economy' => 15000,
            ]
        ],
        'zone2' => [
            'name' => 'Ngoại thành',
            'provinces' => ['Hồ Chí Minh', 'Hà Nội', 'Đồng Nai', 'Bình Dương', 'Long An'],
            'districts' => [
                // TP.HCM ngoại thành
                'Quận 9', 'Quận 12', 'Huyện Bình Chánh', 'Huyện Hóc Môn',
                'Huyện Củ Chi', 'Huyện Nhà Bè', 'Huyện Cần Giờ',
                'TP Thủ Đức',
                // Hà Nội ngoại thành
                'Quận Hà Đông', 'Quận Nam Từ Liêm', 'Quận Bắc Từ Liêm',
                'Huyện Đông Anh', 'Huyện Gia Lâm', 'Huyện Thanh Trì',
            ],
            'fees' => [
                'standard' => 30000,
                'express' => 50000,
                'economy' => 25000,
            ]
        ],
        'zone3' => [
            'name' => 'Xa (các tỉnh khác)',
            'provinces' => [], // Tất cả tỉnh không thuộc zone 1, 2
            'districts' => [],
            'fees' => [
                'standard' => 50000,
                'express' => 80000,
                'economy' => 40000,
            ]
        ]
    ];

    /**
     * Tính phí vận chuyển dựa trên tỉnh, quận và phương thức
     * 
     * @param string $province Tỉnh/Thành phố
     * @param string|null $district Quận/Huyện
     * @param string $method Phương thức vận chuyển (standard, express, economy)
     * @return array ['fee' => int, 'zone' => string, 'method' => string, 'estimated_days' => int]
     */
    public function calculateShippingFee(string $province, ?string $district = null, string $method = 'standard'): array
    {
        // Xác định zone
        $zone = $this->determineZone($province, $district);
        
        // Lấy phí tương ứng
        $zoneData = self::SHIPPING_ZONES[$zone];
        $fee = $zoneData['fees'][$method] ?? $zoneData['fees']['standard'];
        
        // Ước tính thời gian giao hàng (ngày)
        $estimatedDays = $this->estimateDeliveryTime($zone, $method);
        
        return [
            'fee' => $fee,
            'zone' => $zone,
            'zone_name' => $zoneData['name'],
            'method' => $method,
            'method_name' => $this->getMethodName($method),
            'estimated_days' => $estimatedDays,
            'estimated_text' => $this->getEstimatedText($estimatedDays)
        ];
    }

    /**
     * Xác định zone dựa trên tỉnh và quận
     */
    private function determineZone(string $province, ?string $district): string
    {
        // Chuẩn hóa tên
        $province = trim($province);
        $district = trim($district ?? '');
        
        // Kiểm tra Zone 1 (Nội thành)
        $zone1 = self::SHIPPING_ZONES['zone1'];
        if (in_array($province, $zone1['provinces']) && 
            in_array($district, $zone1['districts'])) {
            return 'zone1';
        }
        
        // Kiểm tra Zone 2 (Ngoại thành)
        $zone2 = self::SHIPPING_ZONES['zone2'];
        if (in_array($province, $zone2['provinces'])) {
            // Nếu có district và nó thuộc zone 2
            if ($district && in_array($district, $zone2['districts'])) {
                return 'zone2';
            }
            // Nếu province thuộc danh sách zone 2 nhưng không có district hoặc district không xác định
            if (in_array($province, ['Đồng Nai', 'Bình Dương', 'Long An'])) {
                return 'zone2';
            }
        }
        
        // Mặc định Zone 3 (Xa)
        return 'zone3';
    }

    /**
     * Ước tính thời gian giao hàng
     */
    private function estimateDeliveryTime(string $zone, string $method): int
    {
        $baseDays = [
            'zone1' => 1,
            'zone2' => 2,
            'zone3' => 4,
        ];
        
        $methodMultiplier = [
            'express' => 0.5,    // Nhanh gấp đôi
            'standard' => 1,     // Bình thường
            'economy' => 1.5,    // Chậm hơn 50%
        ];
        
        $days = $baseDays[$zone] * $methodMultiplier[$method];
        
        return max(1, (int) ceil($days)); // Tối thiểu 1 ngày
    }

    /**
     * Lấy tên phương thức vận chuyển
     */
    private function getMethodName(string $method): string
    {
        return match($method) {
            'express' => 'Hỏa tốc',
            'standard' => 'Tiêu chuẩn',
            'economy' => 'Tiết kiệm',
            default => 'Tiêu chuẩn'
        };
    }

    /**
     * Lấy text ước tính giao hàng
     */
    private function getEstimatedText(int $days): string
    {
        if ($days == 1) {
            return 'Giao hàng trong ngày';
        } elseif ($days == 2) {
            return 'Giao hàng trong 1-2 ngày';
        } else {
            return "Giao hàng trong {$days}-" . ($days + 1) . " ngày";
        }
    }

    /**
     * Lấy danh sách tỉnh/thành phố Việt Nam (63 tỉnh)
     */
    public function getProvinces(): array
    {
        return [
            'Hồ Chí Minh',
            'Hà Nội',
            'Đà Nẵng',
            'Hải Phòng',
            'Cần Thơ',
            'An Giang',
            'Bà Rịa - Vũng Tàu',
            'Bạc Liêu',
            'Bắc Giang',
            'Bắc Kạn',
            'Bắc Ninh',
            'Bến Tre',
            'Bình Dương',
            'Bình Định',
            'Bình Phước',
            'Bình Thuận',
            'Cà Mau',
            'Cao Bằng',
            'Đắk Lắk',
            'Đắk Nông',
            'Điện Biên',
            'Đồng Nai',
            'Đồng Tháp',
            'Gia Lai',
            'Hà Giang',
            'Hà Nam',
            'Hà Tĩnh',
            'Hải Dương',
            'Hậu Giang',
            'Hòa Bình',
            'Hưng Yên',
            'Khánh Hòa',
            'Kiên Giang',
            'Kon Tum',
            'Lai Châu',
            'Lâm Đồng',
            'Lạng Sơn',
            'Lào Cai',
            'Long An',
            'Nam Định',
            'Nghệ An',
            'Ninh Bình',
            'Ninh Thuận',
            'Phú Thọ',
            'Phú Yên',
            'Quảng Bình',
            'Quảng Nam',
            'Quảng Ngãi',
            'Quảng Ninh',
            'Quảng Trị',
            'Sóc Trăng',
            'Sơn La',
            'Tây Ninh',
            'Thái Bình',
            'Thái Nguyên',
            'Thanh Hóa',
            'Thừa Thiên Huế',
            'Tiền Giang',
            'Trà Vinh',
            'Tuyên Quang',
            'Vĩnh Long',
            'Vĩnh Phúc',
            'Yên Bái',
        ];
    }

    /**
     * Lấy danh sách quận/huyện theo tỉnh
     */
    public function getDistricts(string $province): array
    {
        // Simplified - chỉ list một số tỉnh chính
        $districts = [
            'Hồ Chí Minh' => [
                'Quận 1', 'Quận 2', 'Quận 3', 'Quận 4', 'Quận 5',
                'Quận 6', 'Quận 7', 'Quận 8', 'Quận 9', 'Quận 10',
                'Quận 11', 'Quận 12', 'Quận Bình Thạnh', 'Quận Phú Nhuận',
                'Quận Tân Bình', 'Quận Tân Phú', 'Quận Gò Vấp',
                'TP Thủ Đức', 'Huyện Bình Chánh', 'Huyện Hóc Môn',
                'Huyện Củ Chi', 'Huyện Nhà Bè', 'Huyện Cần Giờ'
            ],
            'Hà Nội' => [
                'Quận Ba Đình', 'Quận Hoàn Kiếm', 'Quận Hai Bà Trưng',
                'Quận Đống Đa', 'Quận Cầu Giấy', 'Quận Thanh Xuân',
                'Quận Hoàng Mai', 'Quận Long Biên', 'Quận Hà Đông',
                'Quận Nam Từ Liêm', 'Quận Bắc Từ Liêm', 'Huyện Đông Anh',
                'Huyện Gia Lâm', 'Huyện Thanh Trì'
            ],
            // Các tỉnh khác có thể thêm sau
        ];
        
        return $districts[$province] ?? ['Trung tâm'];
    }

    /**
     * Lấy tất cả phương thức vận chuyển
     */
    public function getShippingMethods(): array
    {
        return [
            'economy' => [
                'name' => 'Tiết kiệm',
                'description' => 'Giao hàng tiết kiệm, phù hợp đơn hàng không gấp',
                'icon' => '🚲'
            ],
            'standard' => [
                'name' => 'Tiêu chuẩn',
                'description' => 'Giao hàng tiêu chuẩn, thời gian hợp lý',
                'icon' => '🚚'
            ],
            'express' => [
                'name' => 'Hỏa tốc',
                'description' => 'Giao hàng nhanh nhất, ưu tiên hàng đầu',
                'icon' => '🚀'
            ],
        ];
    }
}
