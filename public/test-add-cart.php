<?php
session_start();

// Simula add product to cart
$_SESSION['cart'] = [
    15 => [
        'id' => 15,
        'ten_sanpham' => 'Hố đen',
        'gia' => 999000,
        'anh_sanpham' => '/img/products/product1.jpg',
        'quantity' => 1,
    ],
    17 => [
        'id' => 17,
        'ten_sanpham' => 'ko lối thoát',
        'gia' => 1000000,
        'anh_sanpham' => '/img/products/product2.jpg',
        'quantity' => 1,
    ]
];

echo "Session cart đã được set:<br>";
echo "<pre>";
print_r($_SESSION['cart']);
echo "</pre>";
echo "<br><a href='http://127.0.0.1:8000/checkout'>Đi đến trang checkout</a>";
?>
