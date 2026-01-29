<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi tiết đơn hàng #{{ $order->order_number }} - Nội Thất Đẹp</title>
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

        .order-detail-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 100px 200px 50px;
        }

        .order-header {
            background: white;
            border-radius: 12px;
            padding: 30px;
            margin-bottom: 20px;
        }

        .order-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .order-title h1 {
            font-size: 28px;
            color: #333;
        }

        .order-status {
            padding: 10px 20px;
            border-radius: 20px;
            font-size: 16px;
            font-weight: 500;
        }

        .status-pending {
            background: #fff3e0;
            color: #f57c00;
        }

        .status-confirmed {
            background: #e3f2fd;
            color: #1976d2;
        }

        .status-processing {
            background: #e8eaf6;
            color: #5e35b1;
        }

        .status-shipping {
            background: #e0f2f1;
            color: #00897b;
        }

        .status-delivered {
            background: #e8f5e9;
            color: #43a047;
        }

        .status-completed {
            background: #c8e6c9;
            color: #2e7d32;
        }

        .status-cancelled {
            background: #ffebee;
            color: #c62828;
        }

        .order-info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-top: 20px;
        }

        .info-card {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
        }

        .info-card h3 {
            font-size: 16px;
            color: #666;
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #e0e0e0;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            color: #666;
            font-size: 14px;
        }

        .info-value {
            color: #333;
            font-size: 14px;
            font-weight: 500;
        }

        .order-items-section {
            background: white;
            border-radius: 12px;
            padding: 30px;
            margin-bottom: 20px;
        }

        .section-title {
            font-size: 20px;
            color: #333;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #e0e0e0;
        }

        .order-item {
            display: flex;
            gap: 20px;
            padding: 20px 0;
            border-bottom: 1px solid #e0e0e0;
        }

        .order-item:last-child {
            border-bottom: none;
        }

        .item-image {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #e0e0e0;
        }

        .item-details {
            flex: 1;
        }

        .item-name {
            font-size: 18px;
            color: #333;
            margin-bottom: 8px;
            font-weight: 500;
        }

        .item-quantity {
            color: #666;
            font-size: 14px;
            margin-bottom: 5px;
        }

        .item-unit-price {
            color: #999;
            font-size: 14px;
        }

        .item-price {
            font-size: 20px;
            color: #d32f2f;
            font-weight: bold;
            text-align: right;
        }

        .order-summary {
            background: white;
            border-radius: 12px;
            padding: 30px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            font-size: 16px;
        }

        .summary-row.total {
            border-top: 2px solid #e0e0e0;
            margin-top: 10px;
            padding-top: 20px;
            font-size: 20px;
            font-weight: bold;
        }

        .summary-label {
            color: #666;
        }

        .summary-value {
            color: #333;
            font-weight: 500;
        }

        .summary-value.total {
            color: #d32f2f;
            font-size: 24px;
        }

        .order-actions {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
        }

        .btn-outline {
            background: white;
            border: 2px solid #d32f2f;
            color: #d32f2f;
        }

        .btn-outline:hover {
            background: #d32f2f;
            color: white;
        }

        .btn-secondary {
            background: #e0e0e0;
            color: #333;
        }

        .btn-secondary:hover {
            background: #bdbdbd;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .order-detail-container {
                padding: 100px 100px 50px;
            }
        }

        @media (max-width: 768px) {
            .order-detail-container {
                padding: 80px 50px 30px;
            }

            .order-info-grid {
                grid-template-columns: 1fr;
            }

            .order-title {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .order-item {
                flex-direction: column;
            }

            .item-price {
                text-align: left;
            }
        }

        @media (max-width: 480px) {
            .order-detail-container {
                padding: 70px 30px 20px;
            }

            .order-title h1 {
                font-size: 22px;
            }

            .item-image {
                width: 100%;
                height: 200px;
            }

            .order-actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    @include('header')

    <div class="order-detail-container">
        @if(session('success'))
            <script>
                window.addEventListener('load', function() {
                    if (typeof window.toast !== 'undefined') {
                        window.toast.success('{{ session('success') }}');
                    }
                });
            </script>
        @endif

        <div class="order-header">
            <div class="order-title">
                <h1>Đơn hàng #{{ $order->order_number }}</h1>
                <span class="order-status status-{{ $order->status }}">
                    {{ $order->status_label }}
                </span>
            </div>

            <div class="order-info-grid">
                <div class="info-card">
                    <h3>Thông tin đơn hàng</h3>
                    <div class="info-row">
                        <span class="info-label">Ngày đặt:</span>
                        <span class="info-value">{{ $order->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Phương thức thanh toán:</span>
                        <span class="info-value">{{ $order->payment_method_label }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Trạng thái thanh toán:</span>
                        <span class="info-value">{{ $order->payment_status_label }}</span>
                    </div>
                </div>

                <div class="info-card">
                    <h3>Thông tin khách hàng</h3>
                    <div class="info-row">
                        <span class="info-label">Họ tên:</span>
                        <span class="info-value">{{ $order->customer_name }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Email:</span>
                        <span class="info-value">{{ $order->customer_email }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Số điện thoại:</span>
                        <span class="info-value">{{ $order->customer_phone }}</span>
                    </div>
                </div>

                <div class="info-card">
                    <h3>Địa chỉ giao hàng</h3>
                    <div class="info-row">
                        <span class="info-value">{{ $order->shipping_address }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-value">{{ $order->shipping_ward }}, {{ $order->shipping_district }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-value">{{ $order->shipping_province }}</span>
                    </div>
                </div>

                @if($order->customer_note)
                <div class="info-card">
                    <h3>Ghi chú của khách hàng</h3>
                    <div class="info-row">
                        <span class="info-value">{{ $order->customer_note }}</span>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <div class="order-items-section">
            <h2 class="section-title">Sản phẩm đã đặt</h2>
            @foreach($order->items as $item)
                <div class="order-item">
                    @if($item->product_image)
                        <img src="{{ asset('img/products/' . $item->product_image) }}" alt="{{ $item->product_name }}" class="item-image">
                    @else
                        <img src="{{ asset('img/default-product.jpg') }}" alt="{{ $item->product_name }}" class="item-image">
                    @endif
                    <div class="item-details">
                        <div class="item-name">{{ $item->product_name }}</div>
                        <div class="item-quantity">Số lượng: {{ $item->quantity }}</div>
                        <div class="item-unit-price">Đơn giá: {{ number_format($item->unit_price, 0, ',', '.') }}đ</div>
                        
                        @if(in_array($order->status, ['delivered', 'completed']))
                            @php
                                $hasReview = App\Models\Review::where([
                                    'user_id' => auth()->id(),
                                    'product_id' => $item->product_id,
                                    'order_id' => $order->id
                                ])->exists();
                            @endphp
                            
                            @if($hasReview)
                                <div style="margin-top: 10px; color: #43a047; font-size: 14px;">
                                    ✓ Đã đánh giá
                                </div>
                            @else
                                <a href="{{ route('reviews.create', ['orderId' => $order->id, 'productId' => $item->product_id]) }}" 
                                   style="display: inline-block; margin-top: 10px; padding: 8px 16px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; text-decoration: none; border-radius: 6px; font-size: 14px;">
                                    ⭐ Đánh giá sản phẩm
                                </a>
                            @endif
                        @endif
                    </div>
                    <div class="item-price">
                        {{ number_format($item->subtotal, 0, ',', '.') }}đ
                    </div>
                </div>
            @endforeach
        </div>

        <div class="order-summary">
            <h2 class="section-title">Tổng đơn hàng</h2>
            <div class="summary-row">
                <span class="summary-label">Tạm tính:</span>
                <span class="summary-value">{{ number_format($order->subtotal, 0, ',', '.') }}đ</span>
            </div>
            <div class="summary-row">
                <span class="summary-label">Phí vận chuyển:</span>
                <span class="summary-value">{{ number_format($order->shipping_fee, 0, ',', '.') }}đ</span>
            </div>
            @if($order->discount > 0)
            <div class="summary-row">
                <span class="summary-label">Giảm giá:</span>
                <span class="summary-value">-{{ number_format($order->discount, 0, ',', '.') }}đ</span>
            </div>
            @endif
            <div class="summary-row total">
                <span class="summary-label">Tổng cộng:</span>
                <span class="summary-value total">{{ number_format($order->total, 0, ',', '.') }}đ</span>
            </div>

            <div class="order-actions">
                {{-- Kiểm tra xem có phải từ admin panel không --}}
                @php
                    $isFromAdmin = request()->has('from_admin') || str_contains(url()->previous(), '/admin');
                @endphp
                
                @if($isFromAdmin)
                    {{-- Admin đang xem đơn của khách --}}
                    <a href="{{ route('admin.orders') }}" class="btn btn-secondary">← Quay về trang quản lý</a>
                    <span style="color: #666; font-size: 14px; margin-left: 10px;">
                     Đang xem với quyền Admin
                    </span>
                @else
                    {{-- Khách hàng xem đơn của mình --}}
                    <a href="{{ route('orders.index') }}" class="btn btn-secondary">← Quay lại đơn hàng</a>
                    @if($order->status === 'pending')
                        <form id="cancelForm" data-order-id="{{ $order->id }}" action="{{ route('orders.cancel', $order->id) }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="button" class="btn btn-outline" onclick="showCancelConfirm()">Hủy đơn hàng</button>
                        </form>
                    @endif
                    <a href="/" class="btn btn-primary">Tiếp tục mua sắm</a>
                @endif
            </div>
        </div>
    </div>

    <!-- Custom Confirm Dialog -->
    <div id="confirmDialog" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 10000; align-items: center; justify-content: center;">
        <div style="
            background: white;
            width: 250px;
            height: 180px;
            border-radius: 12px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 20px;
            padding: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
        ">
            <div style="font-size: 16px; color: #333; text-align: center; font-weight: 500;">
                Bạn có chắc muốn hủy đơn hàng này?
            </div>
            <div style="display: flex; gap: 10px;">
                <button onclick="cancelOrder()" style="
                    background: #2c3e50;
                    color: white;
                    border: none;
                    padding: 10px 20px;
                    border-radius: 6px;
                    cursor: pointer;
                    font-size: 14px;
                    font-weight: 500;
                    transition: all 0.3s;
                ">Xác nhận</button>
                <button onclick="hideConfirm()" style="
                    background: #e0e0e0;
                    color: #333;
                    border: none;
                    padding: 10px 20px;
                    border-radius: 6px;
                    cursor: pointer;
                    font-size: 14px;
                    font-weight: 500;
                    transition: all 0.3s;
                ">Hủy bỏ</button>
            </div>
        </div>
    </div>

    <script>
        function showCancelConfirm() {
            document.getElementById('confirmDialog').style.display = 'flex';
        }

        function hideConfirm() {
            document.getElementById('confirmDialog').style.display = 'none';
        }

        function cancelOrder() {
            const form = document.getElementById('cancelForm');
            if (!form) {
                window.toast.error('Không tìm thấy form');
                return;
            }
            
            const orderId = form.dataset.orderId;
            const token = form.querySelector('input[name="_token"]').value;
            
            const formData = new FormData();
            formData.append('_token', token);

            fetch('/orders/' + orderId + '/cancel', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    // Reload trang để cập nhật trạng thái
                    window.location.reload();
                } else {
                    hideConfirm();
                    window.toast.error(data.message || 'Có lỗi xảy ra');
                }
            })
            .catch(error => {
                hideConfirm();
                window.toast.error('Có lỗi xảy ra khi hủy đơn hàng');
                console.error('Error:', error);
            });
        }

        // Click outside to close
        document.getElementById('confirmDialog').addEventListener('click', function(e) {
            if (e.target === this) {
                hideConfirm();
            }
        });
    </script>

    @include('footer')
</body>
</html>
