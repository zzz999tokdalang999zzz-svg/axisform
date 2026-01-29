<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Danh sách yêu thích - Nội Thất Đẹp</title>
    <link rel="stylesheet" href="{{ asset('css/quick-view.css') }}">
    <style>
        /* Force sticky header */
        .header {
            position: sticky !important;
            top: 0 !important;
            z-index: 9999 !important;
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
        }

        .wishlist-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 100px 200px 50px;
        }

        .wishlist-header {
            margin-bottom: 30px;
        }

        .wishlist-header h1 {
            font-size: 32px;
            color: #333;
            margin-bottom: 10px;
        }

        .wishlist-header p {
            color: #666;
            font-size: 16px;
        }

        .wishlist-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }

        .wishlist-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #e0e0e0;
            transition: all 0.3s;
            position: relative;
        }

        .wishlist-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
        }

        .wishlist-image {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }

        .wishlist-content {
            padding: 15px;
        }

        .wishlist-brand {
            color: #666;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .wishlist-name {
            font-size: 16px;
            color: #333;
            font-weight: 500;
            margin-bottom: 10px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .wishlist-price {
            font-size: 20px;
            color: #ff4757;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .wishlist-original-price {
            font-size: 14px;
            color: #999;
            text-decoration: line-through;
            margin-left: 8px;
        }

        .wishlist-actions {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }

        .btn {
            flex: 1;
            padding: 10px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s;
        }

        .btn-primary {
            background: #ff4757;
            color: white;
        }

        .btn-primary:hover {
            background: #e63946;
        }

        .btn-remove {
            background: white;
            color: #666;
            border: 1px solid #ddd;
        }

        .btn-remove:hover {
            background: #f5f5f5;
            border-color: #ff4757;
            color: #ff4757;
        }

        .empty-wishlist {
            text-align: center;
            padding: 80px 20px;
            background: white;
            border-radius: 12px;
        }

        .empty-wishlist svg {
            width: 120px;
            height: 120px;
            margin-bottom: 20px;
            opacity: 0.3;
        }

        .empty-wishlist h2 {
            font-size: 24px;
            color: #333;
            margin-bottom: 10px;
        }

        .empty-wishlist p {
            color: #666;
            margin-bottom: 30px;
        }

        .btn-shop {
            display: inline-block;
            padding: 12px 30px;
            background: #ff4757;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.3s;
        }

        .btn-shop:hover {
            background: #e63946;
        }

        .remove-icon {
            position: absolute;
            top: 10px;
            right: 10px;
            width: 32px;
            height: 32px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            transition: all 0.3s;
        }

        .remove-icon:hover {
            background: #ff4757;
            color: white;
        }

        .sale-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            background: #ff4757;
            color: white;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }

        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 25px;
            background: #4caf50;
            color: white;
            border-radius: 5px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            z-index: 10000;
            animation: slideIn 0.3s ease-out;
        }

        @keyframes slideIn {
            from {
                transform: translateX(400px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @keyframes slideOut {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(400px);
                opacity: 0;
            }
        }

        .stock-info {
            font-size: 13px;
            margin-top: 8px;
        }

        .in-stock {
            color: #43a047;
        }

        .out-of-stock {
            color: #f44336;
        }
    </style>
</head>
<body>
    @include('header')

    <div class="wishlist-container">
        <div class="wishlist-header">
            <h1>❤️ Danh sách yêu thích</h1>
            <p>{{ $wishlists->count() }} sản phẩm</p>
        </div>

        @if($wishlists->isEmpty())
            <div class="empty-wishlist">
                <svg fill="#ccc" viewBox="0 0 24 24">
                    <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                </svg>
                <h2>Danh sách yêu thích trống</h2>
                <p>Bạn chưa có sản phẩm nào trong danh sách yêu thích</p>
                <a href="/" class="btn-shop">Khám phá sản phẩm</a>
            </div>
        @else
            <div class="wishlist-grid">
                @foreach($wishlists as $wishlist)
                    <div class="wishlist-card" data-wishlist-id="{{ $wishlist->id }}">
                        <button class="remove-icon" onclick="removeFromWishlist({{ $wishlist->id }}, event)">
                            <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708z"/>
                            </svg>
                        </button>

                        @if($wishlist->product->gia_goc && $wishlist->product->gia_goc > $wishlist->product->gia)
                            <div class="sale-badge">
                                -{{ round((($wishlist->product->gia_goc - $wishlist->product->gia) / $wishlist->product->gia_goc) * 100) }}%
                            </div>
                        @endif

                        <img src="{{ asset('img/products/' . $wishlist->product->anh_sanpham) }}" 
                             alt="{{ $wishlist->product->ten_sanpham }}" 
                             class="wishlist-image">
                        
                        <div class="wishlist-content">
                            <div class="wishlist-brand">{{ $wishlist->product->thuong_hieu }}</div>
                            <div class="wishlist-name">{{ $wishlist->product->ten_sanpham }}</div>
                            
                            <div>
                                <span class="wishlist-price">{{ number_format($wishlist->product->gia, 0, ',', '.') }}₫</span>
                                @if($wishlist->product->gia_goc && $wishlist->product->gia_goc > $wishlist->product->gia)
                                    <span class="wishlist-original-price">{{ number_format($wishlist->product->gia_goc, 0, ',', '.') }}₫</span>
                                @endif
                            </div>

                            <div class="stock-info {{ $wishlist->product->so_luong > 0 ? 'in-stock' : 'out-of-stock' }}">
                                @if($wishlist->product->so_luong > 0)
                                    ✓ Còn {{ $wishlist->product->so_luong }} sản phẩm
                                @else
                                    ✗ Hết hàng
                                @endif
                            </div>

                            <div class="wishlist-actions">
                                <button class="btn btn-secondary" onclick="openQuickView({{ $wishlist->product->id }})" style="background: #007185; color: white; margin-bottom: 8px;">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle; margin-right: 4px;">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                    Xem nhanh
                                </button>
                                @if($wishlist->product->so_luong > 0)
                                    <button class="btn btn-primary" onclick="addToCartAndNotify({{ $wishlist->product->id }})">
                                        Thêm vào giỏ
                                    </button>
                                @else
                                    <button class="btn btn-primary" style="opacity: 0.5; cursor: not-allowed;" disabled>
                                        Hết hàng
                                    </button>
                                @endif
                                <a href="{{ route('products.show', $wishlist->product->id) }}" class="btn btn-remove">
                                    Xem chi tiết
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    @include('footer')

    <script>
        // Xóa sản phẩm khỏi wishlist
        async function removeFromWishlist(wishlistId, event) {
            event.stopPropagation();
            
            if (!confirm('Bạn có chắc muốn xóa sản phẩm này khỏi danh sách yêu thích?')) {
                return;
            }

            try {
                const response = await fetch(`/wishlist/${wishlistId}`, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });

                const data = await response.json();

                if (data.success) {
                    // Update header wishlist counter
                    if (typeof window.updateWishlistCount === 'function') {
                        // Count after removal
                        const remainingCards = document.querySelectorAll('.wishlist-card');
                        window.updateWishlistCount(remainingCards.length - 1);
                    }
                    
                    // Xóa card khỏi UI
                    const card = document.querySelector(`[data-wishlist-id="${wishlistId}"]`);
                    card.style.animation = 'slideOut 0.3s ease-out';
                    
                    setTimeout(() => {
                        card.remove();
                        
                        // Kiểm tra nếu không còn sản phẩm nào
                        const remainingCards = document.querySelectorAll('.wishlist-card');
                        if (remainingCards.length === 0) {
                            location.reload(); // Reload để hiển thị empty state
                        } else {
                            // Cập nhật số lượng
                            const countText = document.querySelector('.wishlist-header p');
                            const currentCount = remainingCards.length;
                            countText.textContent = `${currentCount} sản phẩm`;
                        }
                        
                        showNotification(data.message, 'success');
                    }, 300);
                } else {
                    showNotification('Có lỗi xảy ra. Vui lòng thử lại.', 'error');
                }
            } catch (error) {
                console.error('Error removing from wishlist:', error);
                showNotification('Có lỗi xảy ra. Vui lòng thử lại.', 'error');
            }
        }

        // Thêm vào giỏ hàng
        async function addToCartAndNotify(productId) {
            try {
                // Gọi hàm addToCart từ header
                if (typeof addToCart === 'function') {
                    await addToCart(productId, 1);
                    showNotification('Đã thêm vào giỏ hàng', 'success');
                } else {
                    console.error('addToCart function not found');
                    showNotification('Có lỗi xảy ra. Vui lòng tải lại trang.', 'error');
                }
            } catch (error) {
                console.error('Error adding to cart:', error);
                showNotification('Có lỗi xảy ra. Vui lòng thử lại.', 'error');
            }
        }

        // Hiển thị notification
        function showNotification(message, type = 'success') {
            const notification = document.createElement('div');
            notification.className = 'notification';
            notification.style.background = type === 'success' ? '#4caf50' : '#f44336';
            notification.textContent = message;
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.style.animation = 'slideOut 0.3s ease-out';
                setTimeout(() => notification.remove(), 300);
            }, 3000);
        }
    </script>

    <!-- Quick View Modal -->
    <div id="quickViewModal" class="quick-view-modal">
        <div class="quick-view-content">
            <button class="quick-view-close" onclick="closeQuickView()">&times;</button>
            <div id="quickViewBody" class="quick-view-body">
                <div style="text-align: center; padding: 60px;">
                    <div class="spinner"></div>
                    <p>Đang tải...</p>
                </div>
            </div>
        </div>
    </div>
    
    <script src="{{ asset('js/quick-view.js') }}"></script>
</body>
</html>
