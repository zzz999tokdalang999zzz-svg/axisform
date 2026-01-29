@extends('layouts.main')

@section('title', 'Thanh toán - Nội Thất Axis & Form')

@section('content')
<style>
    .checkout-page-content {
        background: #f8f9fa;
        padding: 30px 20px;
    }

    .checkout-wrapper {
        max-width: 1100px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 30px;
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
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 14px;
        font-family: inherit;
        transition: border-color 0.2s;
    }

    .form-input:focus, .form-select:focus {
        outline: none;
        border-color: #007bff;
        box-shadow: 0 0 0 3px rgba(0,123,255,0.1);
    }

    .form-input.error, .form-select.error {
        border-color: #dc3545;
    }

    .error-message {
        display: block;
        color: #dc3545;
        font-size: 12px;
        margin-top: 4px;
        min-height: 16px;
    }

    .hint-text {
        display: block;
        color: #666;
        font-size: 12px;
        margin-top: 4px;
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
    }

    .cart-item-info {
        font-size: 12px;
        color: #666;
        line-height: 1.4;
    }

    .cart-item-price {
        font-size: 13px;
        font-weight: 700;
        color: #007bff;
    }

    .summary-divider {
        height: 1px;
        background: #e9ecef;
        margin: 15px 0;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 14px;
        color: #666;
        margin-bottom: 12px;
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

    .btn-container {
        margin-top: 30px;
        display: flex;
        gap: 15px;
    }

    .btn-primary, .btn-secondary {
        padding: 14px 24px;
        border-radius: 6px;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        border: none;
        transition: all 0.3s;
        flex: 1;
    }

    .btn-primary {
        background: #007bff;
        color: white;
    }

    .btn-primary:hover:not(:disabled) {
        background: #0056b3;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,123,255,0.3);
    }

    .btn-primary:active:not(:disabled) {
        transform: translateY(0);
    }

    .btn-primary:disabled {
        background: #6c757d;
        cursor: not-allowed;
    }

    .btn-secondary {
        background: #f8f9fa;
        color: #333;
        border: 1px solid #ddd;
    }

    .btn-secondary:hover {
        background: #e9ecef;
        border-color: #adb5bd;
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

        .form-row.cols-3 {
            grid-template-columns: 1fr 1fr;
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

        .btn-container {
            flex-direction: column;
        }

        .btn-primary, .btn-secondary {
            flex: auto;
        }
    }
</style>

<div class="checkout-page-content">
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
            <!-- LEFT COLUMN - FORM -->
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
                            <input type="email" name="email" id="email" class="form-input" placeholder="Nhập email" required>
                            <span class="error-message" id="emailError"></span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Số điện thoại</label>
                            <input type="tel" name="phone" id="phone" class="form-input" placeholder="0912345678" required maxlength="11">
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
                                <option value="">Chọn tỉnh thành</option>
                            </select>
                            <span class="error-message" id="provinceError"></span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Quận / Huyện</label>
                            <select name="district" id="districtSelect" class="form-select" required>
                                <option value="">Chọn quận huyện</option>
                            </select>
                            <span class="error-message" id="districtError"></span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Phường / Xã</label>
                            <select name="ward" id="wardSelect" class="form-select" required>
                                <option value="">Chọn phường xã</option>
                            </select>
                            <span class="error-message" id="wardError"></span>
                        </div>
                    </div>

                    <!-- PAYMENT METHOD -->
                    <h3 class="section-title">Phương thức thanh toán</h3>

                    <div class="form-group">
                        <label class="form-label">
                            <input type="radio" name="payment_method" value="cod" checked> Thanh toán khi nhận hàng (COD)
                        </label>
                    </div>

                    <div class="btn-container">
                        <a href="{{ url('/cart') }}" class="btn-secondary">← Quay lại giỏ hàng</a>
                        <button type="submit" class="btn-primary" id="submitBtn">Xác nhận đơn hàng</button>
                    </div>
                </form>
            </div>

            <!-- RIGHT SIDEBAR - ORDER SUMMARY -->
            <div class="checkout-sidebar">
                <div class="order-summary">
                    <div class="order-summary-title">📦 Đơn hàng của bạn</div>
                    
                    <div class="cart-items-list">
                        @foreach($cart as $item)
                            <div class="cart-item">
                                <div class="cart-item-image">
                                    @if(!empty($item['anh_sanpham']))
                                        @if(strpos($item['anh_sanpham'], 'http') === 0)
                                            <img src="{{ $item['anh_sanpham'] }}" alt="{{ $item['ten_sanpham'] }}">
                                        @else
                                            <img src="{{ asset('img/products/' . $item['anh_sanpham']) }}" alt="{{ $item['ten_sanpham'] }}">
                                        @endif
                                    @else
                                        <span>📦</span>
                                    @endif
                                </div>
                                <div class="cart-item-details">
                                    <div class="cart-item-name">{{ $item['ten_sanpham'] }}</div>
                                    <div class="cart-item-info">
                                        SL: {{ $item['quantity'] }}
                                    </div>
                                    <div class="cart-item-price">{{ number_format($item['gia'] * $item['quantity'], 0, ',', '.') }} ₫</div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="summary-divider"></div>

                    <div class="summary-row">
                        <span>Tạm tính:</span>
                        <span class="amount">{{ number_format(array_sum(array_map(fn($item) => $item['gia'] * $item['quantity'], $cart)), 0, ',', '.') }} ₫</span>
                    </div>

                    <div class="summary-row shipping-row">
                        <span>Vận chuyển:</span>
                        <span class="amount">0 ₫</span>
                    </div>

                    <div class="summary-divider"></div>

                    <div class="summary-row total-row">
                        <span>Tổng cộng:</span>
                        <span class="amount">{{ number_format(array_sum(array_map(fn($item) => $item['gia'] * $item['quantity'], $cart)), 0, ',', '.') }} ₫</span>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<script>
    // Store provinces data globally
    let vietnamData = [];

    // Load provinces on page load
    document.addEventListener('DOMContentLoaded', function() {
        loadProvinces();
        setupEventListeners();
    });

    async function loadProvinces() {
        try {
            const response = await fetch('{{ asset("json/vietnam.json") }}');
            vietnamData = await response.json();
            
            const provinceSelect = document.getElementById('provinceSelect');
            vietnamData.forEach(province => {
                const option = document.createElement('option');
                option.value = province.name;
                option.dataset.id = province.id;
                option.textContent = province.name;
                provinceSelect.appendChild(option);
            });
        } catch (error) {
            console.error('Error loading provinces:', error);
        }
    }

    function setupEventListeners() {
        const provinceSelect = document.getElementById('provinceSelect');
        const districtSelect = document.getElementById('districtSelect');
        const wardSelect = document.getElementById('wardSelect');

        provinceSelect.addEventListener('change', function() {
            const selectedProvinceName = this.value;
            districtSelect.innerHTML = '<option value="">Chọn quận huyện</option>';
            wardSelect.innerHTML = '<option value="">Chọn phường xã</option>';

            if (selectedProvinceName) {
                const province = vietnamData.find(p => p.name === selectedProvinceName);
                if (province && province.districts) {
                    province.districts.forEach(district => {
                        const option = document.createElement('option');
                        option.value = district.name;
                        option.dataset.id = district.id;
                        option.textContent = district.name;
                        districtSelect.appendChild(option);
                    });
                }
            }
        });

        districtSelect.addEventListener('change', function() {
            const selectedProvinceName = provinceSelect.value;
            const selectedDistrictName = this.value;
            wardSelect.innerHTML = '<option value="">Chọn phường xã</option>';

            if (selectedProvinceName && selectedDistrictName) {
                const province = vietnamData.find(p => p.name === selectedProvinceName);
                if (province) {
                    const district = province.districts.find(d => d.name === selectedDistrictName);
                    if (district && district.wards) {
                        district.wards.forEach(ward => {
                            const option = document.createElement('option');
                            option.value = ward;
                            option.textContent = ward;
                            wardSelect.appendChild(option);
                        });
                    }
                }
            }
        });
    }

    // Basic form validation
    document.getElementById('checkoutForm')?.addEventListener('submit', function(e) {
        let isValid = true;
        const fullname = document.getElementById('fullname').value.trim();
        const email = document.getElementById('email').value.trim();
        const phone = document.getElementById('phone').value.trim();
        const address = document.getElementById('address').value.trim();
        const province = document.getElementById('provinceSelect').value;
        const district = document.getElementById('districtSelect').value;
        const ward = document.getElementById('wardSelect').value;
        
        // Clear previous errors
        document.querySelectorAll('.error-message').forEach(el => el.textContent = '');
        
        if (!fullname || fullname.length < 3) {
            document.getElementById('fullnameError').textContent = 'Vui lòng nhập họ và tên (tối thiểu 3 ký tự)';
            isValid = false;
        }
        
        if (!email || !email.includes('@')) {
            document.getElementById('emailError').textContent = 'Vui lòng nhập email hợp lệ';
            isValid = false;
        }
        
        if (!phone || phone.length < 10) {
            document.getElementById('phoneError').textContent = 'Vui lòng nhập số điện thoại hợp lệ';
            isValid = false;
        }
        
        if (!address || address.length < 10) {
            document.getElementById('addressError').textContent = 'Vui lòng nhập địa chỉ chi tiết';
            isValid = false;
        }

        if (!province) {
            document.getElementById('provinceError').textContent = 'Vui lòng chọn tỉnh thành';
            isValid = false;
        }

        if (!district) {
            document.getElementById('districtError').textContent = 'Vui lòng chọn quận huyện';
            isValid = false;
        }

        if (!ward) {
            document.getElementById('wardError').textContent = 'Vui lòng chọn phường xã';
            isValid = false;
        }
        
        if (!isValid) {
            e.preventDefault();
        }
    });
</script>
@endsection
