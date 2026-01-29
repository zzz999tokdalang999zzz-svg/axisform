<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Thanh toán - Interior Shop</title>
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/cart.css') }}">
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
                                <a href="{{ url('/') }}" class="breadcrumb-link">Trang chủ</a>
                                <span class="breadcrumb-separator">›</span>
                                <a href="{{ url('/cart') }}" class="breadcrumb-link">Giỏ hàng</a>
                                <span class="breadcrumb-separator">›</span>
                                <span class="breadcrumb-current">Thanh toán</span>
                            </div>
                        </div>

                        <h3 class="section-title">Thông tin giao hàng</h3>
                        <p class="login-prompt">Quý khách đã có tài khoản? <a href="#" onclick="openLoginModal(); return false;" class="login-link">Đăng nhập</a></p>

                        <form class="checkout-form" action="{{ url('/checkout/process') }}" method="POST" id="checkoutForm">
                            @csrf
                            <div class="form-group">
                                <input type="text" name="fullname" id="fullname" class="form-input" placeholder="Họ và tên" required minlength="3" maxlength="100">
                                <span class="error-message" id="fullnameError"></span>
                            </div>

                            <div class="form-row">
                                <div class="form-group form-group-half">
                                    <input type="email" name="email" id="email" class="form-input" placeholder="Email" required pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$">
                                    <span class="error-message" id="emailError"></span>
                                </div>
                                <div class="form-group form-group-half">
                                    <input type="tel" name="phone" id="phone" class="form-input" placeholder="Số điện thoại (VD: 0912345678)" required pattern="(84|0[3|5|7|8|9])+([0-9]{8})\b" maxlength="11">
                                    <span class="error-message" id="phoneError"></span>
                                </div>
                            </div>

                            <div class="form-group">
                                <input type="text" name="address" id="address" class="form-input" placeholder="Địa chỉ (Số nhà, tên đường...)" required minlength="10">
                                <span class="error-message" id="addressError"></span>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Ghi chú thêm <span style="color: #999; font-weight: 400;">(Không bắt buộc)</span></label>
                                <textarea name="notes" id="notes" class="form-input" rows="3" placeholder="VD: Nhà tầng 5 không có thang máy, cần giao buổi sáng, gọi trước 30 phút..." style="resize: vertical; font-family: inherit;"></textarea>
                                <span style="font-size: 12px; color: #666; display: block; margin-top: 5px;">
                                    💡 Ghi chú giúp chúng tôi báo giá vận chuyển chính xác hơn
                                </span>
                            </div>
                            
                            <style>
                                .error-message {
                                    display: block;
                                    color: #dc3545;
                                    font-size: 12px;
                                    margin-top: 5px;
                                    min-height: 18px;
                                }
                                .form-input.error, .form-select.error {
                                    border-color: #dc3545 !important;
                                }
                                .form-input.success, .form-select.success {
                                    border-color: #28a745 !important;
                                }
                            </style>

                            <div class="form-row">
                                <div class="form-group form-group-third">
                                    <label class="form-label">Tỉnh/ Thành</label>
                                    <select name="province" id="provinceSelect" class="form-select" required>
                                        <option value="">Chọn tỉnh/ thành</option>
                                        <option value="Hồ Chí Minh" selected>TP. Hồ Chí Minh</option>
                                        <option value="Hà Nội">Hà Nội</option>
                                        <option value="Đà Nẵng">Đà Nẵng</option>
                                        <option value="Cần Thơ">Cần Thơ</option>
                                        <option value="Hải Phòng">Hải Phòng</option>
                                        <option value="An Giang">An Giang</option>
                                        <option value="Bà Rịa - Vũng Tàu">Bà Rịa - Vũng Tàu</option>
                                        <option value="Bắc Giang">Bắc Giang</option>
                                        <option value="Bắc Kạn">Bắc Kạn</option>
                                        <option value="Bạc Liêu">Bạc Liêu</option>
                                        <option value="Bắc Ninh">Bắc Ninh</option>
                                        <option value="Bến Tre">Bến Tre</option>
                                        <option value="Bình Định">Bình Định</option>
                                        <option value="Bình Dương">Bình Dương</option>
                                        <option value="Bình Phước">Bình Phước</option>
                                        <option value="Bình Thuận">Bình Thuận</option>
                                        <option value="Cà Mau">Cà Mau</option>
                                        <option value="Cao Bằng">Cao Bằng</option>
                                        <option value="Đắk Lắk">Đắk Lắk</option>
                                        <option value="Đắk Nông">Đắk Nông</option>
                                        <option value="Điện Biên">Điện Biên</option>
                                        <option value="Đồng Nai">Đồng Nai</option>
                                        <option value="Đồng Tháp">Đồng Tháp</option>
                                        <option value="Gia Lai">Gia Lai</option>
                                        <option value="Hà Giang">Hà Giang</option>
                                        <option value="Hà Nam">Hà Nam</option>
                                        <option value="Hà Tĩnh">Hà Tĩnh</option>
                                        <option value="Hải Dương">Hải Dương</option>
                                        <option value="Hậu Giang">Hậu Giang</option>
                                        <option value="Hòa Bình">Hòa Bình</option>
                                        <option value="Hưng Yên">Hưng Yên</option>
                                        <option value="Khánh Hòa">Khánh Hòa</option>
                                        <option value="Kiên Giang">Kiên Giang</option>
                                        <option value="Kon Tum">Kon Tum</option>
                                        <option value="Lai Châu">Lai Châu</option>
                                        <option value="Lâm Đồng">Lâm Đồng</option>
                                        <option value="Lạng Sơn">Lạng Sơn</option>
                                        <option value="Lào Cai">Lào Cai</option>
                                        <option value="Long An">Long An</option>
                                        <option value="Nam Định">Nam Định</option>
                                        <option value="Nghệ An">Nghệ An</option>
                                        <option value="Ninh Bình">Ninh Bình</option>
                                        <option value="Ninh Thuận">Ninh Thuận</option>
                                        <option value="Phú Thọ">Phú Thọ</option>
                                        <option value="Phú Yên">Phú Yên</option>
                                        <option value="Quảng Bình">Quảng Bình</option>
                                        <option value="Quảng Nam">Quảng Nam</option>
                                        <option value="Quảng Ngãi">Quảng Ngãi</option>
                                        <option value="Quảng Ninh">Quảng Ninh</option>
                                        <option value="Quảng Trị">Quảng Trị</option>
                                        <option value="Sóc Trăng">Sóc Trăng</option>
                                        <option value="Sơn La">Sơn La</option>
                                        <option value="Tây Ninh">Tây Ninh</option>
                                        <option value="Thái Bình">Thái Bình</option>
                                        <option value="Thái Nguyên">Thái Nguyên</option>
                                        <option value="Thanh Hóa">Thanh Hóa</option>
                                        <option value="Thừa Thiên Huế">Thừa Thiên Huế</option>
                                        <option value="Tiền Giang">Tiền Giang</option>
                                        <option value="Trà Vinh">Trà Vinh</option>
                                        <option value="Tuyên Quang">Tuyên Quang</option>
                                        <option value="Vĩnh Long">Vĩnh Long</option>
                                        <option value="Vĩnh Phúc">Vĩnh Phúc</option>
                                        <option value="Yên Bái">Yên Bái</option>
                                    </select>
                                </div>
                                <div class="form-group form-group-third">
                                    <label class="form-label">Quận/ Huyện</label>
                                    <select name="district" id="districtSelect" class="form-select" required disabled>
                                        <option value="">Chọn quận/ huyện</option>
                                        <!-- Will be populated dynamically based on province -->
                                    </select>
                                </div>
                                <div class="form-group form-group-third">
                                    <label class="form-label">Phường/ Xã</label>
                                    <select name="ward" id="wardSelect" class="form-select" disabled>
                                        <option value="">Chọn phường/ xã</option>
                                        <!-- Will be populated dynamically based on district -->
                                    </select>
                                </div>
                            </div>

                            <h3 class="section-title">Phương thức vận chuyển</h3>
                            <div class="shipping-methods" id="shippingMethods">
                                <!-- Free shipping for TP.HCM only -->
                                <label class="shipping-option shipping-free" id="freeShippingOption" style="display: none;">
                                    <input type="radio" name="shipping_method" value="free" id="freeShippingRadio">
                                    <span class="shipping-icon">🚚</span>
                                    <div class="shipping-details">
                                        <span class="shipping-name" style="font-weight: 600;">Miễn phí giao hàng & lắp đặt</span>
                                        <span class="shipping-desc" style="font-size: 12px; color: #666; display: block; margin-top: 4px;">
                                            ✅ Áp dụng cho tất cả quận/huyện thuộc TP.HCM<br>
                                            ✅ Bao gồm: Vận chuyển + Lắp đặt + Hướng dẫn sử dụng<br>
                                            ⏰ Giao trong 1-3 ngày làm việc
                                        </span>
                                    </div>
                                    <span class="shipping-price" style="color: #28a745; font-weight: 700; font-size: 16px;">MIỄN PHÍ</span>
                                </label>

                                <!-- Contact for quote - Other provinces -->
                                <label class="shipping-option" id="contactShippingOption" style="display: none;">
                                    <input type="radio" name="shipping_method" value="contact" id="contactShippingRadio">
                                    <span class="shipping-icon">📞</span>
                                    <div class="shipping-details">
                                        <span class="shipping-name" style="font-weight: 600;">Liên hệ báo giá vận chuyển</span>
                                        <span class="shipping-desc" style="font-size: 12px; color: #666; display: block; margin-top: 4px;">
                                            📦 Vận chuyển bằng xe tải chuyên dụng nội thất<br>
                                            🔧 Bao gồm: Vận chuyển + Lắp đặt + Bảo hành<br>
                                            💰 Phí vận chuyển phụ thuộc vào: khoảng cách, khối lượng, tầng lầu<br>
                                            📞 Chúng tôi sẽ liên hệ báo giá cụ thể trong vòng 2 giờ
                                        </span>
                                    </div>
                                    <span class="shipping-price" style="color: #007bff; font-weight: 600;">Báo giá</span>
                                </label>

                                <!-- Pickup at showroom -->
                                <label class="shipping-option" id="pickupShippingOption" style="display: none;">
                                    <input type="radio" name="shipping_method" value="pickup" id="pickupShippingRadio">
                                    <span class="shipping-icon">🏪</span>
                                    <div class="shipping-details">
                                        <span class="shipping-name" style="font-weight: 600;">Nhận tại cửa hàng / Kho</span>
                                        <span class="shipping-desc" style="font-size: 12px; color: #666; display: block; margin-top: 4px;">
                                            📍 Địa chỉ: 123 Nguyễn Văn Linh, Quận 7, TP.HCM<br>
                                            ⏰ Thứ 2 - Thứ 7: 8:00 - 18:00 | Chủ nhật: 9:00 - 17:00<br>
                                            📞 Vui lòng đặt hàng trước ít nhất 24 giờ
                                        </span>
                                    </div>
                                    <span class="shipping-price" style="color: #28a745; font-weight: 700; font-size: 16px;">MIỄN PHÍ</span>
                                </label>

                                <input type="hidden" name="shipping_fee" id="shippingFeeInput" value="0">
                                
                                <!-- Note for contact shipping -->
                                <div id="contactShippingNote" style="display: none; background: #e7f3ff; padding: 15px; border-radius: 8px; margin-top: 15px; border-left: 4px solid #007bff;">
                                    <h4 style="margin: 0 0 10px 0; font-size: 14px; color: #004085;">
                                        <strong>📋 Thông tin quan trọng về vận chuyển nội thất:</strong>
                                    </h4>
                                    <ul style="margin: 0; padding-left: 20px; font-size: 13px; color: #004085; line-height: 1.8;">
                                        <li>Phí vận chuyển <strong>tham khảo</strong> các tỉnh lân cận: <strong>200.000₫ - 500.000₫</strong></li>
                                        <li>Phí vận chuyển <strong>tham khảo</strong> các tỉnh xa: <strong>500.000₫ - 2.000.000₫</strong></li>
                                        <li>Vui lòng chuẩn bị thang máy hoặc thông báo số tầng để chúng tôi hỗ trợ</li>
                                        <li>Chúng tôi sẽ <strong>liên hệ xác nhận</strong> phí chính xác trước khi giao hàng</li>
                                        <li>Bạn có thể <strong>hủy đơn miễn phí</strong> nếu không đồng ý với phí vận chuyển</li>
                                    </ul>
                                </div>

                                <!-- Pickup note -->
                                <div id="pickupNote" style="display: none; background: #d4edda; padding: 15px; border-radius: 8px; margin-top: 15px; border-left: 4px solid #28a745;">
                                    <p style="margin: 0; font-size: 13px; color: #155724; line-height: 1.6;">
                                        <strong>🎉 Tuyệt vời!</strong> Bạn đã chọn nhận hàng tại cửa hàng.<br>
                                        Chúng tôi sẽ chuẩn bị đơn hàng trong vòng <strong>24 giờ</strong> và gọi điện xác nhận khi sẵn sàng.<br>
                                        Vui lòng mang theo <strong>CMND/CCCD</strong> và <strong>mã đơn hàng</strong> khi đến nhận.
                                    </p>
                                </div>
                            </div>

                            <h3 class="section-title">Phương thức thanh toán</h3>
                            <div class="payment-methods">
                                <!-- COD - Cash on Delivery -->
                                <label class="payment-option">
                                    <input type="radio" name="payment_method" value="cod" checked>
                                    <span class="payment-icon">💵</span>
                                    <span class="payment-label">Thanh toán khi nhận hàng (COD)</span>
                                    <span class="payment-desc" style="font-size: 12px; color: #666; display: block; margin-left: 40px; margin-top: 4px;">Thanh toán bằng tiền mặt khi nhận hàng</span>
                                </label>

                                <!-- Bank Transfer -->
                                <label class="payment-option">
                                    <input type="radio" name="payment_method" value="bank_transfer">
                                    <span class="payment-icon">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                            <rect x="2" y="5" width="20" height="14" rx="2" stroke="currentColor" stroke-width="1.5"/>
                                            <path d="M2 10h20" stroke="currentColor" stroke-width="1.5"/>
                                        </svg>
                                    </span>
                                    <span class="payment-label">Chuyển khoản ngân hàng</span>
                                    <span class="payment-desc" style="font-size: 12px; color: #666; display: block; margin-left: 40px; margin-top: 4px;">Chuyển khoản trước - Giao hàng sau khi nhận được thanh toán</span>
                                </label>

                                <div class="bank-info" id="bankInfo" style="display: none; background: #f8f9fa; padding: 15px; margin: 10px 0 15px 40px; border-radius: 8px; border-left: 3px solid #007bff;">
                                    <p style="margin: 5px 0; font-size: 14px;"><strong>🏦 Ngân hàng:</strong> Vietcombank - Chi nhánh TP.HCM</p>
                                    <p style="margin: 5px 0; font-size: 14px;"><strong>👤 Chủ tài khoản:</strong> INTERIOR SHOP</p>
                                    <p style="margin: 5px 0; font-size: 14px;"><strong>🔢 Số tài khoản:</strong> <span style="color: #007bff; font-weight: bold;">0071001303667</span></p>
                                    <p style="margin: 5px 0; font-size: 14px;"><strong>✍️ Nội dung CK:</strong> <span style="color: #dc3545; font-weight: bold;">[Họ tên] - [Số điện thoại]</span></p>
                                    <p style="margin: 10px 0 0 0; font-size: 12px; color: #666;">💡 Sau khi chuyển khoản, vui lòng chụp ảnh hoá đơn và gửi cho shop để được xử lý đơn hàng nhanh chóng.</p>
                                </div>

                                <!-- Card on Delivery (POS) -->
                                <label class="payment-option">
                                    <input type="radio" name="payment_method" value="pos">
                                    <span class="payment-icon">💳</span>
                                    <span class="payment-label">Quẹt thẻ khi nhận hàng (POS)</span>
                                    <span class="payment-desc" style="font-size: 12px; color: #666; display: block; margin-left: 40px; margin-top: 4px;">Thanh toán bằng thẻ ATM/Visa/MasterCard khi nhận hàng</span>
                                </label>

                                <!-- VNPay -->
                                <label class="payment-option">
                                    <input type="radio" name="payment_method" value="vnpay">
                                    <span class="payment-icon">
                                        <img src="https://cdn.haitrieu.com/wp-content/uploads/2022/10/Logo-VNPAY-QR.png" alt="VNPay" style="width: 28px; height: 28px; object-fit: contain;">
                                    </span>
                                    <span class="payment-label">Thanh toán online qua VNPay</span>
                                    <span class="payment-desc" style="font-size: 12px; color: #666; display: block; margin-left: 40px; margin-top: 4px;">Hỗ trợ: ATM, Visa, MasterCard, JCB, QR Code, Internet Banking</span>
                                </label>

                                <!-- MoMo -->
                                <label class="payment-option">
                                    <input type="radio" name="payment_method" value="momo">
                                    <span class="payment-icon">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                            <circle cx="12" cy="12" r="10" fill="#A50064"/>
                                            <text x="50%" y="50%" text-anchor="middle" dy=".35em" fill="white" font-weight="bold" font-size="12" font-family="Arial">M</text>
                                        </svg>
                                    </span>
                                    <span class="payment-label">Ví điện tử MoMo</span>
                                    <span class="payment-desc" style="font-size: 12px; color: #666; display: block; margin-left: 40px; margin-top: 4px;">Thanh toán bằng ví điện tử MoMo</span>
                                </label>

                                <!-- ZaloPay -->
                                <label class="payment-option">
                                    <input type="radio" name="payment_method" value="zalopay">
                                    <span class="payment-icon">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                            <circle cx="12" cy="12" r="10" fill="#0068FF"/>
                                            <text x="50%" y="50%" text-anchor="middle" dy=".35em" fill="white" font-weight="bold" font-size="12" font-family="Arial">Z</text>
                                        </svg>
                                    </span>
                                    <span class="payment-label">Ví điện tử ZaloPay</span>
                                    <span class="payment-desc" style="font-size: 12px; color: #666; display: block; margin-left: 40px; margin-top: 4px;">Thanh toán bằng ví điện tử ZaloPay</span>
                                </label>
                            </div>

                            <script>
                                // Show/hide bank info when bank_transfer is selected
                                document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
                                    radio.addEventListener('change', function() {
                                        const bankInfo = document.getElementById('bankInfo');
                                        if (this.value === 'bank_transfer' && this.checked) {
                                            bankInfo.style.display = 'block';
                                        } else {
                                            bankInfo.style.display = 'none';
                                        }
                                    });
                                });
                            </script>

                            <div class="form-footer">
                                <a href="{{ url('/cart') }}" class="btn-back">← Giỏ hàng</a>
                                <button type="submit" class="btn-complete" id="btnCheckout">
                                    <span class="btn-text">Hoàn tất đơn hàng</span>
                                    <span class="btn-loading" style="display: none;">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" style="animation: spin 1s linear infinite;">
                                            <circle cx="12" cy="12" r="10" stroke-width="3" stroke-dasharray="31.4 31.4" stroke-linecap="round"/>
                                        </svg>
                                        Đang xử lý...
                                    </span>
                                </button>
                            </div>
                            
                            <style>
                                @keyframes spin {
                                    to { transform: rotate(360deg); }
                                }
                                .btn-complete {
                                    position: relative;
                                }
                                .btn-complete:disabled {
                                    opacity: 0.7;
                                    cursor: not-allowed;
                                }
                                .btn-loading {
                                    display: flex;
                                    align-items: center;
                                    gap: 8px;
                                }
                            </style>
                        </form>

                        <div class="powered-by">Powered by Haravan</div>
                    </div>

                    <!-- RIGHT COLUMN: Tóm tắt đơn hàng -->
                    <div class="order-summary-section">
                        <div class="order-summary-sticky">
                            @foreach($cart as $productId => $item)
                                <div class="summary-item" data-product-id="{{ $productId }}">
                                    <div class="summary-item-image">
                                        @php
                                            $imageUrl = get_product_image_url($item['anh_sanpham'], 'thumbnail');
                                        @endphp
                                        <img src="{{ $imageUrl }}" alt="{{ $item['ten_sanpham'] }}" loading="lazy" onerror="this.onerror=null; this.src='{{ asset('img/placeholder.png') }}';">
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
                                    <span class="total-value" id="cartSubtotal">{{ number_format($total, 0, ',', '.') }}₫</span>
                                </div>
                                <div class="total-row">
                                    <span class="total-label">Phí vận chuyển</span>
                                    <span class="total-value" id="shippingFeeDisplay">—</span>
                                </div>
                            </div>

                            <div class="order-final-total">
                                <span class="final-label">Tổng cộng</span>
                                <div class="final-price-wrapper">
                                    <span class="final-currency">VND</span>
                                    <span class="final-price" id="finalTotal">{{ number_format($total, 0, ',', '.') }}₫</span>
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
        const cartSubtotal = {{ $total }};
        
        // Complete Vietnam address data (cascading)
        const vietnamAddress = {
            'Hồ Chí Minh': {
                'Quận 1': ['Phường Tân Định', 'Phường Đa Kao', 'Phường Bến Nghé', 'Phường Bến Thành', 'Phường Nguyễn Thái Bình', 'Phường Phạm Ngũ Lão', 'Phường Cầu Ông Lãnh', 'Phường Cô Giang', 'Phường Nguyễn Cư Trinh', 'Phường Cầu Kho'],
                'Quận 3': ['Phường 01', 'Phường 02', 'Phường 03', 'Phường 04', 'Phường 05', 'Phường 06', 'Phường 07', 'Phường 08', 'Phường 09', 'Phường 10', 'Phường 11', 'Phường 12', 'Phường 13', 'Phường 14'],
                'Quận 4': ['Phường 01', 'Phường 02', 'Phường 03', 'Phường 04', 'Phường 05', 'Phường 06', 'Phường 08', 'Phường 09', 'Phường 10', 'Phường 13', 'Phường 14', 'Phường 15', 'Phường 16', 'Phường 18'],
                'Quận 5': ['Phường 01', 'Phường 02', 'Phường 03', 'Phường 04', 'Phường 05', 'Phường 06', 'Phường 07', 'Phường 08', 'Phường 09', 'Phường 10', 'Phường 11', 'Phường 12', 'Phường 13', 'Phường 14', 'Phường 15'],
                'Quận 6': ['Phường 01', 'Phường 02', 'Phường 03', 'Phường 04', 'Phường 05', 'Phường 06', 'Phường 07', 'Phường 08', 'Phường 09', 'Phường 10', 'Phường 11', 'Phường 12', 'Phường 13', 'Phường 14'],
                'Quận 7': ['Phường Tân Thuận Đông', 'Phường Tân Thuận Tây', 'Phường Tân Kiểng', 'Phường Tân Hưng', 'Phường Bình Thuận', 'Phường Tân Quy', 'Phường Phú Thuận', 'Phường Tân Phú', 'Phường Tân Phong', 'Phường Phú Mỹ'],
                'Quận 8': ['Phường 01', 'Phường 02', 'Phường 03', 'Phường 04', 'Phường 05', 'Phường 06', 'Phường 07', 'Phường 08', 'Phường 09', 'Phường 10', 'Phường 11', 'Phường 12', 'Phường 13', 'Phường 14', 'Phường 15', 'Phường 16'],
                'Quận 10': ['Phường 01', 'Phường 02', 'Phường 03', 'Phường 04', 'Phường 05', 'Phường 06', 'Phường 07', 'Phường 08', 'Phường 09', 'Phường 10', 'Phường 11', 'Phường 12', 'Phường 13', 'Phường 14', 'Phường 15'],
                'Quận 11': ['Phường 01', 'Phường 02', 'Phường 03', 'Phường 04', 'Phường 05', 'Phường 06', 'Phường 07', 'Phường 08', 'Phường 09', 'Phường 10', 'Phường 11', 'Phường 12', 'Phường 13', 'Phường 14', 'Phường 15', 'Phường 16'],
                'Quận 12': ['Phường Thạnh Xuân', 'Phường Thạnh Lộc', 'Phường Hiệp Thành', 'Phường Thới An', 'Phường Tân Chánh Hiệp', 'Phường An Phú Đông', 'Phường Tân Thới Hiệp', 'Phường Trung Mỹ Tây', 'Phường Tân Hưng Thuận', 'Phường Đông Hưng Thuận', 'Phường Tân Thới Nhất'],
                'Quận Bình Tân': ['Phường Bình Hưng Hòa', 'Phường Bình Hưng Hòa A', 'Phường Bình Hưng Hòa B', 'Phường Bình Trị Đông', 'Phường Bình Trị Đông A', 'Phường Bình Trị Đông B', 'Phường Tân Tạo', 'Phường Tân Tạo A', 'Phường An Lạc', 'Phường An Lạc A'],
                'Quận Bình Thạnh': ['Phường 01', 'Phường 02', 'Phường 03', 'Phường 05', 'Phường 06', 'Phường 07', 'Phường 11', 'Phường 12', 'Phường 13', 'Phường 14', 'Phường 15', 'Phường 17', 'Phường 19', 'Phường 21', 'Phường 22', 'Phường 24', 'Phường 25', 'Phường 26', 'Phường 27', 'Phường 28'],
                'Quận Gò Vấp': ['Phường 01', 'Phường 03', 'Phường 04', 'Phường 05', 'Phường 06', 'Phường 07', 'Phường 08', 'Phường 09', 'Phường 10', 'Phường 11', 'Phường 12', 'Phường 13', 'Phường 14', 'Phường 15', 'Phường 16', 'Phường 17'],
                'Quận Phú Nhuận': ['Phường 01', 'Phường 02', 'Phường 03', 'Phường 04', 'Phường 05', 'Phường 07', 'Phường 08', 'Phường 09', 'Phường 10', 'Phường 11', 'Phường 12', 'Phường 13', 'Phường 15', 'Phường 17'],
                'Quận Tân Bình': ['Phường 01', 'Phường 02', 'Phường 03', 'Phường 04', 'Phường 05', 'Phường 06', 'Phường 07', 'Phường 08', 'Phường 09', 'Phường 10', 'Phường 11', 'Phường 12', 'Phường 13', 'Phường 14', 'Phường 15'],
                'Quận Tân Phú': ['Phường Tân Sơn Nhì', 'Phường Tây Thạnh', 'Phường Sơn Kỳ', 'Phường Tân Quý', 'Phường Tân Thành', 'Phường Phú Thọ Hòa', 'Phường Phú Thạnh', 'Phường Phú Trung', 'Phường Hòa Thạnh', 'Phường Hiệp Tân', 'Phường Tân Thới Hòa'],
                'Thành phố Thủ Đức': ['Phường Linh Xuân', 'Phường Bình Chiểu', 'Phường Linh Trung', 'Phường Tam Bình', 'Phường Tam Phú', 'Phường Hiệp Bình Phước', 'Phường Hiệp Bình Chánh', 'Phường Linh Chiểu', 'Phường Linh Tây', 'Phường Linh Đông', 'Phường Bình Thọ', 'Phường Trường Thọ', 'Phường Long Bình', 'Phường Long Thạnh Mỹ', 'Phường Tân Phú', 'Phường Hiệp Phú', 'Phường Tăng Nhơn Phú A', 'Phường Tăng Nhơn Phú B', 'Phường Phước Long A', 'Phường Phước Long B', 'Phường Trường Thạnh', 'Phường Long Phước', 'Phường Long Trường', 'Phường Phước Bình', 'Phường Phú Hữu'],
                'Huyện Bình Chánh': ['Thị trấn Tân Túc', 'Xã Phạm Văn Hai', 'Xã Vĩnh Lộc A', 'Xã Vĩnh Lộc B', 'Xã Bình Lợi', 'Xã Lê Minh Xuân', 'Xã Tân Nhựt', 'Xã Tân Kiên', 'Xã Bình Hưng', 'Xã Phong Phú', 'Xã An Phú Tây', 'Xã Hưng Long', 'Xã Đa Phước', 'Xã Tân Quý Tây', 'Xã Bình Chánh', 'Xã Quy Đức'],
                'Huyện Cần Giờ': ['Thị trấn Cần Thạnh', 'Xã Bình Khánh', 'Xã Tam Thôn Hiệp', 'Xã An Thới Đông', 'Xã Thạnh An', 'Xã Long Hòa', 'Xã Lý Nhơn'],
                'Huyện Củ Chi': ['Thị trấn Củ Chi', 'Xã Phú Mỹ Hưng', 'Xã An Phú', 'Xã Trung Lập Thượng', 'Xã An Nhơn Tây', 'Xã Nhuận Đức', 'Xã Phạm Văn Cội', 'Xã Phú Hòa Đông', 'Xã Trung Lập Hạ', 'Xã Trung An', 'Xã Phước Thạnh', 'Xã Phước Hiệp', 'Xã Tân An Hội', 'Xã Phước Vĩnh An', 'Xã Thái Mỹ', 'Xã Tân Thạnh Đông', 'Xã Hòa Phú', 'Xã Tân Thạnh Tây', 'Xã Bình Mỹ', 'Xã Tân Phú Trung', 'Xã Tân Thông Hội'],
                'Huyện Hóc Môn': ['Thị trấn Hóc Môn', 'Xã Tân Hiệp', 'Xã Nhị Bình', 'Xã Đông Thạnh', 'Xã Tân Thới Nhì', 'Xã Thới Tam Thôn', 'Xã Xuân Thới Sơn', 'Xã Tân Xuân', 'Xã Xuân Thới Đông', 'Xã Trung Chánh', 'Xã Xuân Thới Thượng', 'Xã Bà Điểm'],
                'Huyện Nhà Bè': ['Thị trấn Nhà Bè', 'Xã Phước Kiển', 'Xã Phước Lộc', 'Xã Nhơn Đức', 'Xã Phú Xuân', 'Xã Long Thới', 'Xã Hiệp Phước']
            },
            'Hà Nội': {
                'Quận Ba Đình': ['Phường Phúc Xá', 'Phường Trúc Bạch', 'Phường Vĩnh Phúc', 'Phường Cống Vị', 'Phường Liễu Giai', 'Phường Nguyễn Trung Trực', 'Phường Quán Thánh', 'Phường Ngọc Hà', 'Phường Điện Biên', 'Phường Đội Cấn', 'Phường Ngọc Khánh', 'Phường Kim Mã', 'Phường Giảng Võ', 'Phường Thành Công'],
                'Quận Hoàn Kiếm': ['Phường Phúc Tân', 'Phường Đồng Xuân', 'Phường Hàng Mã', 'Phường Hàng Buồm', 'Phường Hàng Đào', 'Phường Hàng Bồ', 'Phường Cửa Đông', 'Phường Lý Thái Tổ', 'Phường Hàng Bạc', 'Phường Hàng Gai', 'Phường Chương Dương', 'Phường Hàng Trống', 'Phường Cửa Nam', 'Phường Hàng Bông', 'Phường Tràng Tiền', 'Phường Trần Hưng Đạo', 'Phường Phan Chu Trinh', 'Phường Hàng Bài'],
                'Quận Tây Hồ': ['Phường Phú Thượng', 'Phường Nhật Tân', 'Phường Tứ Liên', 'Phường Quảng An', 'Phường Xuân La', 'Phường Yên Phụ', 'Phường Bưởi', 'Phường Thụy Khuê'],
                'Quận Long Biên': ['Phường Thượng Thanh', 'Phường Ngọc Thụy', 'Phường Giang Biên', 'Phường Đức Giang', 'Phường Việt Hưng', 'Phường Gia Thụy', 'Phường Ngọc Lâm', 'Phường Phúc Lợi', 'Phường Bồ Đề', 'Phường Sài Đồng', 'Phường Long Biên', 'Phường Thạch Bàn', 'Phường Phúc Đồng', 'Phường Cự Khối'],
                'Quận Cầu Giấy': ['Phường Nghĩa Đô', 'Phường Nghĩa Tân', 'Phường Mai Dịch', 'Phường Dịch Vọng', 'Phường Dịch Vọng Hậu', 'Phường Quan Hoa', 'Phường Yên Hòa', 'Phường Trung Hòa'],
                'Quận Đống Đa': ['Phường Cát Linh', 'Phường Văn Miếu', 'Phường Quốc Tử Giám', 'Phường Láng Thượng', 'Phường Ô Chợ Dừa', 'Phường Văn Chương', 'Phường Hàng Bột', 'Phường Láng Hạ', 'Phường Khâm Thiên', 'Phường Thổ Quan', 'Phường Nam Đồng', 'Phường Trung Phụng', 'Phường Quang Trung', 'Phường Trung Liệt', 'Phường Phương Liên', 'Phường Thịnh Quang', 'Phường Trung Tự', 'Phường Kim Liên', 'Phường Phương Mai', 'Phường Ngã Tư Sở', 'Phường Khương Thượng'],
                'Quận Hai Bà Trưng': ['Phường Nguyễn Du', 'Phường Bạch Đằng', 'Phường Phạm Đình Hổ', 'Phường Lê Đại Hành', 'Phường Đồng Nhân', 'Phường Phố Huế', 'Phường Đống Mác', 'Phường Thanh Lương', 'Phường Thanh Nhàn', 'Phường Cầu Dẫn', 'Phường Bách Khoa', 'Phường Đồng Tâm', 'Phường Vĩnh Tuy', 'Phường Bạch Mai', 'Phường Quỳnh Mai', 'Phường Quỳnh Lôi', 'Phường Minh Khai', 'Phường Trương Định'],
                'Quận Hoàng Mai': ['Phường Thanh Trì', 'Phường Vĩnh Hưng', 'Phường Định Công', 'Phường Mai Động', 'Phường Tương Mai', 'Phường Đại Kim', 'Phường Tân Mai', 'Phường Hoàng Văn Thụ', 'Phường Giáp Bát', 'Phường Lĩnh Nam', 'Phường Thịnh Liệt', 'Phường Trần Phú', 'Phường Hoàng Liệt', 'Phường Yên Sở'],
                'Quận Thanh Xuân': ['Phường Nhân Chính', 'Phường Thượng Đình', 'Phường Khương Trung', 'Phường Khương Mai', 'Phường Thanh Xuân Trung', 'Phường Phương Liệt', 'Phường Hạ Đình', 'Phường Khương Đình', 'Phường Thanh Xuân Bắc', 'Phường Thanh Xuân Nam', 'Phường Kim Giang'],
                'Quận Hà Đông': ['Phường Nguyễn Trãi', 'Phường Mộ Lao', 'Phường Văn Quán', 'Phường Vĩnh Hưng', 'Phường Yết Kiêu', 'Phường Quang Trung', 'Phường La Khê', 'Phường Phú La', 'Phường Phú Lãm', 'Phường Phú Lương', 'Phường Hà Cầu', 'Phường Yên Nghĩa', 'Phường Kiến Hưng', 'Phường Phúc La', 'Phường Dương Nội', 'Phường Đồng Mai', 'Phường Biên Giang'],
                'Quận Nam Từ Liêm': ['Phường Cầu Diễn', 'Phường Xuân Phương', 'Phường Phương Canh', 'Phường Mỹ Đình 1', 'Phường Mỹ Đình 2', 'Phường Tây Mỗ', 'Phường Mễ Trì', 'Phường Phú Đô', 'Phường Đại Mỗ', 'Phường Trung Văn'],
                'Quận Bắc Từ Liêm': ['Phường Thượng Cát', 'Phường Liên Mạc', 'Phường Đông Ngạc', 'Phường Đức Thắng', 'Phường Thụy Phương', 'Phường Tây Tùng', 'Phường Xuân Đỉnh', 'Phường Xuân Tảo', 'Phường Minh Khai', 'Phường Cổ Nhuế 1', 'Phường Cổ Nhuế 2', 'Phường Phú Diễn', 'Phường Phúc Diễn']
            },
            'Đà Nẵng': {
                'Quận Hải Châu': ['Phường Thanh Bình', 'Phường Thuận Phước', 'Phường Thạch Thang', 'Phường Hải Châu 1', 'Phường Hải Châu 2', 'Phường Phước Ninh', 'Phường Hòa Thuận Tây', 'Phường Hòa Thuận Đông', 'Phường Nam Dương', 'Phường Bình Hiên', 'Phường Bình Thuận', 'Phường Hòa Cường Bắc', 'Phường Hòa Cường Nam'],
                'Quận Thanh Khê': ['Phường Tam Thuận', 'Phường Thanh Khê Tây', 'Phường Thanh Khê Đông', 'Phường Xuân Hà', 'Phường Tân Chính', 'Phường Chính Gián', 'Phường Vĩnh Trung', 'Phường Thạc Gián', 'Phường An Khê', 'Phường Hòa Khê'],
                'Quận Sơn Trà': ['Phường Thọ Quang', 'Phường Nại Hiên Đông', 'Phường Mân Thái', 'Phường An Hải Bắc', 'Phường Phước Mỹ', 'Phường An Hải Tây', 'Phường An Hải Đông'],
                'Quận Ngũ Hành Sơn': ['Phường Mỹ An', 'Phường Khuê Mỹ', 'Phường Hòa Quý', 'Phường Hòa Hải'],
                'Quận Liên Chiểu': ['Phường Hòa Hiệp Bắc', 'Phường Hòa Hiệp Nam', 'Phường Hòa Khánh Bắc', 'Phường Hòa Khánh Nam', 'Phường Hòa Minh'],
                'Quận Cẩm Lệ': ['Phường Khuê Trung', 'Phường Hòa Phát', 'Phường Hòa An', 'Phường Hòa Thọ Tây', 'Phường Hòa Thọ Đông', 'Phường Hòa Xuân'],
                'Huyện Hòa Vang': ['Xã Hòa Bắc', 'Xã Hòa Liên', 'Xã Hòa Ninh', 'Xã Hòa Sơn', 'Xã Hòa Nhơn', 'Xã Hòa Phú', 'Xã Hòa Phong', 'Xã Hòa Châu', 'Xã Hòa Tiến', 'Xã Hòa Phước', 'Xã Hòa Khương']
            }
        };
        
        const provinceSelect = document.getElementById('provinceSelect');
        const districtSelect = document.getElementById('districtSelect');
        const wardSelect = document.getElementById('wardSelect');
        
        // Update districts when province changes
        provinceSelect.addEventListener('change', function() {
            const province = this.value;
            
            // Reset district and ward
            districtSelect.innerHTML = '<option value="">Chọn quận/ huyện</option>';
            wardSelect.innerHTML = '<option value="">Chọn phường/ xã</option>';
            districtSelect.disabled = true;
            wardSelect.disabled = true;
            
            if (province && vietnamAddress[province]) {
                // Populate districts for selected province
                const districts = Object.keys(vietnamAddress[province]);
                districts.forEach(district => {
                    const option = document.createElement('option');
                    option.value = district;
                    option.textContent = district;
                    districtSelect.appendChild(option);
                });
                districtSelect.disabled = false;
            }
            
            // Update shipping method display
            updateShippingMethod();
        });
        
        // Update wards when district changes
        districtSelect.addEventListener('change', function() {
            const province = provinceSelect.value;
            const district = this.value;
            
            // Reset ward
            wardSelect.innerHTML = '<option value="">Chọn phường/ xã</option>';
            wardSelect.disabled = true;
            
            if (province && district && vietnamAddress[province] && vietnamAddress[province][district]) {
                // Populate wards for selected district
                const wards = vietnamAddress[province][district];
                wards.forEach(ward => {
                    const option = document.createElement('option');
                    option.value = ward;
                    option.textContent = ward;
                    wardSelect.appendChild(option);
                });
                wardSelect.disabled = false;
            }
        });
        
        // Update shipping method based on province
        function updateShippingMethod() {
            const province = provinceSelect.value;
            const freeShippingOption = document.getElementById('freeShippingOption');
            const contactShippingOption = document.getElementById('contactShippingOption');
            const pickupShippingOption = document.getElementById('pickupShippingOption');
            const contactShippingNote = document.getElementById('contactShippingNote');
            const pickupNote = document.getElementById('pickupNote');
            
            const freeShippingRadio = document.getElementById('freeShippingRadio');
            const contactShippingRadio = document.getElementById('contactShippingRadio');
            const pickupShippingRadio = document.getElementById('pickupShippingRadio');
            
            if (province === 'Hồ Chí Minh') {
                // Show free shipping and pickup for TP.HCM
                freeShippingOption.style.display = 'flex';
                pickupShippingOption.style.display = 'flex';
                contactShippingOption.style.display = 'none';
                contactShippingNote.style.display = 'none';
                
                freeShippingRadio.checked = true;
                freeShippingRadio.required = true;
                contactShippingRadio.required = false;
                pickupShippingRadio.required = false;
                
                document.getElementById('shippingFeeDisplay').textContent = 'MIỄN PHÍ';
                document.getElementById('shippingFeeInput').value = '0';
            } else if (province) {
                // Show contact for quote and pickup for other provinces
                freeShippingOption.style.display = 'none';
                contactShippingOption.style.display = 'flex';
                pickupShippingOption.style.display = 'flex';
                contactShippingNote.style.display = 'block';
                pickupNote.style.display = 'none';
                
                freeShippingRadio.required = false;
                contactShippingRadio.required = true;
                pickupShippingRadio.required = false;
                
                // Check contact option by default
                if (!contactShippingRadio.checked && !pickupShippingRadio.checked) {
                    contactShippingRadio.checked = true;
                }
                
                document.getElementById('shippingFeeDisplay').textContent = 'Liên hệ báo giá';
                document.getElementById('shippingFeeInput').value = '0';
            } else {
                // No province selected - hide all
                freeShippingOption.style.display = 'none';
                contactShippingOption.style.display = 'none';
                pickupShippingOption.style.display = 'none';
                contactShippingNote.style.display = 'none';
                pickupNote.style.display = 'none';
                
                document.getElementById('shippingFeeDisplay').textContent = '—';
                document.getElementById('shippingFeeInput').value = '0';
            }
            
            updateTotalPrice();
        }
        
        // Initialize on page load (TP.HCM is selected by default)
        window.addEventListener('DOMContentLoaded', function() {
            // Trigger change event to populate districts for default province
            provinceSelect.dispatchEvent(new Event('change'));
        });
        
        // Hàm cập nhật tổng tiền
        function updateTotalPrice() {
            const shippingFeeInput = document.getElementById('shippingFeeInput');
            const shippingFee = parseInt(shippingFeeInput.value) || 0;
            const total = cartSubtotal + shippingFee;
            
            document.getElementById('finalTotal').textContent = 
                new Intl.NumberFormat('vi-VN').format(total) + '₫';
        }
        
        // Listen to shipping method changes
        document.querySelectorAll('input[name="shipping_method"]').forEach(radio => {
            radio.addEventListener('change', function() {
                const method = this.value;
                const pickupNote = document.getElementById('pickupNote');
                const contactShippingNote = document.getElementById('contactShippingNote');
                let fee = 0;
                let displayFee = '—';
                
                if (method === 'free') {
                    fee = 0;
                    displayFee = 'MIỄN PHÍ';
                    pickupNote.style.display = 'none';
                    if (contactShippingNote) contactShippingNote.style.display = 'none';
                } else if (method === 'contact') {
                    fee = 0; // Will be calculated later
                    displayFee = 'Liên hệ báo giá';
                    pickupNote.style.display = 'none';
                    if (contactShippingNote) contactShippingNote.style.display = 'block';
                } else if (method === 'pickup') {
                    fee = 0;
                    displayFee = 'MIỄN PHÍ';
                    pickupNote.style.display = 'block';
                    if (contactShippingNote) contactShippingNote.style.display = 'none';
                }
                
                document.getElementById('shippingFeeDisplay').textContent = displayFee;
                document.getElementById('shippingFeeInput').value = fee;
                updateTotalPrice();
            });
        });
        
        // Initial update
        updateTotalPrice();
        
        // Handle form submission with loading state
        document.getElementById('checkoutForm').addEventListener('submit', function(e) {
            const btn = document.getElementById('btnCheckout');
            const btnText = btn.querySelector('.btn-text');
            const btnLoading = btn.querySelector('.btn-loading');
            
            // Validate form first
            if (!validateForm()) {
                e.preventDefault();
                alert('Vui lòng kiểm tra lại thông tin!');
                return false;
            }
            
            // Show loading state
            btnText.style.display = 'none';
            btnLoading.style.display = 'flex';
            btn.disabled = true;
            
            // Prevent multiple submissions
            if (btn.dataset.submitting === 'true') {
                e.preventDefault();
                return false;
            }
            
            btn.dataset.submitting = 'true';
        });
        
        // Form validation
        function validateForm() {
            let isValid = true;
            
            // Validate fullname
            const fullname = document.getElementById('fullname');
            const fullnameError = document.getElementById('fullnameError');
            if (fullname.value.trim().length < 3) {
                fullnameError.textContent = 'Họ tên phải có ít nhất 3 ký tự';
                fullname.classList.add('error');
                fullname.classList.remove('success');
                isValid = false;
            } else {
                fullnameError.textContent = '';
                fullname.classList.remove('error');
                fullname.classList.add('success');
            }
            
            // Validate email
            const email = document.getElementById('email');
            const emailError = document.getElementById('emailError');
            const emailRegex = /^[a-z0-9._%-]+@[a-z0-9.-]+\.[a-z]{2,}$/i;
            if (!emailRegex.test(email.value)) {
                emailError.textContent = 'Email không hợp lệ';
                email.classList.add('error');
                email.classList.remove('success');
                isValid = false;
            } else {
                emailError.textContent = '';
                email.classList.remove('error');
                email.classList.add('success');
            }
            
            // Validate phone
            const phone = document.getElementById('phone');
            const phoneError = document.getElementById('phoneError');
            const phoneRegex = /^(84|0[3|5|7|8|9])([0-9]{8})$/;
            if (!phoneRegex.test(phone.value)) {
                phoneError.textContent = 'Số điện thoại không hợp lệ (VD: 0912345678)';
                phone.classList.add('error');
                phone.classList.remove('success');
                isValid = false;
            } else {
                phoneError.textContent = '';
                phone.classList.remove('error');
                phone.classList.add('success');
            }
            
            // Validate address
            const address = document.getElementById('address');
            const addressError = document.getElementById('addressError');
            if (address.value.trim().length < 10) {
                addressError.textContent = 'Địa chỉ phải có ít nhất 10 ký tự';
                address.classList.add('error');
                address.classList.remove('success');
                isValid = false;
            } else {
                addressError.textContent = '';
                address.classList.remove('error');
                address.classList.add('success');
            }
            
            return isValid;
        }
        
        // Real-time validation
        ['fullname', 'email', 'phone', 'address'].forEach(fieldId => {
            const field = document.getElementById(fieldId);
            field.addEventListener('blur', validateForm);
            field.addEventListener('input', function() {
                // Clear error on input
                const errorSpan = document.getElementById(fieldId + 'Error');
                if (errorSpan && this.value.length > 0) {
                    errorSpan.textContent = '';
                    this.classList.remove('error');
                }
            });
        });
    </script>
</body>
</html>
