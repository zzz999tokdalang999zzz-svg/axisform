<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Thanh toán - Nội Thất Axis & Form</title>
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/cart.css') }}">
    <style>
        .checkout-page {
            background: #f8f9fa;
            min-height: 100vh;
            padding: 30px 0;
        }

        .checkout-wrapper {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 15px;
            display: grid;
            grid-template-columns: 1fr 320px;
            gap: 25px;
            align-items: flex-start;
        }

        /* LEFT COLUMN - FORM */
        .checkout-left {
            background: white;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .checkout-header {
            margin-bottom: 20px;
        }

        .checkout-header h2 {
            font-size: 20px;
            margin: 0 0 8px 0;
            color: #333;
            font-weight: 700;
        }

        .breadcrumb {
            font-size: 13px;
            color: #666;
        }

        .breadcrumb-link {
            color: #007bff;
            text-decoration: none;
        }

        .breadcrumb-link:hover {
            text-decoration: underline;
        }

        .breadcrumb-separator {
            color: #999;
            margin: 0 8px;
        }

        .breadcrumb-current {
            color: #333;
            font-weight: 600;
        }

        /* SECTION TITLE */
        .section-title {
            font-size: 15px;
            font-weight: 700;
            color: #333;
            margin: 25px 0 15px 0;
            padding-bottom: 10px;
            border-bottom: 2px solid #007bff;
        }

        .section-title:first-of-type {
            margin-top: 0;
        }

        /* FORM STYLES */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group-half {
            flex: 1;
        }

        .form-group-third {
            flex: 1;
        }

        .form-row {
            display: grid;
            gap: 15px;
        }

        .form-row.cols-2 {
            grid-template-columns: 1fr 1fr;
        }

        .form-row.cols-3 {
            grid-template-columns: 1fr 1fr 1fr;
        }

        .form-label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }

        .form-input, .form-select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            font-family: inherit;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        .form-input:focus, .form-select:focus {
            outline: none;
            border-color: #007bff;
            box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
        }

        .form-input.error, .form-select.error {
            border-color: #dc3545 !important;
        }

        .form-input.success, .form-select.success {
            border-color: #28a745 !important;
        }

        .error-message {
            display: block;
            color: #dc3545;
            font-size: 12px;
            margin-top: 5px;
            min-height: 18px;
        }

        textarea.form-input {
            resize: vertical;
            font-family: inherit;
        }

        .hint-text {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
            display: block;
        }

        /* SHIPPING OPTIONS */
        .shipping-methods {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-bottom: 20px;
        }

        .shipping-option {
            display: grid;
            grid-template-columns: 20px 1fr auto;
            gap: 15px;
            padding: 16px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
            align-items: flex-start;
        }

        .shipping-option:hover {
            border-color: #007bff;
            background: #f0f7ff;
        }

        .shipping-option input[type="radio"] {
            margin-top: 4px;
            cursor: pointer;
            width: 20px;
            height: 20px;
        }

        .shipping-option input[type="radio"]:checked {
            accent-color: #007bff;
        }

        .shipping-option input[type="radio"]:checked + .shipping-icon + .shipping-details ~ .shipping-price {
            color: #007bff;
        }

        .shipping-option.shipping-free input[type="radio"]:checked + .shipping-icon + .shipping-details ~ .shipping-price {
            color: #28a745;
        }

        .shipping-option:has(input[type="radio"]:checked) {
            border-color: #007bff;
            background: #f0f7ff;
        }

        .shipping-icon {
            font-size: 24px;
            line-height: 1;
        }

        .shipping-details {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .shipping-name {
            font-weight: 600;
            color: #333;
            font-size: 14px;
        }

        .shipping-desc {
            font-size: 12px;
            color: #666;
            line-height: 1.5;
        }

        .shipping-price {
            font-weight: 700;
            font-size: 14px;
            color: #999;
        }

        /* PAYMENT OPTIONS */
        .payment-methods {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-bottom: 20px;
        }

        .payment-option {
            display: grid;
            grid-template-columns: 20px 1fr;
            gap: 15px;
            padding: 14px 16px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
            align-items: center;
        }

        .payment-option:hover {
            border-color: #007bff;
            background: #f0f7ff;
        }

        .payment-option input[type="radio"] {
            cursor: pointer;
            width: 20px;
            height: 20px;
        }

        .payment-option input[type="radio"]:checked {
            accent-color: #007bff;
        }

        .payment-option:has(input[type="radio"]:checked) {
            border-color: #007bff;
            background: #f0f7ff;
        }

        .payment-icon {
            font-size: 20px;
            display: flex;
            align-items: center;
        }

        .payment-label {
            font-weight: 600;
            color: #333;
            font-size: 14px;
        }

        .payment-desc {
            font-size: 12px;
            color: #666;
            grid-column: 2;
            margin-top: -5px;
        }

        .bank-info {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 6px;
            border-left: 4px solid #007bff;
            margin-top: 15px;
            font-size: 13px;
        }

        .bank-info p {
            margin: 5px 0;
        }

        .bank-info strong {
            color: #333;
        }

        /* NOTES */
        .shipping-note {
            background: #e7f3ff;
            padding: 15px;
            border-radius: 6px;
            border-left: 4px solid #007bff;
            margin-top: 15px;
            font-size: 13px;
            color: #004085;
        }

        .shipping-note h4 {
            margin: 0 0 10px 0;
            font-size: 14px;
        }

        .shipping-note ul {
            margin: 0;
            padding-left: 20px;
            line-height: 1.8;
        }

        .pickup-note {
            background: #d4edda;
            padding: 15px;
            border-radius: 6px;
            border-left: 4px solid #28a745;
            margin-top: 15px;
            font-size: 13px;
            color: #155724;
        }

        /* FORM FOOTER */
        .form-footer {
            display: flex;
            gap: 12px;
            margin-top: 40px;
            padding-top: 30px;
            border-top: 1px solid #e9ecef;
        }

        .btn-back {
            padding: 12px 24px;
            border: 2px solid #ddd;
            background: white;
            color: #333;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-back:hover {
            border-color: #999;
            color: #000;
        }

        .btn-complete {
            flex: 1;
            padding: 12px 24px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-complete:hover:not(:disabled) {
            background: #0056b3;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 123, 255, 0.3);
        }

        .btn-complete:disabled {
            background: #6c757d;
            cursor: not-allowed;
        }

        .btn-text, .btn-loading {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        /* RIGHT SIDEBAR */
        .checkout-sidebar {
            position: sticky;
            top: 20px;
            height: fit-content;
        }

        .order-summary {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            border: 1px solid #e9ecef;
        }

        .order-summary-title {
            font-size: 16px;
            font-weight: 700;
            color: #333;
            margin: 0 0 20px 0;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }

        .cart-items-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-bottom: 15px;
            max-height: 300px;
            overflow-y: auto;
            padding-right: 5px;
        }

        .cart-items-list::-webkit-scrollbar {
            width: 6px;
        }

        .cart-items-list::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }

        .cart-items-list::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 3px;
        }

        .cart-items-list::-webkit-scrollbar-thumb:hover {
            background: #555;
        }

        .cart-item {
            display: grid;
            grid-template-columns: 70px 1fr;
            gap: 12px;
            padding: 12px;
            background: #f8f9fa;
            border-radius: 6px;
        }

        .cart-item-image {
            width: 70px;
            height: 70px;
            background: #e9ecef;
            border-radius: 4px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .cart-item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .cart-item-details {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .cart-item-name {
            font-size: 13px;
            font-weight: 600;
            color: #333;
            line-height: 1.3;
            overflow: hidden;
            text-overflow: ellipsis;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
        }

        .cart-item-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 8px;
        }

        .cart-item-qty {
            font-size: 12px;
            color: #666;
        }

        .cart-item-price {
            font-size: 13px;
            font-weight: 700;
            color: #007bff;
        }

        /* SUMMARY */
        .summary-rows {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            color: #666;
        }

        .summary-row strong {
            color: #333;
        }

        .summary-row.subtotal-row {
            font-weight: 600;
        }

        .summary-row.shipping-row {
            color: #666;
        }

        .summary-row.total-row {
            font-size: 16px;
            font-weight: 700;
            color: #333;
            padding: 12px 0;
        }

        .summary-row.total-row .amount {
            color: #dc3545;
            font-size: 18px;
        }

        .empty-cart-message {
            text-align: center;
            padding: 40px 20px;
            background: #f8f9fa;
            border-radius: 8px;
            color: #666;
        }

        .empty-cart-message p {
            margin: 0;
            font-size: 14px;
        }

        /* RESPONSIVE */
        @media (max-width: 1024px) {
            .checkout-wrapper {
                grid-template-columns: 1fr;
            }

            .checkout-sidebar {
                position: relative;
                top: 0;
            }
        }

        @media (max-width: 768px) {
            .checkout-left {
                padding: 24px;
            }

            .form-row.cols-2, .form-row.cols-3 {
                grid-template-columns: 1fr;
            }

            .checkout-wrapper {
                gap: 20px;
            }
        }
    </style>
</head>
<body>
    @include('header')
    
    <div class="checkout-page">
        @if(empty($cart))
            <div class="checkout-wrapper">
                <div class="checkout-left">
                    <div class="empty-cart-message">
                        <p style="font-size: 16px; margin-bottom: 15px;">Giỏ hàng của bạn đang trống</p>
                        <a href="{{ url('/') }}" style="color: #007bff; text-decoration: none; font-weight: 600;">← Tiếp tục mua sắm</a>
                    </div>
                </div>
            </div>
        @else
            <div class="checkout-wrapper">
                <!-- MIDDLE COLUMN - FORM -->
                <div class="checkout-left">
                    <div class="checkout-header">
                        <h2>Thanh toán</h2>
                        <div class="breadcrumb">
                            <a href="{{ url('/') }}" class="breadcrumb-link">Trang chủ</a>
                            <span class="breadcrumb-separator">›</span>
                            <a href="{{ url('/cart') }}" class="breadcrumb-link">Giỏ hàng</a>
                            <span class="breadcrumb-separator">›</span>
                            <span class="breadcrumb-current">Thanh toán</span>
                        </div>
                    </div>

                    <form class="checkout-form" action="{{ url('/checkout/process') }}" method="POST" id="checkoutForm">
                        @csrf

                        <!-- CUSTOMER INFORMATION -->
                        <h3 class="section-title">Thông tin cá nhân</h3>

                        <div class="form-group">
                            <label class="form-label">Họ và tên</label>
                            <input type="text" name="fullname" id="fullname" class="form-input" placeholder="Nhập họ và tên" required minlength="3" maxlength="100">
                            <span class="error-message" id="fullnameError"></span>
                        </div>

                        <div class="form-row cols-2">
                            <div class="form-group">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" id="email" class="form-input" placeholder="Nhập email" required pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$">
                                <span class="error-message" id="emailError"></span>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Số điện thoại</label>
                                <input type="tel" name="phone" id="phone" class="form-input" placeholder="0912345678" required pattern="(84|0[3|5|7|8|9])+([0-9]{8})\b" maxlength="11">
                                <span class="error-message" id="phoneError"></span>
                            </div>
                        </div>

                        <!-- SHIPPING INFORMATION -->
                        <h3 class="section-title">Địa chỉ giao hàng</h3>

                        <div class="form-group">
                            <label class="form-label">Địa chỉ chi tiết</label>
                            <input type="text" name="address" id="address" class="form-input" placeholder="Số nhà, tên đường, tòa nhà..." required minlength="10">
                            <span class="hint-text">💡 Vd: 123 Nguyễn Văn Linh, Quận 7</span>
                            <span class="error-message" id="addressError"></span>
                        </div>

                        <div class="form-row cols-3">
                            <div class="form-group">
                                <label class="form-label">Tỉnh / Thành phố</label>
                                <select name="province" id="provinceSelect" class="form-select" required>
                                    <option value="">-- Chọn tỉnh/thành --</option>
                                    <option value="Hồ Chí Minh" selected>TP. Hồ Chí Minh</option>
                                    <option value="Hà Nội">Hà Nội</option>
                                    <option value="Đà Nẵng">Đà Nẵng</option>
                                    <option value="Cần Thơ">Cần Thơ</option>
                                    <option value="Hải Phòng">Hải Phòng</option>
                                    <option value="Bà Rịa - Vũng Tàu">Bà Rịa - Vũng Tàu</option>
                                    <option value="Bình Dương">Bình Dương</option>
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
                                    <option value="Hòa Bình">Hòa Bình</option>
                                    <option value="Hưng Yên">Hưng Yên</option>
                                    <option value="Khánh Hòa">Khánh Hòa</option>
                                    <option value="Kiên Giang">Kiên Giang</option>
                                    <option value="Kon Tum">Kon Tum</option>
                                    <option value="Lai Châu">Lai Châu</option>
                                    <option value="Lâm Đồng">Lâm Đồng</option>
                                    <option value="Long An">Long An</option>
                                    <option value="Nam Định">Nam Định</option>
                                    <option value="Nghệ An">Nghệ An</option>
                                    <option value="Ninh Bình">Ninh Bình</option>
                                    <option value="Phú Thọ">Phú Thọ</option>
                                    <option value="Quảng Bình">Quảng Bình</option>
                                    <option value="Quảng Nam">Quảng Nam</option>
                                    <option value="Quảng Ngãi">Quảng Ngãi</option>
                                    <option value="Quảng Ninh">Quảng Ninh</option>
                                    <option value="Quảng Trị">Quảng Trị</option>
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
                                    <option value="Yên Bái">Yên Bái</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Quận / Huyện</label>
                                <select name="district" id="districtSelect" class="form-select" required disabled>
                                    <option value="">-- Chọn quận/huyện --</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Phường / Xã</label>
                                <select name="ward" id="wardSelect" class="form-select" disabled>
                                    <option value="">-- Chọn phường/xã --</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Ghi chú thêm (Không bắt buộc)</label>
                            <textarea name="notes" id="notes" class="form-input" rows="3" placeholder="VD: Nhà tầng 5 không có thang máy, cần giao buổi sáng..."></textarea>
                        </div>

                        <!-- SHIPPING METHOD -->
                        <h3 class="section-title">Phương thức vận chuyển</h3>

                        <div class="shipping-methods" id="shippingMethods">
                            <label class="shipping-option shipping-free" id="freeShippingOption" style="display: none;">
                                <input type="radio" name="shipping_method" value="free">
                                <span class="shipping-icon">🚚</span>
                                <div class="shipping-details">
                                    <span class="shipping-name">Miễn phí giao hàng & lắp đặt</span>
                                    <span class="shipping-desc">✅ Áp dụng tất cả quận/huyện TP.HCM<br>⏰ Giao trong 1-3 ngày làm việc</span>
                                </div>
                                <span class="shipping-price">MIỄN PHÍ</span>
                            </label>

                            <label class="shipping-option" id="contactShippingOption" style="display: none;">
                                <input type="radio" name="shipping_method" value="contact">
                                <span class="shipping-icon">📞</span>
                                <div class="shipping-details">
                                    <span class="shipping-name">Liên hệ báo giá vận chuyển</span>
                                    <span class="shipping-desc">📦 Xe tải chuyên dụng<br>📞 Báo giá trong vòng 2 giờ</span>
                                </div>
                                <span class="shipping-price">Báo giá</span>
                            </label>

                            <label class="shipping-option" id="pickupShippingOption" style="display: none;">
                                <input type="radio" name="shipping_method" value="pickup">
                                <span class="shipping-icon">🏪</span>
                                <div class="shipping-details">
                                    <span class="shipping-name">Nhận tại cửa hàng / Kho</span>
                                    <span class="shipping-desc">📍 123 Nguyễn Văn Linh, Q.7, TP.HCM<br>⏰ Thứ 2-7: 8:00-18:00 | CN: 9:00-17:00</span>
                                </div>
                                <span class="shipping-price">MIỄN PHÍ</span>
                            </label>
                        </div>

                        <input type="hidden" name="shipping_fee" id="shippingFeeInput" value="0">

                        <div id="contactShippingNote" class="shipping-note" style="display: none;">
                            <h4>📋 Thông tin vận chuyển</h4>
                            <ul>
                                <li>Các tỉnh lân cận: <strong>200.000₫ - 500.000₫</strong></li>
                                <li>Các tỉnh xa: <strong>500.000₫ - 2.000.000₫</strong></li>
                                <li>Chúng tôi sẽ <strong>liên hệ xác nhận</strong> phí chính xác trước khi giao</li>
                            </ul>
                        </div>

                        <div id="pickupNote" class="pickup-note" style="display: none;">
                            <strong>🎉 Tuyệt vời!</strong> Đơn hàng sẽ chuẩn bị trong 24 giờ. Vui lòng mang CMND/CCCD khi nhận.
                        </div>

                        <!-- PAYMENT METHOD -->
                        <h3 class="section-title">Phương thức thanh toán</h3>

                        <div class="payment-methods">
                            <label class="payment-option">
                                <input type="radio" name="payment_method" value="cod" checked>
                                <div>
                                    <span class="payment-label">💵 Thanh toán khi nhận hàng (COD)</span>
                                    <span class="payment-desc">Thanh toán bằng tiền mặt khi nhận hàng</span>
                                </div>
                            </label>

                            <label class="payment-option">
                                <input type="radio" name="payment_method" value="bank_transfer">
                                <div>
                                    <span class="payment-label">🏦 Chuyển khoản ngân hàng</span>
                                    <span class="payment-desc">Chuyển khoản trước - Giao hàng sau khi nhận thanh toán</span>
                                </div>
                            </label>

                            <div id="bankInfo" class="bank-info" style="display: none;">
                                <p><strong>Ngân hàng:</strong> Vietcombank - Chi nhánh TP.HCM</p>
                                <p><strong>Chủ tài khoản:</strong> INTERIOR SHOP</p>
                                <p><strong>Số tài khoản:</strong> <span style="color: #007bff; font-weight: bold;">0071001303667</span></p>
                                <p style="font-size: 12px; color: #666; margin-top: 10px;">💡 Nội dung chuyển: [Họ tên] - [Số điện thoại]</p>
                            </div>

                            <label class="payment-option">
                                <input type="radio" name="payment_method" value="pos">
                                <div>
                                    <span class="payment-label">💳 Quẹt thẻ khi nhận hàng (POS)</span>
                                    <span class="payment-desc">ATM/Visa/MasterCard khi nhận hàng</span>
                                </div>
                            </label>

                            <label class="payment-option">
                                <input type="radio" name="payment_method" value="vnpay">
                                <div>
                                    <span class="payment-label">💳 VNPay - Thanh toán online</span>
                                    <span class="payment-desc">ATM, Visa, MasterCard, QR Code</span>
                                </div>
                            </label>

                            <label class="payment-option">
                                <input type="radio" name="payment_method" value="momo">
                                <div>
                                    <span class="payment-label">📱 Ví điện tử MoMo</span>
                                    <span class="payment-desc">Thanh toán qua ứng dụng MoMo</span>
                                </div>
                            </label>

                            <label class="payment-option">
                                <input type="radio" name="payment_method" value="zalopay">
                                <div>
                                    <span class="payment-label">📱 Ví điện tử ZaloPay</span>
                                    <span class="payment-desc">Thanh toán qua ứng dụng ZaloPay</span>
                                </div>
                            </label>
                        </div>

                        <!-- BUTTONS -->
                        <div class="form-footer">
                            <a href="{{ url('/cart') }}" class="btn-back">← Quay lại giỏ hàng</a>
                            <button type="submit" class="btn-complete" id="btnCheckout">
                                <span class="btn-text">Hoàn tất đơn hàng</span>
                                <span class="btn-loading" style="display: none;">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" style="animation: spin 1s linear infinite;">
                                        <circle cx="12" cy="12" r="10" stroke-width="3" stroke-dasharray="31.4 31.4" stroke-linecap="round"/>
                                    </svg>
                                    Đang xử lý...
                                </span>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- RIGHT SIDEBAR - ORDER SUMMARY -->
                <aside class="checkout-sidebar">
                    <div class="order-summary">
                        <div class="order-summary-title">📦 Đơn hàng của bạn</div>

                        <div class="cart-items-list">
                            @foreach($cart as $productId => $item)
                                <div class="cart-item">
                                    <div class="cart-item-image">
                                        @if($item['anh_sanpham'])
                                            <img src="{{ asset('img/products/' . basename($item['anh_sanpham'])) }}" alt="{{ $item['ten_sanpham'] }}">
                                        @else
                                            📦
                                        @endif
                                    </div>
                                    <div class="cart-item-details">
                                        <div class="cart-item-name">{{ $item['ten_sanpham'] }}</div>
                                        <div class="cart-item-footer">
                                            <div class="cart-item-qty">SL: {{ $item['quantity'] }}</div>
                                            <div class="cart-item-price">{{ number_format($item['gia'] * $item['quantity'], 0, ',', '.') }} ₫</div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="summary-rows">
                            <div class="summary-row subtotal-row">
                                <span>Tạm tính:</span>
                                <strong id="subtotalDisplay">{{ number_format($total, 0, ',', '.') }} ₫</strong>
                            </div>
                            <div class="summary-row shipping-row">
                                <span>Vận chuyển:</span>
                                <strong id="shippingDisplay">0 ₫</strong>
                            </div>
                        </div>

                        <div class="summary-row total-row">
                            <span>Tổng cộng:</span>
                            <span class="amount" id="totalDisplay">{{ number_format($total, 0, ',', '.') }} ₫</span>
                        </div>
                    </div>
                </aside>
            </div>
        @endif
    </div>

    @include('footer')

    <style>
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
    </style>

    <script>
        // Vietnam address data (simplified for brevity - can be expanded)
        const vietnamAddress = {
            'Hồ Chí Minh': {
                'Quận 1': ['Phường Bến Nghé', 'Phường Bến Thành', 'Phường Cầu Kho', 'Phường Cầu Ông Lãnh', 'Phường Đa Kao', 'Phường Nguyễn Hữu Cảnh'],
                'Quận 2': ['Phường An Khánh', 'Phường An Lợi Đông', 'Phường Bình An', 'Phường Bình Khánh', 'Phường Bình Trưng Đông', 'Phường Bình Trưng Tây'],
                'Quận 3': ['Phường 01', 'Phường 02', 'Phường 03', 'Phường 04', 'Phường 05', 'Phường 06', 'Phường 07', 'Phường 08', 'Phường 09', 'Phường 10', 'Phường 11', 'Phường 12'],
                'Quận 4': ['Phường 01', 'Phường 02', 'Phường 03', 'Phường 04', 'Phường 05', 'Phường 06', 'Phường 07', 'Phường 08', 'Phường 09', 'Phường 10', 'Phường 11', 'Phường 12', 'Phường 13', 'Phường 14', 'Phường 15'],
                'Quận 5': ['Phường 01', 'Phường 02', 'Phường 03', 'Phường 04', 'Phường 05', 'Phường 06', 'Phường 07', 'Phường 08', 'Phường 09', 'Phường 10', 'Phường 11', 'Phường 12', 'Phường 13', 'Phường 14', 'Phường 15', 'Phường 16'],
                'Quận 6': ['Phường 01', 'Phường 02', 'Phường 03', 'Phường 04', 'Phường 05', 'Phường 06', 'Phường 07', 'Phường 08', 'Phường 09', 'Phường 10', 'Phường 11', 'Phường 12', 'Phường 13', 'Phường 14'],
                'Quận 7': ['Phường An Phú', 'Phường An Lạc', 'Phường Bình Thuận', 'Phường Phú Mỹ Hưng', 'Phường Tân Phong', 'Phường Tân Quy'],
                'Quận 8': ['Phường 01', 'Phường 02', 'Phường 03', 'Phường 04', 'Phường 05', 'Phường 06', 'Phường 07', 'Phường 08', 'Phường 09', 'Phường 10', 'Phường 11', 'Phường 12', 'Phường 13', 'Phường 14', 'Phường 15', 'Phường 16'],
                'Quận 9': ['Phường Long Thạnh Mỹ', 'Phường Long Phước', 'Phường Long Trường', 'Phường Phú Hữu', 'Phường Tăng Nhơn Phú A', 'Phường Tăng Nhơn Phú B'],
                'Quận 10': ['Phường 01', 'Phường 02', 'Phường 03', 'Phường 04', 'Phường 05', 'Phường 06', 'Phường 07', 'Phường 08', 'Phường 09', 'Phường 10', 'Phường 11', 'Phường 12', 'Phường 13', 'Phường 14', 'Phường 15', 'Phường 16'],
                'Quận 11': ['Phường 01', 'Phường 02', 'Phường 03', 'Phường 04', 'Phường 05', 'Phường 06', 'Phường 07', 'Phường 08', 'Phường 09', 'Phường 10', 'Phường 11', 'Phường 12', 'Phường 13', 'Phường 14', 'Phường 15', 'Phường 16'],
                'Quận 12': ['Phường Thạnh Xuân', 'Phường Thạnh Lộc', 'Phường Hiệp Thành', 'Phường Thới An', 'Phường Tân Chánh Hiệp', 'Phường An Phú Đông'],
                'Quận Bình Tân': ['Phường Bình Hưng Hòa', 'Phường Bình Hưng Hòa A', 'Phường Bình Hưng Hòa B', 'Phường Bình Trị Đông', 'Phường Tân Tạo'],
                'Quận Bình Thạnh': ['Phường 01', 'Phường 02', 'Phường 03', 'Phường 05', 'Phường 06', 'Phường 07', 'Phường 11', 'Phường 12', 'Phường 13', 'Phường 14'],
                'Quận Gò Vấp': ['Phường 01', 'Phường 03', 'Phường 04', 'Phường 05', 'Phường 06', 'Phường 07', 'Phường 08', 'Phường 09', 'Phường 10'],
                'Quận Phú Nhuận': ['Phường 01', 'Phường 02', 'Phường 03', 'Phường 04', 'Phường 05', 'Phường 07', 'Phường 08', 'Phường 09'],
                'Quận Tân Bình': ['Phường 01', 'Phường 02', 'Phường 03', 'Phường 04', 'Phường 05', 'Phường 06', 'Phường 07', 'Phường 08', 'Phường 09'],
                'Quận Tân Phú': ['Phường Tân Sơn Nhì', 'Phường Tây Thạnh', 'Phường Sơn Kỳ', 'Phường Tân Quý', 'Phường Tân Thành', 'Phường Phú Thọ Hòa'],
                'Thành phố Thủ Đức': ['Phường Linh Xuân', 'Phường Bình Chiểu', 'Phường Linh Trung', 'Phường Tam Bình', 'Phường Tam Phú', 'Phường Hiệp Bình Phước'],
                'Huyện Bình Chánh': ['Thị trấn Tân Túc', 'Xã Phạm Văn Hai', 'Xã Vĩnh Lộc A', 'Xã Vĩnh Lộc B'],
                'Huyện Cần Giờ': ['Thị trấn Cần Thạnh', 'Xã Bình Khánh', 'Xã Tam Thôn Hiệp'],
                'Huyện Củ Chi': ['Thị trấn Củ Chi', 'Xã Phú Mỹ Hưng', 'Xã An Phú', 'Xã Trung Lập Thượng'],
                'Huyện Hóc Môn': ['Thị trấn Hóc Môn', 'Xã Tân Hiệp', 'Xã Nhị Bình', 'Xã Đông Thạnh'],
                'Huyện Nhà Bè': ['Thị trấn Nhà Bè', 'Xã Phước Kiển', 'Xã Phước Lộc', 'Xã Nhơn Đức']
            },
            'Hà Nội': {
                'Quận Ba Đình': ['Phường Phúc Xá', 'Phường Trúc Bạch', 'Phường Vĩnh Phúc', 'Phường Cống Vị', 'Phường Liễu Giai', 'Phường Nguyễn Trung Trực'],
                'Quận Hoàn Kiếm': ['Phường Phúc Tân', 'Phường Đồng Xuân', 'Phường Hàng Mã', 'Phường Hàng Buồm', 'Phường Hàng Đào', 'Phường Hàng Bồ'],
                'Quận Tây Hồ': ['Phường Phú Thượng', 'Phường Nhật Tân', 'Phường Tứ Liên', 'Phường Quảng An', 'Phường Xuân La', 'Phường Yên Phụ'],
                'Quận Long Biên': ['Phường Thượng Thanh', 'Phường Ngọc Thụy', 'Phường Giang Biên', 'Phường Đức Giang', 'Phường Việt Hưng', 'Phường Gia Thụy'],
                'Quận Cầu Giấy': ['Phường Nghĩa Đô', 'Phường Nghĩa Tân', 'Phường Mai Dịch', 'Phường Dịch Vọng', 'Phường Quan Hoa', 'Phường Yên Hòa']
            },
            'Đà Nẵng': {
                'Quận Hải Châu': ['Phường Thanh Bình', 'Phường Thuận Phước', 'Phường Thạch Thang', 'Phường Hải Châu 1', 'Phường Hải Châu 2', 'Phường Phước Ninh'],
                'Quận Thanh Khê': ['Phường Tam Thuận', 'Phường Thanh Khê Tây', 'Phường Thanh Khê Đông', 'Phường Xuân Hà', 'Phường Tân Chính', 'Phường Chính Gián'],
                'Quận Sơn Trà': ['Phường Thọ Quang', 'Phường Nại Hiên Đông', 'Phường Mân Thái', 'Phường An Hải Bắc', 'Phường Phước Mỹ', 'Phường An Hải Tây']
            }
        };

        const provinceSelect = document.getElementById('provinceSelect');
        const districtSelect = document.getElementById('districtSelect');
        const wardSelect = document.getElementById('wardSelect');

        provinceSelect.addEventListener('change', function() {
            const province = this.value;
            districtSelect.innerHTML = '<option value="">-- Chọn quận/huyện --</option>';
            wardSelect.innerHTML = '<option value="">-- Chọn phường/xã --</option>';
            districtSelect.disabled = true;
            wardSelect.disabled = true;

            if (province && vietnamAddress[province]) {
                const districts = Object.keys(vietnamAddress[province]);
                districts.forEach(district => {
                    const option = document.createElement('option');
                    option.value = district;
                    option.textContent = district;
                    districtSelect.appendChild(option);
                });
                districtSelect.disabled = false;
            }

            updateShippingMethod();
        });

        districtSelect.addEventListener('change', function() {
            const province = provinceSelect.value;
            const district = this.value;
            wardSelect.innerHTML = '<option value="">-- Chọn phường/xã --</option>';
            wardSelect.disabled = true;

            if (province && district && vietnamAddress[province] && vietnamAddress[province][district]) {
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

        function updateShippingMethod() {
            const province = provinceSelect.value;
            const freeOption = document.getElementById('freeShippingOption');
            const contactOption = document.getElementById('contactShippingOption');
            const pickupOption = document.getElementById('pickupShippingOption');

            if (province === 'Hồ Chí Minh') {
                freeOption.style.display = '';
                contactOption.style.display = '';
                pickupOption.style.display = '';
            } else if (province) {
                freeOption.style.display = 'none';
                contactOption.style.display = '';
                pickupOption.style.display = 'none';
            }
        }

        // Payment method handler
        document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
            radio.addEventListener('change', function() {
                const bankInfo = document.getElementById('bankInfo');
                bankInfo.style.display = this.value === 'bank_transfer' ? 'block' : 'none';
            });
        });

        // Shipping fee calculation
        document.querySelectorAll('input[name="shipping_method"]').forEach(radio => {
            radio.addEventListener('change', updateTotalPrice);
        });

        function updateTotalPrice() {
            const subtotal = {{ $total }};
            let shippingFee = 0;
            const shippingMethod = document.querySelector('input[name="shipping_method"]:checked');

            if (shippingMethod && shippingMethod.value === 'contact') {
                shippingFee = 350000; // Sample shipping fee
            }

            document.getElementById('shippingFeeInput').value = shippingFee;
            document.getElementById('shippingDisplay').textContent = (shippingFee === 0 ? '0' : number_format(shippingFee)) + ' ₫';
            document.getElementById('totalDisplay').textContent = number_format(subtotal + shippingFee) + ' ₫';
        }

        function number_format(n) {
            return n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        // Form validation
        ['fullname', 'email', 'phone', 'address'].forEach(fieldId => {
            const field = document.getElementById(fieldId);
            field.addEventListener('blur', validateField);
            field.addEventListener('input', clearError);
        });

        function validateField(e) {
            const field = e.target;
            const errorEl = document.getElementById(field.id + 'Error');
            let isValid = true;
            let message = '';

            if (field.id === 'fullname') {
                if (field.value.trim().length < 3) {
                    message = 'Họ tên phải có ít nhất 3 ký tự';
                    isValid = false;
                }
            } else if (field.id === 'email') {
                if (!/^[a-z0-9._%-]+@[a-z0-9.-]+\.[a-z]{2,}$/i.test(field.value)) {
                    message = 'Email không hợp lệ';
                    isValid = false;
                }
            } else if (field.id === 'phone') {
                if (!/^(84|0[3|5|7|8|9])([0-9]{8})$/.test(field.value)) {
                    message = 'Số điện thoại không hợp lệ';
                    isValid = false;
                }
            } else if (field.id === 'address') {
                if (field.value.trim().length < 10) {
                    message = 'Địa chỉ phải có ít nhất 10 ký tự';
                    isValid = false;
                }
            }

            if (!isValid) {
                field.classList.add('error');
                field.classList.remove('success');
                errorEl.textContent = message;
            } else {
                field.classList.remove('error');
                field.classList.add('success');
                errorEl.textContent = '';
            }
        }

        function clearError(e) {
            const field = e.target;
            if (field.classList.contains('error')) {
                document.getElementById(field.id + 'Error').textContent = '';
                field.classList.remove('error');
            }
        }

        // Form submission
        document.getElementById('checkoutForm').addEventListener('submit', function(e) {
            const btn = document.getElementById('btnCheckout');
            const btnText = btn.querySelector('.btn-text');
            const btnLoading = btn.querySelector('.btn-loading');

            let isValid = true;
            ['fullname', 'email', 'phone', 'address'].forEach(fieldId => {
                const field = document.getElementById(fieldId);
                const errorEl = document.getElementById(fieldId + 'Error');
                let valid = true;
                let message = '';

                if (fieldId === 'fullname' && field.value.trim().length < 3) {
                    message = 'Họ tên phải có ít nhất 3 ký tự';
                    valid = false;
                } else if (fieldId === 'email' && !/^[a-z0-9._%-]+@[a-z0-9.-]+\.[a-z]{2,}$/i.test(field.value)) {
                    message = 'Email không hợp lệ';
                    valid = false;
                } else if (fieldId === 'phone' && !/^(84|0[3|5|7|8|9])([0-9]{8})$/.test(field.value)) {
                    message = 'Số điện thoại không hợp lệ';
                    valid = false;
                } else if (fieldId === 'address' && field.value.trim().length < 10) {
                    message = 'Địa chỉ phải có ít nhất 10 ký tự';
                    valid = false;
                }

                if (!valid) {
                    field.classList.add('error');
                    field.classList.remove('success');
                    errorEl.textContent = message;
                    isValid = false;
                }
            });

            if (!isValid) {
                e.preventDefault();
                return false;
            }

            btnText.style.display = 'none';
            btnLoading.style.display = 'flex';
            btn.disabled = true;
        });

        // Initialize
        updateShippingMethod();
    </script>
</body>
</html>
