<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Giỏ hàng - Interior Shop</title>
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/cart.css') }}">
    <style>
        /* Force sticky header */
        .header {
            position: sticky !important;
            top: 0 !important;
            z-index: 9999 !important;
        }
    </style>
</head>
<body>
    @include('header')
    
    <div class="cart-page">
        <div class="cart-container">
            @if(empty($cart))
                <div class="empty-cart">
                    <svg class="empty-cart-icon" width="150" height="150" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9 2L7.17 4H4C2.9 4 2 4.9 2 6V19C2 20.1 2.9 21 4 21H20C21.1 21 22 20.1 22 19V6C22 4.9 21.1 4 20 4H16.83L15 2H9Z" stroke="#CCCCCC" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <circle cx="12" cy="13" r="3" stroke="#CCCCCC" stroke-width="1.5"/>
                        <path d="M12 10V13M12 13V16M12 13H15M12 13H9" stroke="#CCCCCC" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                    <p class="empty-cart-text">Giỏ hàng của bạn đang trống</p>
                    <a href="{{ url('/') }}" class="btn-continue-shopping">Tiếp tục mua sắm</a>
                </div>
            @else
                <div class="cart-layout">
                    <!-- LEFT COLUMN: Thông tin giao hàng -->
                    <div class="checkout-info-section">
                        <div class="checkout-header">
                            <h2 class="brand-name">Nội Thất Axis & Form</h2>
                            <div class="breadcrumb">
                                <a href="{{ url('/cart') }}" class="breadcrumb-link">Giỏ hàng</a>
                                <span class="breadcrumb-separator">›</span>
                                <span class="breadcrumb-current">Thông tin giao hàng</span>
                            </div>
                        </div>

                        <h3 class="section-title">Thông tin giao hàng</h3>
                        <p class="login-prompt">Quý khách đã có tài khoản? <a href="#" onclick="openLoginModal(); return false;" class="login-link">Đăng nhập</a></p>

                        <form class="checkout-form" action="{{ url('/checkout/process') }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <input type="text" name="fullname" class="form-input" placeholder="Họ và tên" required>
                            </div>

                            <div class="form-row">
                                <div class="form-group form-group-half">
                                    <input type="email" name="email" class="form-input" placeholder="Email" required>
                                </div>
                                <div class="form-group form-group-half">
                                    <input type="tel" name="phone" class="form-input" placeholder="Số điện thoại" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <input type="text" name="address" class="form-input" placeholder="Địa chỉ" required>
                            </div>

                            <div class="form-row">
                                <div class="form-group form-group-third">
                                    <select name="province" id="provinceSelect" class="form-select" required>
                                        <option value="">Chọn tỉnh/ thành</option>
                                        <option value="Hồ Chí Minh">TP. Hồ Chí Minh</option>
                                        <option value="Hà Nội">Hà Nội</option>
                                        <option value="Đà Nẵng">Đà Nẵng</option>
                                    </select>
                                </div>
                                <div class="form-group form-group-third">
                                    <select name="district" id="districtSelect" class="form-select" required>
                                        <option value="">Chọn quận/ huyện</option>
                                    </select>
                                </div>
                                <div class="form-group form-group-third">
                                    <select name="ward" id="wardSelect" class="form-select" required>
                                        <option value="">Chọn phường/ xã</option>
                                    </select>
                                </div>
                            </div>

                            <h3 class="section-title">Phương thức vận chuyển</h3>
                            <div class="shipping-box">
                                <svg class="package-icon" width="80" height="80" viewBox="0 0 24 24" fill="none">
                                    <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" stroke="#999" stroke-width="1.5"/>
                                    <polyline points="3.27 6.96 12 12.01 20.73 6.96" stroke="#999" stroke-width="1.5"/>
                                    <line x1="12" y1="22.08" x2="12" y2="12" stroke="#999" stroke-width="1.5"/>
                                </svg>
                                <p class="shipping-message">Vui lòng chọn tỉnh/ thành để có danh sách phương thức vận chuyển.</p>
                            </div>

                            <h3 class="section-title">Phương thức thanh toán</h3>
                            <div class="payment-methods">
                                <label class="payment-option">
                                    <input type="radio" name="payment_method" value="bank_transfer" checked>
                                    <span class="payment-icon">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                            <rect x="2" y="5" width="20" height="14" rx="2" stroke="currentColor" stroke-width="1.5"/>
                                            <path d="M2 10h20" stroke="currentColor" stroke-width="1.5"/>
                                        </svg>
                                    </span>
                                    <span class="payment-label">Thanh toán chuyển khoản qua ngân hàng</span>
                                </label>

                                <div class="bank-info">
                                    <p><strong>Tên tài khoản:</strong> Công Ty Cổ Phần Hợp Tác Kinh Tế Và Xuất Nhập Khẩu Savimex</p>
                                    <p><strong>Số tài khoản:</strong> 0071001303667</p>
                                    <p><strong>Ngân hàng:</strong> Vietcombank - CN HCM</p>
                                    <p><strong>Nội dung:</strong> Tiền + SĐT đặt hàng</p>
                                </div>

                                <label class="payment-option">
                                    <input type="radio" name="payment_method" value="pos">
                                    <span class="payment-icon">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                            <rect x="2" y="5" width="20" height="14" rx="2" stroke="currentColor" stroke-width="1.5"/>
                                        </svg>
                                    </span>
                                    <span class="payment-label">Thanh toán quẹt thẻ khi giao hàng (POS)</span>
                                </label>

                                <label class="payment-option">
                                    <input type="radio" name="payment_method" value="vnpay">
                                    <span class="payment-icon">
                                        <img src="https://cdn.haitrieu.com/wp-content/uploads/2022/10/Logo-VNPAY-QR.png" alt="VNPay" style="width: 30px; height: 30px;">
                                    </span>
                                    <span class="payment-label">Thanh toán online qua cổng VNPay (ATM/Visa/MasterCard/JCB/QR Pay trên Internet Banking)</span>
                                    <div class="payment-cards">
                                        <img src="https://stcd02206177151.cloud.edgevnpay.vn/assets/images/logo-icon/logo-primary.svg" alt="ATM" style="height: 20px;">
                                    </div>
                                </label>

                                <label class="payment-option">
                                    <input type="radio" name="payment_method" value="momo">
                                    <span class="payment-icon">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="#A50064">
                                            <rect width="24" height="24" rx="4" fill="#A50064"/>
                                            <text x="50%" y="50%" text-anchor="middle" dy=".3em" fill="white" font-weight="bold" font-size="10">M</text>
                                        </svg>
                                    </span>
                                    <span class="payment-label">Ví MoMo</span>
                                </label>
                            </div>

                            <div class="form-footer">
                                <a href="{{ url('/') }}" class="btn-back">← Giỏ hàng</a>
                                <button type="submit" class="btn-complete">Hoàn tất đơn hàng</button>
                            </div>
                        </form>

                        <div class="powered-by">Powered by Haravan</div>
                    </div>

                    <!-- RIGHT COLUMN: Tóm tắt đơn hàng -->
                    <div class="order-summary-section">
                        <div class="order-summary-sticky">
                            @foreach($cart as $productId => $item)
                                <div class="summary-item" data-product-id="{{ $productId }}">
                                    <div class="summary-item-image">
                                        @if(strpos($item['anh_sanpham'], 'http') === 0)
                                            <img src="{{ $item['anh_sanpham'] }}" alt="{{ $item['ten_sanpham'] }}">
                                        @else
                                            <img src="{{ asset('img/products/' . $item['anh_sanpham']) }}" alt="{{ $item['ten_sanpham'] }}">
                                        @endif
                                        <span class="item-quantity-badge">{{ $item['quantity'] }}</span>
                                    </div>
                                    <div class="summary-item-details">
                                        <h4 class="summary-item-name">{{ $item['ten_sanpham'] }}</h4>
                                        <p class="summary-item-variant">Xám</p>
                                    </div>
                                    <div class="summary-item-price">{{ number_format($item['gia'] * $item['quantity'], 0, ',', '.') }}₫</div>
                                </div>
                            @endforeach

                            <div class="discount-code-section">
                                <input type="text" class="discount-input" placeholder="Mã giảm giá">
                                <button class="btn-apply-discount">Sử dụng</button>
                            </div>

                            <div class="promo-buttons">
                                <button class="promo-btn disabled">🎁 Giảm 6%</button>
                                <button class="promo-btn disabled">🎁 Giảm 9%</button>
                            </div>

                            <div class="promo-warning">
                                <strong>Lưu ý:</strong> Không áp dụng đồng thời 2 chương trình khuyến mãi
                            </div>

                            <div class="order-totals">
                                <div class="total-row">
                                    <span class="total-label">Tạm tính</span>
                                    <span class="total-value">{{ number_format($total, 0, ',', '.') }}₫</span>
                                </div>
                                <div class="total-row">
                                    <span class="total-label">Phí vận chuyển</span>
                                    <span class="total-value">—</span>
                                </div>
                            </div>

                            <div class="order-final-total">
                                <span class="final-label">Tổng cộng</span>
                                <div class="final-price-wrapper">
                                    <span class="final-currency">VND</span>
                                    <span class="final-price">{{ number_format($total, 0, ',', '.') }}₫</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
    
    @include('footer')
    
    <script>
        // CSRF token cho AJAX requests
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        
        // Cập nhật số lượng sản phẩm
        document.querySelectorAll('.qty-decrease, .qty-increase').forEach(button => {
            button.addEventListener('click', function() {
                const productId = this.dataset.productId;
                const cartItem = this.closest('.cart-item');
                const qtyInput = cartItem.querySelector('.qty-input');
                let quantity = parseInt(qtyInput.value);
                
                if (this.classList.contains('qty-decrease')) {
                    quantity = Math.max(1, quantity - 1);
                } else {
                    quantity += 1;
                }
                
                qtyInput.value = quantity;
                updateCart(productId, quantity);
            });
        });
        
        // Xóa sản phẩm
        document.querySelectorAll('.btn-remove-item').forEach(button => {
            button.addEventListener('click', function() {
                const productId = this.dataset.productId;
                removeFromCart(productId);
            });
        });
        
        // Hàm cập nhật giỏ hàng
        function updateCart(productId, quantity) {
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
                    // Cập nhật tổng tiền
                    document.querySelector('.total-price').textContent = 
                        new Intl.NumberFormat('vi-VN').format(data.cartTotal) + '₫';
                    
                    // Cập nhật giá tiền của item
                    const cartItem = document.querySelector(`[data-product-id="${productId}"]`);
                    const itemPrice = data.cart[productId].gia * quantity;
                    cartItem.querySelector('.item-price').textContent = 
                        new Intl.NumberFormat('vi-VN').format(itemPrice) + '₫';
                    
                    // Cập nhật số lượng ở header
                    updateCartCount(data.cartCount);
                }
            })
            .catch(error => console.error('Error:', error));
        }
        
        // Hàm xóa sản phẩm khỏi giỏ hàng
        function removeFromCart(productId) {
            if (!confirm('Bạn có chắc muốn xóa sản phẩm này?')) {
                return;
            }
            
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
                console.log('Remove response:', data, 'productId:', productId); // Debug log
                if (data.success) {
                    // Xóa tất cả items với data-product-id này (có thể là multiple)
                    let removed = false;
                    
                    // Try to find by data-product-id
                    const cartItems = document.querySelectorAll(`[data-product-id="${productId}"]`);
                    if (cartItems.length > 0) {
                        cartItems.forEach(item => {
                            item.style.opacity = '0.5';
                            setTimeout(() => item.remove(), 300);
                        });
                        removed = true;
                    }
                    
                    // Nếu không tìm thấy, thử tìm closest cart item
                    if (!removed) {
                        const allSummaryItems = document.querySelectorAll('.summary-item');
                        allSummaryItems.forEach(item => {
                            if (item.dataset.productId == productId) {
                                item.style.opacity = '0.5';
                                setTimeout(() => item.remove(), 300);
                                removed = true;
                            }
                        });
                    }
                    
                    console.log('Item removed:', removed, 'Items count:', document.querySelectorAll('.summary-item').length);
                    
                    // Cập nhật tổng tiền
                    const finalPrice = document.querySelector('.final-price-wrapper .final-price');
                    if (finalPrice) {
                        finalPrice.textContent = new Intl.NumberFormat('vi-VN').format(data.cartTotal) + '₫';
                    }
                    
                    // Cập nhật số lượng ở header
                    updateCartCount(data.cartCount);
                    
                    // Nếu giỏ hàng trống, reload trang sau 500ms
                    if (data.cartCount === 0) {
                        setTimeout(() => location.reload(), 500);
                    }
                } else {
                    alert('Lỗi: ' + (data.message || 'Không thể xóa sản phẩm'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Lỗi khi xóa sản phẩm. Vui lòng thử lại.');
            });
        }
        
        // Hàm cập nhật số lượng ở header
        function updateCartCount(count) {
            const cartCountElement = document.querySelector('.cart-count');
            if (cartCountElement) {
                cartCountElement.textContent = count;
            }
        }
        
        // Dữ liệu địa chỉ Việt Nam
        const addressData = {
            'Hồ Chí Minh': {
                'Quận 1': ['Phường Bến Nghé', 'Phường Bến Thành', 'Phường Cầu Kho', 'Phường Cầu Ông Lãnh', 'Phường Cô Giang', 'Phường Đa Kao', 'Phường Nguyễn Cư Trinh', 'Phường Nguyễn Thái Bình', 'Phường Phạm Ngũ Lão', 'Phường Tân Định'],
                'Quận 3': ['Phường 1', 'Phường 2', 'Phường 3', 'Phường 4', 'Phường 5', 'Phường 6', 'Phường 7', 'Phường 8', 'Phường 9', 'Phường 10', 'Phường 11', 'Phường 12', 'Phường 13', 'Phường 14'],
                'Quận 4': ['Phường 1', 'Phường 2', 'Phường 3', 'Phường 4', 'Phường 6', 'Phường 8', 'Phường 9', 'Phường 10', 'Phường 13', 'Phường 14', 'Phường 15', 'Phường 16', 'Phường 18'],
                'Quận 5': ['Phường 1', 'Phường 2', 'Phường 3', 'Phường 4', 'Phường 5', 'Phường 6', 'Phường 7', 'Phường 8', 'Phường 9', 'Phường 10', 'Phường 11', 'Phường 12', 'Phường 13', 'Phường 14', 'Phường 15'],
                'Quận 6': ['Phường 1', 'Phường 2', 'Phường 3', 'Phường 4', 'Phường 5', 'Phường 6', 'Phường 7', 'Phường 8', 'Phường 9', 'Phường 10', 'Phường 11', 'Phường 12', 'Phường 13', 'Phường 14'],
                'Quận 7': ['Phường Bình Thuận', 'Phường Phú Mỹ', 'Phường Phú Thuận', 'Phường Tân Hưng', 'Phường Tân Kiểng', 'Phường Tân Phong', 'Phường Tân Phú', 'Phường Tân Quy', 'Phường Tân Thuận Đông', 'Phường Tân Thuận Tây'],
                'Quận 8': ['Phường 1', 'Phường 2', 'Phường 3', 'Phường 4', 'Phường 5', 'Phường 6', 'Phường 7', 'Phường 8', 'Phường 9', 'Phường 10', 'Phường 11', 'Phường 12', 'Phường 13', 'Phường 14', 'Phường 15', 'Phường 16'],
                'Quận 10': ['Phường 1', 'Phường 2', 'Phường 3', 'Phường 4', 'Phường 5', 'Phường 6', 'Phường 7', 'Phường 8', 'Phường 9', 'Phường 10', 'Phường 11', 'Phường 12', 'Phường 13', 'Phường 14', 'Phường 15'],
                'Quận 11': ['Phường 1', 'Phường 2', 'Phường 3', 'Phường 4', 'Phường 5', 'Phường 6', 'Phường 7', 'Phường 8', 'Phường 9', 'Phường 10', 'Phường 11', 'Phường 12', 'Phường 13', 'Phường 14', 'Phường 15', 'Phường 16'],
                'Quận 12': ['Phường An Phú Đông', 'Phường Đông Hưng Thuận', 'Phường Hiệp Thành', 'Phường Tân Chánh Hiệp', 'Phường Tân Hưng Thuận', 'Phường Tân Thới Hiệp', 'Phường Tân Thới Nhất', 'Phường Thạnh Lộc', 'Phường Thạnh Xuân', 'Phường Thới An', 'Phường Trung Mỹ Tây'],
                'Quận Bình Tân': ['Phường An Lạc', 'Phường An Lạc A', 'Phường Bình Hưng Hòa', 'Phường Bình Hưng Hòa A', 'Phường Bình Hưng Hòa B', 'Phường Bình Trị Đông', 'Phường Bình Trị Đông A', 'Phường Bình Trị Đông B', 'Phường Tân Tạo', 'Phường Tân Tạo A'],
                'Quận Bình Thạnh': ['Phường 1', 'Phường 2', 'Phường 3', 'Phường 5', 'Phường 6', 'Phường 7', 'Phường 11', 'Phường 12', 'Phường 13', 'Phường 14', 'Phường 15', 'Phường 17', 'Phường 19', 'Phường 21', 'Phường 22', 'Phường 24', 'Phường 25', 'Phường 26', 'Phường 27', 'Phường 28'],
                'Quận Gò Vấp': ['Phường 1', 'Phường 3', 'Phường 4', 'Phường 5', 'Phường 6', 'Phường 7', 'Phường 8', 'Phường 9', 'Phường 10', 'Phường 11', 'Phường 12', 'Phường 13', 'Phường 14', 'Phường 15', 'Phường 16', 'Phường 17'],
                'Quận Phú Nhuận': ['Phường 1', 'Phường 2', 'Phường 3', 'Phường 4', 'Phường 5', 'Phường 7', 'Phường 8', 'Phường 9', 'Phường 10', 'Phường 11', 'Phường 12', 'Phường 13', 'Phường 15', 'Phường 17'],
                'Quận Tân Bình': ['Phường 1', 'Phường 2', 'Phường 3', 'Phường 4', 'Phường 5', 'Phường 6', 'Phường 7', 'Phường 8', 'Phường 9', 'Phường 10', 'Phường 11', 'Phường 12', 'Phường 13', 'Phường 14', 'Phường 15'],
                'Quận Tân Phú': ['Phường Hiệp Tân', 'Phường Hòa Thạnh', 'Phường Phú Thạnh', 'Phường Phú Thọ Hòa', 'Phường Phú Trung', 'Phường Sơn Kỳ', 'Phường Tân Quý', 'Phường Tân Sơn Nhì', 'Phường Tân Thành', 'Phường Tân Thới Hòa', 'Phường Tây Thạnh'],
                'Quận Thủ Đức': ['Phường Bình Chiểu', 'Phường Bình Thọ', 'Phường Hiệp Bình Chánh', 'Phường Hiệp Bình Phước', 'Phường Linh Chiểu', 'Phường Linh Đông', 'Phường Linh Tây', 'Phường Linh Trung', 'Phường Linh Xuân', 'Phường Tam Bình', 'Phường Tam Phú', 'Phường Trường Thọ'],
                'Huyện Bình Chánh': ['Thị trấn Tân Túc', 'Xã An Phú Tây', 'Xã Bình Chánh', 'Xã Bình Hưng', 'Xã Bình Lợi', 'Xã Đa Phước', 'Xã Hưng Long', 'Xã Lê Minh Xuân', 'Xã Phạm Văn Hai', 'Xã Phong Phú', 'Xã Quy Đức', 'Xã Tân Kiên', 'Xã Tân Nhựt', 'Xã Tân Quý Tây', 'Xã Vĩnh Lộc A', 'Xã Vĩnh Lộc B'],
                'Huyện Củ Chi': ['Thị trấn Củ Chi', 'Xã An Nhơn Tây', 'Xã An Phú', 'Xã Bình Mỹ', 'Xã Hòa Phú', 'Xã Nhuận Đức', 'Xã Phạm Văn Cội', 'Xã Phú Hòa Đông', 'Xã Phú Mỹ Hưng', 'Xã Phước Hiệp', 'Xã Phước Thạnh', 'Xã Phước Vĩnh An', 'Xã Tân An Hội', 'Xã Tân Phú Trung', 'Xã Tân Thạnh Đông', 'Xã Tân Thạnh Tây', 'Xã Tân Thông Hội', 'Xã Thái Mỹ', 'Xã Trung An', 'Xã Trung Lập Hạ', 'Xã Trung Lập Thượng'],
                'Huyện Hóc Môn': ['Thị trấn Hóc Môn', 'Xã Bà Điểm', 'Xã Đông Thạnh', 'Xã Nhị Bình', 'Xã Tân Hiệp', 'Xã Tân Thới Nhì', 'Xã Tân Xuân', 'Xã Thới Tam Thôn', 'Xã Trung Chánh', 'Xã Xuân Thới Đông', 'Xã Xuân Thới Sơn', 'Xã Xuân Thới Thượng']
            },
            'Hà Nội': {
                'Quận Ba Đình': ['Phường Cống Vị', 'Phường Điện Biên', 'Phường Đội Cấn', 'Phường Giảng Võ', 'Phường Kim Mã', 'Phường Liễu Giai', 'Phường Ngọc Hà', 'Phường Ngọc Khánh', 'Phường Nguyễn Trung Trực', 'Phường Phúc Xá', 'Phường Quán Thánh', 'Phường Thành Công', 'Phường Trúc Bạch', 'Phường Vĩnh Phúc'],
                'Quận Hoàn Kiếm': ['Phường Chương Dương', 'Phường Cửa Đông', 'Phường Cửa Nam', 'Phường Đồng Xuân', 'Phường Hàng Bạc', 'Phường Hàng Bài', 'Phường Hàng Bồ', 'Phường Hàng Bông', 'Phường Hàng Buồm', 'Phường Hàng Đào', 'Phường Hàng Gai', 'Phường Hàng Mã', 'Phường Hàng Trống', 'Phường Lý Thái Tổ', 'Phường Phan Chu Trinh', 'Phường Phúc Tân', 'Phường Tràng Tiền', 'Phường Trần Hưng Đạo'],
                'Quận Hai Bà Trưng': ['Phường Bạch Đằng', 'Phường Bách Khoa', 'Phường Bạch Mai', 'Phường Cầu Dền', 'Phường Đồng Nhân', 'Phường Đống Mác', 'Phường Lê Đại Hành', 'Phường Minh Khai', 'Phường Nguyễn Du', 'Phường Phạm Đình Hổ', 'Phường Phố Huế', 'Phường Quỳnh Lôi', 'Phường Quỳnh Mai', 'Phường Thanh Lương', 'Phường Thanh Nhân', 'Phường Trương Định', 'Phường Vĩnh Tuy'],
                'Quận Đống Đa': ['Phường Cát Linh', 'Phường Hàng Bột', 'Phường Khâm Thiên', 'Phường Khương Thượng', 'Phường Kim Liên', 'Phường Láng Hạ', 'Phường Láng Thượng', 'Phường Nam Đồng', 'Phường Ngã Tư Sở', 'Phường Ô Chợ Dừa', 'Phường Phương Liên', 'Phường Phương Mai', 'Phường Quang Trung', 'Phường Quốc Tử Giám', 'Phường Thịnh Quang', 'Phường Thổ Quan', 'Phường Trung Liệt', 'Phường Trung Phụng', 'Phường Trung Tự', 'Phường Văn Chương', 'Phường Văn Miếu'],
                'Quận Cầu Giấy': ['Phường Dịch Vọng', 'Phường Dịch Vọng Hậu', 'Phường Mai Dịch', 'Phường Nghĩa Đô', 'Phường Nghĩa Tân', 'Phường Quan Hoa', 'Phường Trung Hòa', 'Phường Yên Hòa'],
                'Quận Tây Hồ': ['Phường Bưởi', 'Phường Nhật Tân', 'Phường Phú Thượng', 'Phường Quảng An', 'Phường Thụy Khuê', 'Phường Tứ Liên', 'Phường Xuân La', 'Phường Yên Phụ'],
                'Quận Thanh Xuân': ['Phường Hạ Đình', 'Phường Khương Mai', 'Phường Khương Trung', 'Phường Kim Giang', 'Phường Nhân Chính', 'Phường Phương Liệt', 'Phường Thanh Xuân Bắc', 'Phường Thanh Xuân Nam', 'Phường Thanh Xuân Trung', 'Phường Thượng Đình'],
                'Quận Long Biên': ['Phường Bồ Đề', 'Phường Châu Yên Đỗ', 'Phường Cự Khối', 'Phường Đức Giang', 'Phường Gia Thụy', 'Phường Giang Biên', 'Phường Long Biên', 'Phường Ngọc Lâm', 'Phường Ngọc Thụy', 'Phường Phúc Đồng', 'Phường Phúc Lợi', 'Phường Sài Đồng', 'Phường Thạch Bàn', 'Phường Thượng Thanh', 'Phường Việt Hưng']
            },
            'Đà Nẵng': {
                'Quận Hải Châu': ['Phường Bình Hiên', 'Phường Bình Thuận', 'Phường Hải Châu I', 'Phường Hải Châu II', 'Phường Hòa Cường Bắc', 'Phường Hòa Cường Nam', 'Phường Hòa Thuận Đông', 'Phường Hòa Thuận Tây', 'Phường Nam Dương', 'Phường Phước Ninh', 'Phường Thạch Thang', 'Phường Thanh Bình', 'Phường Thuận Phước'],
                'Quận Thanh Khê': ['Phường An Khê', 'Phường Chính Gián', 'Phường Hòa Khê', 'Phường Tam Thuận', 'Phường Tân Chính', 'Phường Thạc Gián', 'Phường Thanh Khê Đông', 'Phường Thanh Khê Tây', 'Phường Vĩnh Trung', 'Phường Xuân Hà'],
                'Quận Sơn Trà': ['Phường An Hải Bắc', 'Phường An Hải Đông', 'Phường An Hải Tây', 'Phường Mân Thái', 'Phường Nại Hiên Đông', 'Phường Phước Mỹ', 'Phường Thọ Quang'],
                'Quận Ngũ Hành Sơn': ['Phường Hòa Hải', 'Phường Hòa Quý', 'Phường Khuê Mỹ', 'Phường Mỹ An', 'Phường Hòa Quý'],
                'Quận Liên Chiểu': ['Phường Hòa Hiệp Bắc', 'Phường Hòa Hiệp Nam', 'Phường Hòa Khánh Bắc', 'Phường Hòa Khánh Nam', 'Phường Hòa Minh'],
                'Quận Cẩm Lệ': ['Phường Hòa An', 'Phường Hòa Phát', 'Phường Hòa Thọ Đông', 'Phường Hòa Thọ Tây', 'Phường Hòa Xuân', 'Phường Khuê Trung']
            }
        };
        
        // Xử lý khi chọn tỉnh/thành
        const provinceSelect = document.getElementById('provinceSelect');
        const districtSelect = document.getElementById('districtSelect');
        const wardSelect = document.getElementById('wardSelect');
        
        if (provinceSelect) {
            provinceSelect.addEventListener('change', function() {
                const province = this.value;
                
                // Reset district và ward
                districtSelect.innerHTML = '<option value="">Chọn quận/ huyện</option>';
                wardSelect.innerHTML = '<option value="">Chọn phường/ xã</option>';
                
                // Load districts
                if (province && addressData[province]) {
                    const districts = Object.keys(addressData[province]);
                    districts.forEach(district => {
                        const option = document.createElement('option');
                        option.value = district;
                        option.textContent = district;
                        districtSelect.appendChild(option);
                    });
                }
            });
        }
        
        // Xử lý khi chọn quận/huyện
        if (districtSelect) {
            districtSelect.addEventListener('change', function() {
                const province = provinceSelect.value;
                const district = this.value;
                
                // Reset ward
                wardSelect.innerHTML = '<option value="">Chọn phường/ xã</option>';
                
                // Load wards
                if (province && district && addressData[province] && addressData[province][district]) {
                    const wards = addressData[province][district];
                    wards.forEach(ward => {
                        const option = document.createElement('option');
                        option.value = ward;
                        option.textContent = ward;
                        wardSelect.appendChild(option);
                    });
                }
            });
        }
    </script>
</body>
</html>
