@extends('layouts.admin')

@section('title', 'Quản Lý Đơn Hàng')
@section('page-title', 'Quản lý đơn hàng')

@section('content')
<div class="card">
    <div class="card-header">
        <div>
            <h2 class="card-title">Danh sách đơn hàng</h2>
            <p style="color: var(--text-secondary); font-size: 14px; margin-top: 4px;">Tổng: {{ $orders->total() }} đơn hàng</p>
        </div>
    </div>

    <div style="padding: 24px; border-bottom: 1px solid var(--border);">
        <div class="tabs">
            <a href="{{ route('admin.orders') }}" class="tab {{ !request('status') ? 'active' : '' }}">
                Tất cả ({{ $statusCounts['all'] ?? 0 }})
            </a>
            <a href="{{ route('admin.orders', ['status' => 'pending']) }}" class="tab {{ request('status') == 'pending' ? 'active' : '' }}">
                Chờ xác nhận ({{ $statusCounts['pending'] ?? 0 }})
            </a>
            <a href="{{ route('admin.orders', ['status' => 'confirmed']) }}" class="tab {{ request('status') == 'confirmed' ? 'active' : '' }}">
                Đã xác nhận ({{ $statusCounts['confirmed'] ?? 0 }})
            </a>
            <a href="{{ route('admin.orders', ['status' => 'shipping']) }}" class="tab {{ request('status') == 'shipping' ? 'active' : '' }}">
                Đang giao ({{ $statusCounts['shipping'] ?? 0 }})
            </a>
            <a href="{{ route('admin.orders', ['status' => 'delivered']) }}" class="tab {{ request('status') == 'delivered' ? 'active' : '' }}">
                Đã giao ({{ $statusCounts['delivered'] ?? 0 }})
            </a>
            <a href="{{ route('admin.orders', ['status' => 'cancelled']) }}" class="tab {{ request('status') == 'cancelled' ? 'active' : '' }}">
                Đã hủy ({{ $statusCounts['cancelled'] ?? 0 }})
            </a>
        </div>
    </div>

    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th style="width: 100px;">Mã đơn</th>
                    <th>Khách hàng</th>
                    <th style="width: 150px;">Vận chuyển</th>
                    <th style="width: 120px;">Tổng tiền</th>
                    <th style="width: 120px;">Trạng thái</th>
                    <th style="width: 140px;">Ngày đặt</th>
                    <th style="width: 150px; text-align: center;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td>
                            <strong style="color: var(--primary);">#{{ $order->order_number }}</strong>
                            <div style="color: var(--text-secondary); font-size: 11px;">ID: {{ $order->id }}</div>
                        </td>
                        <td>
                            <div style="font-weight: 600; color: var(--text-primary);">{{ $order->customer_name }}</div>
                            <div style="color: var(--text-secondary); font-size: 13px; display: flex; align-items: center; gap: 4px; margin-top: 2px;">
                                <i class="bi bi-envelope"></i> {{ $order->customer_email }}
                            </div>
                            <div style="color: var(--primary); font-size: 13px; font-weight: 600; display: flex; align-items: center; gap: 4px; margin-top: 2px;">
                                <i class="bi bi-telephone"></i> <a href="tel:{{ $order->customer_phone }}" style="color: var(--primary); text-decoration: none;">{{ $order->customer_phone }}</a>
                            </div>
                            @if($order->customer_note)
                                <div style="margin-top: 6px; padding: 8px; background: rgba(245, 158, 11, 0.1); border-left: 3px solid var(--warning); border-radius: 4px; font-size: 12px;">
                                    <i class="bi bi-sticky"></i> {{ Str::limit($order->customer_note, 50) }}
                                </div>
                            @endif
                        </td>
                        <td>
                            @if($order->shipping_method)
                                <div style="font-weight: 600; font-size: 13px;">{{ $order->shipping_method_label }}</div>
                                <div style="color: var(--primary); font-weight: 600; margin-top: 4px;">
                                    {{ $order->shipping_fee > 0 ? number_format($order->shipping_fee) . '₫' : 'MIỄN PHÍ' }}
                                </div>
                                @if($order->province)
                                    <div style="color: var(--text-secondary); font-size: 12px; margin-top: 4px;">
                                        <i class="bi bi-geo-alt"></i> {{ $order->district }}, {{ $order->province }}
                                    </div>
                                @endif
                            @else
                                <span style="color: var(--text-secondary);">Chưa có</span>
                            @endif
                        </td>
                        <td>
                            <strong style="color: var(--primary); font-size: 16px;">{{ number_format($order->total) }}₫</strong>
                        </td>
                        <td>
                            @php
                                $statusMap = [
                                    'pending' => ['class' => 'warning', 'label' => 'Chờ xác nhận'],
                                    'confirmed' => ['class' => 'info', 'label' => 'Đã xác nhận'],
                                    'shipping' => ['class' => 'primary', 'label' => 'Đang giao'],
                                    'delivered' => ['class' => 'success', 'label' => 'Đã giao'],
                                    'cancelled' => ['class' => 'danger', 'label' => 'Đã hủy']
                                ];
                                $status = $statusMap[$order->status] ?? ['class' => 'secondary', 'label' => $order->status];
                            @endphp
                            <span class="badge badge-{{ $status['class'] }}">
                                {{ $status['label'] }}
                            </span>
                        </td>
                        <td>
                            <div style="font-weight: 600;">{{ $order->created_at->format('d/m/Y') }}</div>
                            <div style="color: var(--text-secondary); font-size: 12px;">{{ $order->created_at->format('H:i') }}</div>
                            <div style="color: var(--text-secondary); font-size: 11px;">{{ $order->created_at->diffForHumans() }}</div>
                        </td>
                        <td>
                            <div style="display: flex; flex-direction: column; gap: 6px; align-items: center;">
                                @if($order->status == 'pending')
                                    <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" style="width: 100%;">
                                        @csrf
                                        <input type="hidden" name="status" value="confirmed">
                                        <button type="submit" class="btn btn-success" style="width: 100%;">
                                            <i class="bi bi-check-circle"></i> Xác nhận
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" onsubmit="return confirm('Xác nhận hủy đơn hàng này?')" style="width: 100%;">
                                        @csrf
                                        <input type="hidden" name="status" value="cancelled">
                                        <button type="submit" class="btn btn-danger" style="width: 100%;">
                                            <i class="bi bi-x-circle"></i> Hủy
                                        </button>
                                    </form>
                                @elseif($order->status == 'confirmed')
                                    <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" style="width: 100%;">
                                        @csrf
                                        <input type="hidden" name="status" value="shipping">
                                        <button type="submit" class="btn btn-primary" style="width: 100%;">
                                            <i class="bi bi-truck"></i> Giao hàng
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" onsubmit="return confirm('Xác nhận hủy đơn hàng này?')" style="width: 100%;">
                                        @csrf
                                        <input type="hidden" name="status" value="cancelled">
                                        <button type="submit" class="btn btn-danger" style="width: 100%;">
                                            <i class="bi bi-x-circle"></i> Hủy
                                        </button>
                                    </form>
                                @elseif($order->status == 'shipping')
                                    <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" style="width: 100%;">
                                        @csrf
                                        <input type="hidden" name="status" value="delivered">
                                        <button type="submit" class="btn btn-success" style="width: 100%;">
                                            <i class="bi bi-check-circle-fill"></i> Đã giao
                                        </button>
                                    </form>
                                @else
                                    <span style="color: var(--text-secondary); font-size: 13px;">Không có hành động</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 60px; color: var(--text-secondary);">
                            <i class="bi bi-inbox" style="font-size: 48px; margin-bottom: 12px; display: block;"></i>
                            <strong>Chưa có đơn hàng nào</strong>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($orders->hasPages())
        <div style="padding: 24px; border-top: 1px solid var(--border);">
            {{ $orders->links() }}
        </div>
    @endif
</div>

@endsection