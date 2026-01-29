@extends('layouts.main')

@section('title', 'Giỏ hàng')

@section('content')
    <style>
        .cart-page {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .cart-header {
            background: white;
            padding: 20px 25px;
            border-radius: 12px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .breadcrumb {
            margin-bottom: 12px;
            font-size: 13px;
            color: #666;
        }

        .breadcrumb a {
            color: #1a1a1a;
            text-decoration: none;
            transition: color 0.3s;
        }

        .breadcrumb a:hover {
            color: #000;
        }

        .breadcrumb span {
            margin: 0 8px;
        }

        .cart-header h1 {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 5px;
            color: #1a1a1a;
        }

        .cart-subtitle {
            font-size: 14px;
            color: #666;
        }
        .cart-subtitle {
            font-size: 14px;
            color: #666;
        }

        /* Empty Cart */
        .empty-cart {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .empty-cart-icon {
            width: 120px;
            height: 120px;
            margin: 0 auto 20px;
            opacity: 0.3;
        }

        .empty-cart-text {
            font-size: 18px;
            color: #666;
            margin-bottom: 25px;
        }

        .btn-continue-shopping {
            display: inline-block;
            padding: 12px 32px;
            background: #1a1a1a;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s;
        }

        .btn-continue-shopping:hover {
            background: #000;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        /* Cart Content */
        .cart-content {
            display: grid;
            grid-template-columns: 1fr 360px;
            gap: 20px;
            align-items: start;
        }

        /* Cart Items Section */
        .cart-items-section {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .section-title {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 20px;
            color: #1a1a1a;
            padding-bottom: 12px;
            border-bottom: 2px solid #f0f0f0;
        }

        .cart-item {
            display: flex;
            gap: 15px;
            padding: 20px 0;
            border-bottom: 1px solid #f5f5f5;
            transition: all 0.3s ease;
        }

        .cart-item:hover {
            background: #fafafa;
            margin: 0 -15px;
            padding-left: 15px;
            padding-right: 15px;
            border-radius: 8px;
        }

        .cart-item:last-child {
            border-bottom: none;
        }

        .item-image {
            width: 100px;
            height: 100px;
            flex-shrink: 0;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .item-image:hover img {
            transform: scale(1.05);
        }

        .item-details {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .item-name {
            font-size: 15px;
            font-weight: 600;
            color: #1a1a1a;
            margin: 0;
            line-height: 1.4;
        }

        .item-name a {
            color: #1a1a1a;
            text-decoration: none;
            transition: color 0.3s;
        }

        .item-name a:hover {
            color: #000;
        }

        .item-meta {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .item-badge {
            display: inline-block;
            padding: 3px 10px;
            background: #f5f5f5;
            border-radius: 12px;
            font-size: 11px;
            color: #666;
            font-weight: 500;
        }

        .item-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: auto;
            gap: 15px;
        }

        .qty-control {
            display: flex;
            align-items: center;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            overflow: hidden;
            background: white;
        }

        .qty-btn {
            width: 32px;
            height: 32px;
            border: none;
            background: white;
            color: #1a1a1a;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.2s;
        }

        .qty-btn:hover {
            background: #1a1a1a;
            color: white;
        }

        .qty-input {
            width: 50px;
            height: 32px;
            border: none;
            border-left: 1px solid #e0e0e0;
            border-right: 1px solid #e0e0e0;
            text-align: center;
            font-size: 14px;
            font-weight: 600;
            color: #1a1a1a;
        }

        .price-section {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 5px;
        }

        .item-price {
            font-size: 16px;
            font-weight: 700;
            color: #1a1a1a;
        }

        .item-price-unit {
            font-size: 12px;
            color: #999;
        }

        .btn-remove {
            padding: 8px 15px;
            background: white;
            border: 1px solid #ffe0e0;
            color: #ff4757;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .btn-remove:hover {
            background: #ff4757;
            border-color: #ff4757;
            color: white;
        }

        /* Cart Summary */
        .cart-summary {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            position: sticky;
            top: 20px;
        }

        .summary-title {
            font-size: 18px;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }

        .voucher-section {
            background: #f9f9f9;
            border: 1px dashed #ddd;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }

        .voucher-input-group {
            display: flex;
            gap: 8px;
        }

        .voucher-input {
            flex: 1;
            padding: 10px 12px;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.3s;
        }

        .voucher-input:focus {
            outline: none;
            border-color: #1a1a1a;
        }

        .btn-apply-voucher {
            padding: 10px 18px;
            background: #1a1a1a;
            color: white;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.3s;
            white-space: nowrap;
        }

        .btn-apply-voucher:hover {
            background: #000;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            font-size: 14px;
        }

        .summary-label {
            color: #666;
            font-weight: 500;
        }

        .summary-value {
            font-weight: 600;
            color: #1a1a1a;
        }

        .summary-discount {
            color: #28a745;
        }

        .summary-total {
            display: flex;
            justify-content: space-between;
            padding: 20px 0 0 0;
            margin-top: 15px;
            border-top: 2px solid #f0f0f0;
        }

        .total-label {
            font-weight: 700;
            color: #1a1a1a;
            font-size: 16px;
        }

        .total-value {
            font-weight: 700;
            font-size: 20px;
            color: #1a1a1a;
        }

        .btn-checkout {
            width: 100%;
            padding: 14px 20px;
            margin-top: 20px;
            background: #1a1a1a;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            text-decoration: none;
            display: block;
            text-align: center;
        }

        .btn-checkout:hover {
            background: #000;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        .continue-shopping {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #1a1a1a;
            text-decoration: none;
            font-weight: 600;
            font-size: 13px;
            transition: all 0.3s;
        }

        .continue-shopping:hover {
            color: #000;
        }

        .shipping-note {
            background: #f9f9f9;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 15px;
            margin-top: 20px;
            font-size: 12px;
            color: #666;
            line-height: 1.6;
        }

        .shipping-note strong {
            color: #1a1a1a;
            font-size: 13px;
            display: block;
            margin-bottom: 5px;
        }

        .shipping-note strong {
            color: #1a1a1a;
            font-size: 13px;
            display: block;
            margin-bottom: 5px;
        }

        /* Loading Overlay */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.9);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 99999;
        }

        .loading-overlay.active {
            display: flex;
        }

        .spinner {
            width: 40px;
            height: 40px;
            border: 3px solid #f0f0f0;
            border-top: 3px solid #1a1a1a;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Fade out animation */
        @keyframes fadeOut {
            from { opacity: 1; transform: scale(1); }
            to { opacity: 0; transform: scale(0.95); }
        }

        .cart-item.removing {
            animation: fadeOut 0.3s ease-out forwards;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .cart-content {
                grid-template-columns: 1fr;
            }

            .cart-summary {
                position: static;
            }
        }

        @media (max-width: 768px) {
            .cart-page {
                padding: 15px;
            }

            .cart-header {
                padding: 15px 20px;
            }

            .cart-header h1 {
                font-size: 20px;
            }

            .cart-items-section,
            .cart-summary {
                padding: 20px;
            }

            .cart-item {
                flex-direction: column;
                gap: 12px;
            }

            .item-image {
                width: 100%;
                height: 180px;
            }

            .item-bottom {
                flex-direction: column;
                align-items: stretch;
                gap: 12px;
            }

            .price-section {
                align-items: flex-start;
            }

            .voucher-input-group {
                flex-direction: column;
            }

        .shipping-note strong {
            color: #1a1a1a;
            font-size: 13px;
            display: block;
            margin-bottom: 5px;
        }

        /* Loading Overlay */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.9);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 99999;
        }

        .loading-overlay.active {
            display: flex;
        }

        .spinner {
            width: 40px;
            height: 40px;
            border: 3px solid #f0f0f0;
            border-top: 3px solid #1a1a1a;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Fade out animation */
        @keyframes fadeOut {
            from { opacity: 1; transform: scale(1); }
            to { opacity: 0; transform: scale(0.95); }
        }

        .cart-item.removing {
            animation: fadeOut 0.3s ease-out forwards;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .cart-content {
                grid-template-columns: 1fr;
            }

            .cart-summary {
                position: static;
            }
        }

        @media (max-width: 768px) {
            .cart-page {
                padding: 15px;
            }

            .cart-header {
                padding: 15px 20px;
            }

            .cart-header h1 {
                font-size: 20px;
            }

            .cart-items-section,
            .cart-summary {
                padding: 20px;
            }

            .cart-item {
                flex-direction: column;
                gap: 12px;
            }

            .item-image {
                width: 100%;
                height: 180px;
            }

            .item-bottom {
                flex-direction: column;
                align-items: stretch;
                gap: 12px;
            }

            .price-section {
                align-items: flex-start;
            }

            .voucher-input-group {
                flex-direction: column;
            }

            .btn-apply-voucher {
                width: 100%;
            }
        }
    </style>

    <div class="cart-page">
        <div class="cart-header">
            <!-- Breadcrumb -->
            <div class="breadcrumb">
                <a href="{{ url('/') }}">Trang chủ</a>
                <span>›</span>
                <span style="font-weight: 600;">Giỏ hàng</span>
            </div>
            
            <h1>🛒 Giỏ hàng của bạn</h1>
            <p class="cart-subtitle">
                @if(!empty($cart))
                    <strong>{{ count($cart) }}</strong> sản phẩm đang chờ thanh toán
                @else
                    Chưa có sản phẩm nào
                @endif
            </p>
        </div>

        @if(empty($cart))
            <div class="empty-cart">
                <svg class="empty-cart-icon" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="100" cy="100" r="80" stroke="#E0E0E0" stroke-width="4"/>
                    <path d="M60 100 L80 120 L120 80" stroke="#E0E0E0" stroke-width="8" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <p class="empty-cart-text">Giỏ hàng của bạn đang trống</p>
                <p style="color: #999; margin-bottom: 25px;">Hãy khám phá các sản phẩm tuyệt vời của chúng tôi!</p>
                <a href="{{ url('/') }}" class="btn-continue-shopping">🏠 Khám phá ngay</a>
            </div>
        @else
            <div class="cart-content">
                <!-- Cart Items -->
                <div class="cart-items-section">
                    <h2 class="section-title">Sản phẩm ({{ count($cart) }})</h2>
                    
                    @foreach($cart as $productId => $item)
                        <div class="cart-item" data-product-id="{{ $productId }}">
                            <div class="item-image">
                                <img src="{{ $item['anh_sanpham'] ?? asset('img/placeholder.png') }}" 
                                     alt="{{ $item['ten_sanpham'] }}"
                                     onerror="this.src='{{ asset('img/placeholder.png') }}'">
                            </div>
                            <div class="item-details">
                                <h3 class="item-name">
                                    <a href="{{ url('/products/' . $productId) }}">{{ $item['ten_sanpham'] }}</a>
                                </h3>
                                <div class="item-meta">
                                    <span class="item-badge">🎨 Màu: Xám</span>
                                    <span class="item-badge">📦 Còn hàng</span>
                                </div>
                                <div class="item-bottom">
                                    <div style="display: flex; align-items: center; gap: 20px;">
                                        <div class="qty-control">
                                            <button class="qty-btn qty-decrease" data-product-id="{{ $productId }}" title="Giảm số lượng">−</button>
                                            <input type="number" class="qty-input" value="{{ $item['quantity'] }}" min="1" readonly>
                                            <button class="qty-btn qty-increase" data-product-id="{{ $productId }}" title="Tăng số lượng">+</button>
                                        </div>
                                        <div class="price-section">
                                            <div class="item-price">{{ number_format($item['gia'] * $item['quantity'], 0, ',', '.') }}₫</div>
                                            <div class="item-price-unit">{{ number_format($item['gia'], 0, ',', '.') }}₫ / sp</div>
                                        </div>
                                    </div>
                                    <button class="btn-remove" data-product-id="{{ $productId }}">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M3 6h18M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2"></path>
                                        </svg>
                                        Xóa
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Cart Summary -->
                <div class="cart-summary">
                    <h2 class="summary-title">💳 Thanh toán</h2>
                    
                    <!-- Voucher Section -->
                    <div class="voucher-section">
                        <div style="margin-bottom: 12px; font-weight: 700; color: #667eea; font-size: 14px;">
                            🎫 Mã giảm giá
                        </div>
                        <div class="voucher-input-group">
                            <input type="text" class="voucher-input" placeholder="Nhập mã giảm giá..." id="voucherCode">
                            <button class="btn-apply-voucher" onclick="applyVoucher()">Áp dụng</button>
                        </div>
                    </div>
                    
                    <div class="summary-row">
                        <span class="summary-label">Tạm tính</span>
                        <span class="summary-value subtotal-value">{{ number_format($total, 0, ',', '.') }}₫</span>
                    </div>
                    
                    <div class="summary-row">
                        <span class="summary-label">Giảm giá</span>
                        <span class="summary-value summary-discount discount-value">0₫</span>
                    </div>
                    
                    <div class="summary-row">
                        <span class="summary-label">Phí vận chuyển</span>
                        <span class="summary-value" style="color: #28a745;">Miễn phí</span>
                    </div>
                    
                    <div class="summary-total">
                        <span class="total-label">Tổng cộng</span>
                        <span class="total-value total-price">{{ number_format($total, 0, ',', '.') }}₫</span>
                    </div>
                    
                    <a href="{{ url('/checkout') }}" class="btn-checkout">
                        💰 Thanh toán ngay
                    </a>
                    
                    <a href="{{ url('/') }}" class="continue-shopping">← Tiếp tục mua sắm</a>
                    
                    <div class="shipping-note">
                        <strong>🚚 Chính sách giao hàng:</strong><br>
                        • Miễn phí giao hàng cho đơn từ 10.000.000₫<br>
                        • Giao hàng nhanh trong 24h tại TP.HCM<br>
                        • Hỗ trợ đổi trả trong 7 ngày
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Loading Overlay -->
    <div class="loading-overlay">
        <div class="spinner"></div>
    </div>
    
    <script>
        // CSRF token
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        
        // Use global showNotification function from main layout
        function showToast(type, message) {
            if (typeof window.showNotification === 'function') {
                window.showNotification(type, message);
            } else {
                // Fallback to console if function not available
                console.log(`Toast [${type}]: ${message}`);
            }
        }
        
        // Show/Hide Loading
        function showLoading() {
            document.querySelector('.loading-overlay').classList.add('active');
        }
        
        function hideLoading() {
            document.querySelector('.loading-overlay').classList.remove('active');
        }
        
        // Format currency
        function formatCurrency(amount) {
            return new Intl.NumberFormat('vi-VN').format(amount) + '₫';
        }
        
        // Update cart item price
        function updateItemPrice(productId, price) {
            const cartItem = document.querySelector(`.cart-item[data-product-id="${productId}"]`);
            if (cartItem) {
                cartItem.querySelector('.item-price').textContent = formatCurrency(price);
            }
        }
        
        // Update cart totals
        function updateCartTotals(total) {
            document.querySelector('.subtotal-value').textContent = formatCurrency(total);
            document.querySelector('.total-price').textContent = formatCurrency(total);
        }
        
        // Update cart count in header
        function updateCartCount(count) {
            const cartCountElements = document.querySelectorAll('.cart-count, #cartCount');
            cartCountElements.forEach(el => {
                el.textContent = count;
                if (count > 0) {
                    el.style.display = 'flex';
                } else {
                    el.style.display = 'none';
                }
            });
        }
        
        // Update product count in header
        function updateProductCount(count) {
            const subtitle = document.querySelector('.cart-subtitle strong');
            if (subtitle) {
                subtitle.textContent = count;
            }
        }
        
        // Increase quantity
        document.querySelectorAll('.qty-increase').forEach(button => {
            button.addEventListener('click', function() {
                const productId = this.dataset.productId;
                const cartItem = this.closest('.cart-item');
                const qtyInput = cartItem.querySelector('.qty-input');
                let quantity = parseInt(qtyInput.value);
                
                quantity += 1;
                qtyInput.value = quantity;
                
                updateCart(productId, quantity);
            });
        });
        
        // Decrease quantity
        document.querySelectorAll('.qty-decrease').forEach(button => {
            button.addEventListener('click', function() {
                const productId = this.dataset.productId;
                const cartItem = this.closest('.cart-item');
                const qtyInput = cartItem.querySelector('.qty-input');
                let quantity = parseInt(qtyInput.value);
                
                // Giảm số lượng
                quantity -= 1;
                
                // Nếu số lượng = 0, xóa sản phẩm với toast notification
                if (quantity <= 0) {
                    showToast('info', 'Đang xóa sản phẩm khỏi giỏ hàng...');
                    setTimeout(() => {
                        removeFromCart(productId);
                    }, 500);
                } else {
                    qtyInput.value = quantity;
                    updateCart(productId, quantity);
                }
            });
        });
        
        // Remove item
        document.querySelectorAll('.btn-remove').forEach(button => {
            button.addEventListener('click', function() {
                const productId = this.dataset.productId;
                showToast('info', 'Đang xóa sản phẩm...');
                setTimeout(() => {
                    removeFromCart(productId);
                }, 500);
            });
        });
        
        // Update cart via AJAX
        function updateCart(productId, quantity) {
            showLoading();
            
            fetch('{{ url("/cart/update") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    product_id: productId,
                    quantity: quantity
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update item price
                    const itemPrice = data.cart[productId].gia * quantity;
                    updateItemPrice(productId, itemPrice);
                    
                    // Update totals
                    updateCartTotals(data.cartTotal);
                    
                    // Update cart count
                    updateCartCount(data.cartCount);
                    
                    // Show success toast
                    showToast('success', 'Cập nhật số lượng thành công!');
                } else {
                    showToast('error', data.message || 'Không thể cập nhật giỏ hàng');
                }
                hideLoading();
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('error', 'Có lỗi xảy ra. Vui lòng thử lại!');
                hideLoading();
            });
        }
        
        // Remove from cart via AJAX
        function removeFromCart(productId) {
            showLoading();
            
            fetch('{{ url("/cart/remove") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    product_id: productId
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Remove item from DOM with animation
                    const cartItem = document.querySelector(`.cart-item[data-product-id="${productId}"]`);
                    cartItem.classList.add('removing');
                    
                    setTimeout(() => {
                        cartItem.remove();
                        
                        // Update totals
                        updateCartTotals(data.cartTotal);
                        
                        // Update cart count
                        updateCartCount(data.cartCount);
                        
                        // Update product count
                        const remainingItems = document.querySelectorAll('.cart-item').length;
                        updateProductCount(remainingItems);
                        
                        // Show success toast
                        showToast('success', 'Đã xóa sản phẩm khỏi giỏ hàng!');
                        
                        // If cart is empty, reload page after 1.5 seconds
                        if (data.cartCount === 0) {
                            setTimeout(() => {
                                location.reload();
                            }, 1500);
                        }
                    }, 300);
                } else {
                    showToast('error', data.message || 'Không thể xóa sản phẩm');
                }
                hideLoading();
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('error', 'Có lỗi xảy ra. Vui lòng thử lại!');
                hideLoading();
            });
        }
        
        // Apply voucher
        function applyVoucher() {
            const voucherCode = document.getElementById('voucherCode').value.trim();
            
            if (!voucherCode) {
                showToast('warning', 'Vui lòng nhập mã giảm giá!');
                return;
            }
            
            showLoading();
            
            // Simulate API call (replace with actual endpoint)
            setTimeout(() => {
                hideLoading();
                // Example: if voucher is valid
                if (voucherCode.toUpperCase() === 'DISCOUNT10') {
                    showToast('success', 'Áp dụng mã giảm giá thành công! Giảm 10%');
                    // Update discount in UI
                    const subtotal = parseInt(document.querySelector('.subtotal-value').textContent.replace(/[^\d]/g, ''));
                    const discount = subtotal * 0.1;
                    document.querySelector('.discount-value').textContent = '-' + formatCurrency(discount);
                    document.querySelector('.total-price').textContent = formatCurrency(subtotal - discount);
                } else {
                    showToast('error', 'Mã giảm giá không hợp lệ hoặc đã hết hạn!');
                }
            }, 800);
        }
    </script>
@endsection
