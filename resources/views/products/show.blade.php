<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->ten_sanpham }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .header {
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #eee;
        }

        h1 {
            color: #333;
            font-size: 28px;
            margin-bottom: 10px;
        }

        .back-link {
            color: #007bff;
            text-decoration: none;
            font-size: 14px;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        .product-detail {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin-bottom: 30px;
        }

        .product-image {
            text-align: center;
        }

        .product-image img {
            max-width: 100%;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .product-info {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .info-item {
            padding: 15px;
            background: #f8f9fa;
            border-radius: 5px;
        }

        .info-label {
            font-weight: 600;
            color: #666;
            font-size: 14px;
            margin-bottom: 5px;
        }

        .info-value {
            color: #333;
            font-size: 16px;
        }

        .price {
            font-size: 24px;
            color: #dc3545;
            font-weight: bold;
        }

        .description {
            margin-top: 20px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 5px;
        }

        .description h3 {
            color: #333;
            margin-bottom: 10px;
        }

        .description p {
            color: #666;
            line-height: 1.6;
        }

        .actions {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background: #007bff;
            color: white;
        }

        .btn-primary:hover {
            background: #0056b3;
        }

        .btn-warning {
            background: #ffc107;
            color: #333;
        }

        .btn-warning:hover {
            background: #e0a800;
        }

        .btn-danger {
            background: #dc3545;
            color: white;
        }

        .btn-danger:hover {
            background: #c82333;
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background: #5a6268;
        }

        @media (max-width: 768px) {
            .product-detail {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Chi tiết sản phẩm</h1>
            <a href="{{ route('products.index') }}" class="back-link">← Quay lại danh sách</a>
        </div>

        <div class="product-detail">
            <div class="product-image">
                @if($product->anh_sanpham)
                    <img src="{{ get_product_image_url($product->anh_sanpham, 'large') }}" alt="{{ $product->ten_sanpham }}">
                @else
                    <img src="{{ asset('img/default-product.png') }}" alt="No image">
                @endif
            </div>

            <div class="product-info">
                <div class="info-item">
                    <div class="info-label">Tên sản phẩm</div>
                    <div class="info-value">{{ $product->ten_sanpham }}</div>
                </div>

                <div class="info-item">
                    <div class="info-label">Loại sản phẩm</div>
                    <div class="info-value">{{ $product->loai_sanpham }}</div>
                </div>

                <div class="info-item">
                    <div class="info-label">Thương hiệu</div>
                    <div class="info-value">{{ $product->thuong_hieu }}</div>
                </div>

                <div class="info-item">
                    <div class="info-label">Kích thước</div>
                    <div class="info-value">{{ $product->kich_thuoc }}</div>
                </div>

                <div class="info-item">
                    <div class="info-label">Chất liệu</div>
                    <div class="info-value">{{ $product->chat_lieu }}</div>
                </div>

                <div class="info-item">
                    <div class="info-label">Giá</div>
                    <div class="info-value price">{{ number_format($product->gia, 0, ',', '.') }} đ</div>
                </div>

                <div class="info-item">
                    <div class="info-label">Số lượng</div>
                    <div class="info-value">{{ $product->so_luong }} sản phẩm</div>
                </div>
            </div>
        </div>

        @if($product->mo_ta)
            <div class="description">
                <h3>Mô tả sản phẩm</h3>
                <p>{{ $product->mo_ta }}</p>
            </div>
        @endif

        <div class="actions">
            <a href="{{ route('products.index') }}" class="btn btn-secondary">Quay lại</a>
            <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning">Chỉnh sửa</a>
            <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Bạn có chắc muốn xóa sản phẩm này?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Xóa sản phẩm</button>
            </form>
        </div>
    </div>
</body>
</html>
