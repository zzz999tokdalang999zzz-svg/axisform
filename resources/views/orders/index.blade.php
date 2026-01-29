<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đơn hàng của tôi - Nội Thất Đẹp</title>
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

        .orders-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 100px 200px 50px;
        }

        .orders-header {
            margin-bottom: 30px;
        }

        .orders-header h1 {
            font-size: 32px;
            color: #333;
            margin-bottom: 10px;
        }

        .orders-header p {
            color: #666;
            font-size: 16px;
        }

        .order-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 20px;
            border: 1px solid #e0e0e0;
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 15px;
            border-bottom: 1px solid #e0e0e0;
            margin-bottom: 15px;
        }

        .order-number {
            font-size: 18px;
            font-weight: bold;
            color: #333;
        }

        .order-date {
            color: #666;
            font-size: 14px;
            margin-top: 5px;
        }

        .order-status {
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 14px;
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

        .order-items {
            margin: 15px 0;
        }

        .order-item {
            display: flex;
            gap: 15px;
            padding: 10px 0;
        }

        .item-image {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #e0e0e0;
        }

        .item-details {
            flex: 1;
        }

        .item-name {
            font-size: 16px;
            color: #333;
            margin-bottom: 5px;
        }

        .item-quantity {
            color: #666;
            font-size: 14px;
        }

        .item-price {
            font-size: 16px;
            color: #d32f2f;
            font-weight: bold;
            text-align: right;
        }

        .order-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 15px;
            border-top: 1px solid #e0e0e0;
        }

        .order-total {
            font-size: 18px;
            color: #333;
        }

        .order-total strong {
            color: #d32f2f;
            font-size: 20px;
        }

        .order-actions {
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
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
            border: 1px solid #d32f2f;
            color: #d32f2f;
        }

        .btn-outline:hover {
            background: #d32f2f;
            color: white;
        }

        .empty-orders {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 12px;
        }

        .empty-orders h2 {
            color: #666;
            font-size: 24px;
            margin-bottom: 15px;
        }

        .empty-orders p {
            color: #999;
            margin-bottom: 30px;
        }

        .pagination {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 30px;
        }

        .pagination a,
        .pagination span {
            padding: 8px 12px;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            text-decoration: none;
            color: #333;
        }

        .pagination .active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-color: transparent;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .orders-container {
                padding: 100px 100px 50px;
            }
        }

        @media (max-width: 768px) {
            .orders-container {
                padding: 80px 50px 30px;
            }

            .order-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }

            .order-footer {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .item-image {
                width: 60px;
                height: 60px;
            }

            .item-name {
                font-size: 14px;
            }
        }

        @media (max-width: 480px) {
            .orders-container {
                padding: 70px 30px 20px;
            }

            .orders-header h1 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    @include('header')

    <div class="orders-container">
        <div class="orders-header">
            <h1>Đơn hàng của tôi</h1>
            <p>Quản lý đơn hàng và theo dõi tình trạng giao hàng</p>
        </div>

        @if(session('success'))
            <script>
                window.addEventListener('load', function() {
                    if (typeof window.toast !== 'undefined') {
                        window.toast.success('{{ session('success') }}');
                    }
                });
            </script>
        @endif

        @if($orders->count() > 0)
            @foreach($orders as $order)
                <div class="order-card" id="order-{{ $order->id }}">
                    <div class="order-header">
                        <div>
                            <div class="order-number">{{ $order->order_number }}</div>
                            <div class="order-date">Đặt ngày: {{ $order->created_at->format('d/m/Y H:i') }}</div>
                        </div>
                        <span class="order-status status-{{ $order->status }}">
                            {{ $order->status_label }}
                        </span>
                    </div>

                    <div class="order-items">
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
                                </div>
                                <div class="item-price">
                                    {{ number_format($item->subtotal, 0, ',', '.') }}đ
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="order-footer">
                        <div class="order-total">
                            Tổng cộng: <strong>{{ number_format($order->total, 0, ',', '.') }}đ</strong>
                        </div>
                        <div class="order-actions">
                            <a href="{{ route('orders.show', $order->id) }}" class="btn btn-primary">Xem chi tiết</a>
                            @if($order->status === 'pending')
                                <form id="cancelForm{{ $order->id }}" action="{{ route('orders.cancel', $order->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    <button type="button" class="btn btn-outline" onclick="showCancelConfirm({{ $order->id }})">Hủy đơn</button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach

            <div class="pagination">
                {{ $orders->links() }}
            </div>
        @else
            <div class="empty-orders">
                <h2>Bạn chưa có đơn hàng nào</h2>
                <p>Hãy bắt đầu mua sắm để tạo đơn hàng đầu tiên!</p>
                <a href="/" class="btn btn-primary">Mua sắm ngay</a>
            </div>
        @endif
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
        let currentOrderId = null;

        function showCancelConfirm(orderId) {
            currentOrderId = orderId;
            document.getElementById('confirmDialog').style.display = 'flex';
        }

        function hideConfirm() {
            document.getElementById('confirmDialog').style.display = 'none';
            currentOrderId = null;
        }

        function cancelOrder() {
            if (!currentOrderId) return;

            // Lấy CSRF token từ form
            const form = document.getElementById('cancelForm' + currentOrderId);
            if (!form) {
                alert('Không tìm thấy form');
                return;
            }
            
            const token = form.querySelector('input[name="_token"]').value;

            const formData = new FormData();
            formData.append('_token', token);

            fetch('/orders/' + currentOrderId + '/cancel', {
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
                    alert(data.message || 'Có lỗi xảy ra');
                }
            })
            .catch(error => {
                hideConfirm();
                alert('Có lỗi xảy ra khi hủy đơn hàng');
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
