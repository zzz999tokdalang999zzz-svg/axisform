<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Quản lý Mã giảm giá - Admin</title>
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
        }

        .container {
            max-width: 1400px;
            margin: 100px auto 50px;
            padding: 0 20px;
        }

        .header-section {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        h1 {
            font-size: 32px;
            color: #333;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .btn-create {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 12px 30px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-create:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }

        .coupon-table {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
        }

        th {
            padding: 18px 15px;
            text-align: left;
            font-weight: 600;
            font-size: 14px;
        }

        tbody tr {
            border-bottom: 1px solid #f0f0f0;
            transition: background 0.2s;
        }

        tbody tr:hover {
            background: #f8f9fa;
        }

        td {
            padding: 18px 15px;
            color: #333;
            font-size: 14px;
        }

        .coupon-code {
            font-family: 'Courier New', monospace;
            font-weight: bold;
            font-size: 16px;
            color: #667eea;
            background: #f0f4ff;
            padding: 6px 12px;
            border-radius: 6px;
            display: inline-block;
        }

        .discount-badge {
            background: linear-gradient(135deg, #ffa000, #ff6f00);
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            display: inline-block;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 500;
            display: inline-block;
        }

        .status-active {
            background: #e8f5e9;
            color: #2e7d32;
        }

        .status-inactive {
            background: #ffebee;
            color: #c62828;
        }

        .status-expired {
            background: #fff3e0;
            color: #f57c00;
        }

        .usage-info {
            font-size: 13px;
            color: #666;
        }

        .usage-bar {
            width: 100px;
            height: 6px;
            background: #e0e0e0;
            border-radius: 3px;
            overflow: hidden;
            margin-top: 5px;
        }

        .usage-bar-fill {
            height: 100%;
            background: linear-gradient(90deg, #4caf50, #2e7d32);
            transition: width 0.3s;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .btn-edit,
        .btn-delete {
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.2s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-edit {
            background: #2196f3;
            color: white;
        }

        .btn-edit:hover {
            background: #1976d2;
        }

        .btn-delete {
            background: #f44336;
            color: white;
        }

        .btn-delete:hover {
            background: #d32f2f;
        }

        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-success {
            background: #e8f5e9;
            color: #2e7d32;
            border-left: 4px solid #4caf50;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #666;
        }

        .empty-state svg {
            width: 80px;
            height: 80px;
            margin-bottom: 20px;
            opacity: 0.5;
        }

        .pagination {
            display: flex;
            justify-content: center;
            gap: 10px;
            padding: 30px 0;
        }

        .date-text {
            font-size: 12px;
            color: #999;
        }

        @media (max-width: 768px) {
            .container {
                margin-top: 80px;
            }

            .header-section {
                flex-direction: column;
                gap: 20px;
                align-items: stretch;
            }

            .btn-create {
                text-align: center;
                justify-content: center;
            }

            .coupon-table {
                overflow-x: auto;
            }

            table {
                min-width: 800px;
            }
        }
    </style>
</head>
<body>
    @include('header')

    <div class="container">
        <div class="header-section">
            <h1>
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none">
                    <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" stroke="currentColor" stroke-width="2"/>
                    <path d="M9 12h6M9 16h6" stroke="currentColor" stroke-width="2"/>
                </svg>
                Quản lý Mã giảm giá
            </h1>
            <a href="{{ route('admin.coupons.create') }}" class="btn-create">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                    <path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2"/>
                </svg>
                Tạo mã mới
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                ✅ {{ session('success') }}
            </div>
        @endif

        <div class="coupon-table">
            @if($coupons->count() > 0)
                <table>
                    <thead>
                        <tr>
                            <th>Mã</th>
                            <th>Loại</th>
                            <th>Giảm</th>
                            <th>Điều kiện</th>
                            <th>Lượt dùng</th>
                            <th>Hết hạn</th>
                            <th>Trạng thái</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($coupons as $coupon)
                            <tr>
                                <td>
                                    <div class="coupon-code">{{ $coupon->code }}</div>
                                    @if($coupon->description)
                                        <div style="font-size: 12px; color: #666; margin-top: 5px;">
                                            {{ $coupon->description }}
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    @if($coupon->type === 'percent')
                                        <span style="color: #2196f3;">Phần trăm</span>
                                    @else
                                        <span style="color: #ff9800;">Cố định</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="discount-badge">
                                        @if($coupon->type === 'percent')
                                            {{ $coupon->value }}%
                                        @else
                                            {{ number_format($coupon->value, 0, ',', '.') }}đ
                                        @endif
                                    </div>
                                    @if($coupon->max_discount_amount && $coupon->type === 'percent')
                                        <div style="font-size: 11px; color: #999; margin-top: 3px;">
                                            Tối đa: {{ number_format($coupon->max_discount_amount, 0, ',', '.') }}đ
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    @if($coupon->min_order_amount > 0)
                                        Đơn tối thiểu:<br>
                                        <strong>{{ number_format($coupon->min_order_amount, 0, ',', '.') }}đ</strong>
                                    @else
                                        <span style="color: #999;">Không giới hạn</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="usage-info">
                                        {{ $coupon->used_count }} / 
                                        @if($coupon->max_uses)
                                            {{ $coupon->max_uses }}
                                        @else
                                            ∞
                                        @endif
                                    </div>
                                    @if($coupon->max_uses)
                                        <div class="usage-bar">
                                            <div class="usage-bar-fill" 
                                                 style="width: {{ min(100, ($coupon->used_count / $coupon->max_uses) * 100) }}%">
                                            </div>
                                        </div>
                                    @endif
                                    <div style="font-size: 11px; color: #999; margin-top: 3px;">
                                        Mỗi user: {{ $coupon->max_uses_per_user }} lần
                                    </div>
                                </td>
                                <td>
                                    @if($coupon->expires_at)
                                        <div class="date-text">
                                            {{ $coupon->expires_at->format('d/m/Y H:i') }}
                                        </div>
                                        <div style="font-size: 11px; color: {{ $coupon->expires_at->isPast() ? '#d32f2f' : '#666' }};">
                                            ({{ $coupon->expires_at->diffForHumans() }})
                                        </div>
                                    @else
                                        <span style="color: #999;">Vô thời hạn</span>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        if (!$coupon->is_active) {
                                            $statusClass = 'status-inactive';
                                            $statusText = 'Ngừng';
                                        } elseif ($coupon->expires_at && $coupon->expires_at->isPast()) {
                                            $statusClass = 'status-expired';
                                            $statusText = 'Hết hạn';
                                        } elseif ($coupon->max_uses && $coupon->used_count >= $coupon->max_uses) {
                                            $statusClass = 'status-expired';
                                            $statusText = 'Hết lượt';
                                        } else {
                                            $statusClass = 'status-active';
                                            $statusText = 'Hoạt động';
                                        }
                                    @endphp
                                    <span class="status-badge {{ $statusClass }}">{{ $statusText }}</span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('admin.coupons.edit', $coupon->id) }}" class="btn-edit">Sửa</a>
                                        <form action="{{ route('admin.coupons.destroy', $coupon->id) }}" 
                                              method="POST" 
                                              onsubmit="return confirm('Xác nhận xóa mã {{ $coupon->code }}?')"
                                              style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-delete">Xóa</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="pagination">
                    {{ $coupons->links() }}
                </div>
            @else
                <div class="empty-state">
                    <svg viewBox="0 0 24 24" fill="currentColor">
                        <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    <h3>Chưa có mã giảm giá nào</h3>
                    <p>Tạo mã giảm giá đầu tiên để bắt đầu chạy khuyến mãi!</p>
                    <br>
                    <a href="{{ route('admin.coupons.create') }}" class="btn-create">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                            <path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2"/>
                        </svg>
                        Tạo mã mới
                    </a>
                </div>
            @endif
        </div>
    </div>

    @include('footer')
</body>
</html>
