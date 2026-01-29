<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xác nhận đơn hàng #{{ $order->order_number }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .confirmation-container {
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 600px;
            width: 100%;
            overflow: hidden;
            animation: slideUp 0.5s ease-out;
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .confirmation-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px 30px;
            text-align: center;
        }
        
        .success-icon {
            width: 80px;
            height: 80px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            animation: scaleIn 0.5s ease-out 0.2s both;
        }
        
        @keyframes scaleIn {
            from {
                transform: scale(0);
            }
            to {
                transform: scale(1);
            }
        }
        
        .success-icon svg {
            width: 50px;
            height: 50px;
            fill: #667eea;
        }
        
        .confirmation-header h1 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 10px;
        }
        
        .confirmation-header p {
            font-size: 16px;
            opacity: 0.9;
        }
        
        .confirmation-body {
            padding: 40px 30px;
        }
        
        .order-number {
            text-align: center;
            margin-bottom: 30px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 12px;
        }
        
        .order-number-label {
            font-size: 14px;
            color: #666;
            margin-bottom: 8px;
        }
        
        .order-number-value {
            font-size: 32px;
            font-weight: 700;
            color: #667eea;
            letter-spacing: 2px;
        }
        
        .order-info {
            margin-bottom: 30px;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 15px 0;
            border-bottom: 1px solid #e9ecef;
        }
        
        .info-row:last-child {
            border-bottom: none;
        }
        
        .info-label {
            font-size: 14px;
            color: #666;
            font-weight: 500;
        }
        
        .info-value {
            font-size: 14px;
            color: #212529;
            font-weight: 600;
            text-align: right;
        }
        
        .total-row {
            background: #f8f9fa;
            margin: 20px -30px 0;
            padding: 20px 30px;
        }
        
        .total-row .info-label {
            font-size: 16px;
            color: #212529;
        }
        
        .total-row .info-value {
            font-size: 24px;
            color: #667eea;
        }
        
        .action-buttons {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 30px;
        }
        
        .btn {
            padding: 15px 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }
        
        .btn-secondary {
            background: white;
            color: #667eea;
            border: 2px solid #667eea;
        }
        
        .btn-secondary:hover {
            background: #f8f9fa;
        }
        
        .note-box {
            margin-top: 30px;
            padding: 20px;
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            border-radius: 8px;
        }
        
        .note-box h3 {
            font-size: 14px;
            color: #856404;
            margin-bottom: 10px;
            font-weight: 600;
        }
        
        .note-box p {
            font-size: 13px;
            color: #856404;
            line-height: 1.6;
        }
        
        @media (max-width: 600px) {
            .confirmation-header h1 {
                font-size: 24px;
            }
            
            .order-number-value {
                font-size: 24px;
            }
            
            .action-buttons {
                grid-template-columns: 1fr;
            }
            
            .btn {
                padding: 12px 20px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="confirmation-container">
        <div class="confirmation-header">
            <div class="success-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                </svg>
            </div>
            <h1>Đặt hàng thành công!</h1>
            <p>Cảm ơn bạn đã mua hàng tại Interior Shop</p>
        </div>
        
        <div class="confirmation-body">
            <div class="order-number">
                <div class="order-number-label">Mã đơn hàng</div>
                <div class="order-number-value">#{{ $order->order_number }}</div>
            </div>
            
            <div class="order-info">
                <div class="info-row">
                    <span class="info-label">Họ tên</span>
                    <span class="info-value">{{ $order->customer_name }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Email</span>
                    <span class="info-value">{{ $order->customer_email }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Số điện thoại</span>
                    <span class="info-value">{{ $order->customer_phone }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Địa chỉ giao hàng</span>
                    <span class="info-value">{{ $order->shipping_address }}, {{ $order->district }}, {{ $order->province }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Phương thức vận chuyển</span>
                    <span class="info-value">{{ $order->shipping_method_label }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Phương thức thanh toán</span>
                    <span class="info-value">{{ $order->payment_method_label }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Trạng thái</span>
                    <span class="info-value">{{ $order->status_label }}</span>
                </div>
            </div>
            
            <div class="total-row">
                <div class="info-row" style="border: none;">
                    <span class="info-label">Tổng cộng</span>
                    <span class="info-value">{{ number_format($order->total, 0, ',', '.') }}₫</span>
                </div>
            </div>
            
            <div class="action-buttons">
                <a href="{{ route('orders.show', $order->id) }}" class="btn btn-primary">
                    Xem chi tiết đơn hàng
                </a>
                <a href="{{ url('/') }}" class="btn btn-secondary">
                    Tiếp tục mua sắm
                </a>
            </div>
            
            @if($order->shipping_method === 'contact')
            <div class="note-box" style="background: #e7f3ff; border-left-color: #007bff;">
                <h3 style="color: #004085;">📞 Chúng tôi sẽ liên hệ báo giá vận chuyển</h3>
                <p style="color: #004085;">
                    Cảm ơn bạn đã đặt hàng! Vì đơn hàng của bạn cần vận chuyển nội thất đến <strong>{{ $order->province }}</strong>, 
                    chúng tôi cần thời gian để tính toán phí vận chuyển chính xác.<br><br>
                    
                    <strong>🕐 Thời gian:</strong> Trong vòng <strong>2 giờ làm việc</strong> (Thứ 2-7: 8h-18h)<br>
                    <strong>📱 Số điện thoại liên hệ:</strong> <strong style="color: #007bff;">{{ $order->customer_phone }}</strong><br>
                    <strong>📧 Email:</strong> {{ $order->customer_email }}<br><br>
                    
                    💡 Vui lòng để ý điện thoại để chúng tôi báo giá vận chuyển và xác nhận đơn hàng.<br>
                    Bạn có quyền <strong>từ chối đơn hàng miễn phí</strong> nếu không đồng ý với phí vận chuyển.
                    
                    @if($order->notes)
                    <br><br>
                    <strong>📝 Ghi chú của bạn:</strong><br>
                    <em style="display: block; margin-top: 5px; padding: 10px; background: white; border-radius: 5px;">{{ $order->notes }}</em>
                    @endif
                </p>
            </div>
            @elseif($order->shipping_method === 'pickup')
            <div class="note-box" style="background: #d4edda; border-left-color: #28a745;">
                <h3 style="color: #155724;">🏪 Nhận hàng tại cửa hàng</h3>
                <p style="color: #155724;">
                    Bạn đã chọn <strong>Nhận hàng tại cửa hàng/kho</strong>.<br><br>
                    
                    <strong>📍 Địa chỉ:</strong> 123 Nguyễn Văn Linh, Quận 7, TP.HCM<br>
                    <strong>⏰ Giờ làm việc:</strong> Thứ 2-7: 8h-18h | Chủ nhật: 9h-17h<br>
                    <strong>📞 Hotline:</strong> 1900 xxxx<br><br>
                    
                    ✅ Đơn hàng sẽ được chuẩn bị trong vòng <strong>24 giờ</strong><br>
                    📞 Chúng tôi sẽ gọi điện xác nhận khi hàng sẵn sàng<br>
                    📄 Vui lòng mang theo <strong>CMND/CCCD</strong> và <strong>mã đơn hàng #{{ $order->order_number }}</strong>
                </p>
            </div>
            @endif
            
            @if($order->payment_method === 'bank_transfer')
            <div class="note-box">
                <h3>📌 Lưu ý quan trọng</h3>
                <p>
                    Bạn đã chọn phương thức thanh toán <strong>Chuyển khoản ngân hàng</strong>.<br>
                    Vui lòng chuyển khoản theo thông tin bên dưới và gửi ảnh chụp biên lai cho chúng tôi qua email hoặc hotline để được xử lý đơn hàng nhanh chóng.<br><br>
                    <strong>Ngân hàng:</strong> Vietcombank - CN TP.HCM<br>
                    <strong>Số TK:</strong> 0071001303667<br>
                    <strong>Chủ TK:</strong> INTERIOR SHOP<br>
                    <strong>Nội dung:</strong> {{ $order->customer_name }} - {{ $order->customer_phone }}
                </p>
            </div>
            @elseif($order->payment_method === 'cod')
            <div class="note-box">
                <h3>📌 Lưu ý quan trọng</h3>
                <p>
                    Bạn đã chọn phương thức thanh toán <strong>COD (Thanh toán khi nhận hàng)</strong>.<br>
                    Vui lòng chuẩn bị số tiền <strong>{{ number_format($order->total, 0, ',', '.') }}₫</strong> để thanh toán cho nhân viên giao hàng.<br>
                    Đơn hàng sẽ được giao trong vòng 3-5 ngày làm việc.
                </p>
            </div>
            @endif
        </div>
    </div>
    
    <script>
        // Redirect to order detail after 10 seconds
        setTimeout(() => {
            const shouldRedirect = confirm('Bạn có muốn xem chi tiết đơn hàng không?');
            if (shouldRedirect) {
                window.location.href = '{{ route("orders.show", $order->id) }}';
            }
        }, 10000);
    </script>
</body>
</html>
