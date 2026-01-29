@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

<!-- Stats Cards -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-card-header">
            <div class="stat-card-title">Tổng sản phẩm</div>
            <div class="stat-card-icon primary">
                <i class="bi bi-box-seam"></i>
            </div>
        </div>
        <div class="stat-card-value">{{ \App\Models\Product::count() }}</div>
        <div class="stat-card-change">
            Sản phẩm đang bán
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-card-header">
            <div class="stat-card-title">Đơn hàng hôm nay</div>
            <div class="stat-card-icon success">
                <i class="bi bi-bag-check"></i>
            </div>
        </div>
        <div class="stat-card-value">{{ \App\Models\Order::whereDate('created_at', today())->count() }}</div>
        <div class="stat-card-change up">
            <i class="bi bi-arrow-up"></i>
            Đơn hàng mới
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-card-header">
            <div class="stat-card-title">Doanh thu tháng này</div>
            <div class="stat-card-icon warning">
                <i class="bi bi-currency-dollar"></i>
            </div>
        </div>
        <div class="stat-card-value">{{ number_format(\App\Models\Order::whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->sum('total') / 1000000, 1) }}M</div>
        <div class="stat-card-change">
            Tháng {{ date('m/Y') }}
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-card-header">
            <div class="stat-card-title">Sản phẩm hết hàng</div>
            <div class="stat-card-icon danger">
                <i class="bi bi-exclamation-triangle"></i>
            </div>
        </div>
        <div class="stat-card-value">{{ \App\Models\Product::where('so_luong', 0)->count() }}</div>
        <div class="stat-card-change down">
            <i class="bi bi-arrow-down"></i>
            Cần nhập thêm
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="card">
    <div class="card-header">
        <h2 class="card-title">⚡ Thao tác nhanh</h2>
    </div>
    <div class="card-body">
        <div style="display: flex; gap: 12px; flex-wrap: wrap;">
            <a href="{{ route('products.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Thêm sản phẩm mới
            </a>
            <a href="{{ route('admin.inventory') }}" class="btn btn-warning">
                <i class="bi bi-boxes"></i> Quản lý tồn kho
            </a>
            <a href="{{ route('admin.orders') }}" class="btn btn-success">
                <i class="bi bi-bag-check"></i> Xem đơn hàng
            </a>
            <a href="{{ route('admin.reviews') }}" class="btn btn-outline">
                <i class="bi bi-star"></i> Quản lý đánh giá
            </a>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 24px;">
    <!-- Latest Products -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">📦 Sản phẩm mới nhất</h3>
            <a href="{{ route('admin.products') }}" class="btn btn-outline" style="padding: 8px 16px; font-size: 13px;">
                Xem tất cả <i class="bi bi-arrow-right"></i>
            </a>
        </div>
        <div class="card-body">
            <div style="display: flex; flex-direction: column; gap: 12px;">
                @forelse(\App\Models\Product::latest()->limit(5)->get() as $product)
                <div style="display: flex; align-items: center; gap: 12px; padding: 12px; background: var(--bg-main); border-radius: 8px; transition: all 0.2s ease;">
                    <img src="{{ get_product_image_url($product->anh_sanpham, 'thumbnail') }}" 
                         alt="{{ $product->ten_sanpham }}" 
                         style="width: 56px; height: 56px; border-radius: 8px; object-fit: cover; border: 1px solid var(--border);"
                         loading="lazy">
                    <div style="flex: 1; min-width: 0;">
                        <div style="font-weight: 600; color: var(--text-primary); font-size: 14px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            {{ Str::limit($product->ten_sanpham, 40) }}
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 4px;">
                            <span style="color: var(--primary); font-weight: 600; font-size: 14px;">{{ number_format($product->gia) }}₫</span>
                            <span style="color: var(--text-secondary); font-size: 12px;">{{ $product->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                </div>
                @empty
                <div style="text-align: center; padding: 40px; color: var(--text-secondary);">
                    <i class="bi bi-inbox" style="font-size: 36px; margin-bottom: 8px; display: block;"></i>
                    Chưa có sản phẩm nào
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Latest Orders -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">🛒 Đơn hàng mới</h3>
            <a href="{{ route('admin.orders') }}" class="btn btn-outline" style="padding: 8px 16px; font-size: 13px;">
                Xem tất cả <i class="bi bi-arrow-right"></i>
            </a>
        </div>
        <div class="card-body">
            <div style="display: flex; flex-direction: column; gap: 12px;">
                @forelse(\App\Models\Order::latest()->limit(5)->get() as $order)
                <div style="display: flex; align-items: center; gap: 12px; padding: 12px; background: var(--bg-main); border-radius: 8px; transition: all 0.2s ease;">
                    <div style="width: 56px; height: 56px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 18px; color: white; flex-shrink: 0; 
                        @php
                            $statusBg = [
                                'pending' => 'background: var(--warning);',
                                'confirmed' => 'background: var(--info);',
                                'shipping' => 'background: var(--primary);',
                                'delivered' => 'background: var(--success);',
                                'cancelled' => 'background: var(--danger);'
                            ];
                        @endphp
                        {{ $statusBg[$order->status] ?? 'background: var(--text-secondary);' }}">
                        {{ strtoupper(substr($order->status, 0, 1)) }}
                    </div>
                    <div style="flex: 1; min-width: 0;">
                        <div style="font-weight: 600; color: var(--text-primary); font-size: 14px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            #{{ $order->order_number ?? $order->id }} - {{ $order->customer_name }}
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 4px;">
                            <span style="color: var(--primary); font-weight: 600; font-size: 14px;">{{ number_format($order->total) }}₫</span>
                            <span style="color: var(--text-secondary); font-size: 12px;">{{ $order->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                </div>
                @empty
                <div style="text-align: center; padding: 40px; color: var(--text-secondary);">
                    <i class="bi bi-inbox" style="font-size: 36px; margin-bottom: 8px; display: block;"></i>
                    Chưa có đơn hàng nào
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

@endsection
