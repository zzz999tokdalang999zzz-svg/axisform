@extends('layouts.admin')

@section('title', 'Quản Lý Tồn Kho - Admin')

@section('content')

@include('admin.partials.breadcrumb', ['items' => [
    ['label' => 'Quản lý tồn kho']
]])

<div class="admin-header">
    <h1 class="admin-title">📊 Quản Lý Tồn Kho</h1>
</div>

@if(session('success'))
<div class="alert alert-success">
    ✅ {{ session('success') }}
</div>
@endif

@php
    $totalCount = \App\Models\Product::count();
    $outOfStock = \App\Models\Product::where('so_luong', 0)->count();
    $lowStock = \App\Models\Product::whereBetween('so_luong', [1, 5])->count();
    $inStock = \App\Models\Product::where('so_luong', '>', 5)->count();
    $totalValue = \App\Models\Product::sum(\DB::raw('gia * so_luong'));
@endphp

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px;">
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #3b82f6, #2563eb);">📦</div>
        <div class="stat-content">
            <div class="stat-value">{{ number_format($totalCount) }}</div>
            <div class="stat-label">Tổng sản phẩm</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #10b981, #059669);">✅</div>
        <div class="stat-content">
            <div class="stat-value">{{ number_format($inStock) }}</div>
            <div class="stat-label">Còn hàng (>5)</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #f59e0b, #d97706);">⚠️</div>
        <div class="stat-content">
            <div class="stat-value">{{ number_format($lowStock) }}</div>
            <div class="stat-label">Sắp hết (1-5)</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #ef4444, #dc2626);">❌</div>
        <div class="stat-content">
            <div class="stat-value">{{ number_format($outOfStock) }}</div>
            <div class="stat-label">Hết hàng / Ngưng KD</div>
        </div>
    </div>
    <div class="stat-card" style="grid-column: span 2;">
        <div class="stat-icon" style="background: linear-gradient(135deg, #8b5cf6, #7c3aed);">💰</div>
        <div class="stat-content">
            <div class="stat-value">{{ number_format($totalValue) }}đ</div>
            <div class="stat-label">Tổng giá trị tồn kho</div>
        </div>
    </div>
</div>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <div>
            <h2 style="font-size: 20px; font-weight: 600; margin-bottom: 4px;">Tồn kho sản phẩm</h2>
            <p style="color: var(--text-muted); font-size: 14px;">Tổng: {{ $products->total() }} sản phẩm</p>
        </div>
    </div>

    <div style="display: flex; gap: 12px; margin-bottom: 24px;">
        <a href="{{ route('admin.inventory') }}" class="filter-tab {{ !request('filter') ? 'active' : '' }}">
            Tất cả ({{ $totalCount }})
        </a>
        <a href="{{ route('admin.inventory', ['filter' => 'out_of_stock']) }}" class="filter-tab {{ request('filter') == 'out_of_stock' ? 'active' : '' }}">
            ❌ Hết hàng ({{ $outOfStock }})
        </a>
        <a href="{{ route('admin.inventory', ['filter' => 'low_stock']) }}" class="filter-tab {{ request('filter') == 'low_stock' ? 'active' : '' }}">
            ⚠️ Sắp hết ({{ $lowStock }})
        </a>
        <a href="{{ route('admin.inventory', ['filter' => 'in_stock']) }}" class="filter-tab {{ request('filter') == 'in_stock' ? 'active' : '' }}">
            ✅ Còn hàng ({{ $inStock }})
        </a>
    </div>

    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 80px;">Hình ảnh</th>
                    <th>Tên sản phẩm</th>
                    <th style="width: 120px;">Loại</th>
                    <th style="width: 120px;">Giá</th>
                    <th style="width: 120px;">Tồn kho hiện tại</th>
                    <th style="width: 120px;">Trạng thái</th>
                    <th style="width: 200px; text-align: center;">Cập nhật tồn kho</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>
                            @php
                                $imageUrl = get_product_image_url($product->anh_sanpham, 'thumbnail');
                            @endphp
                            <img src="{{ $imageUrl }}" alt="{{ $product->ten_sanpham }}" class="product-image" loading="lazy" width="60" height="60">
                        </td>
                        <td>
                            <div style="font-weight: 600;">{{ $product->ten_sanpham }}</div>
                            <div style="color: var(--text-muted); font-size: 13px;">ID: #{{ $product->id }}</div>
                        </td>
                        <td>
                            <span class="badge badge-secondary">{{ $product->loai_sanpham }}</span>
                        </td>
                        <td>
                            <strong style="color: var(--primary);">{{ number_format($product->gia) }}đ</strong>
                        </td>
                        <td>
                            @php
                                $color = '#10b981'; // green
                                if($product->so_luong == 0) {
                                    $color = '#ef4444'; // red
                                } elseif($product->so_luong <= 5) {
                                    $color = '#f59e0b'; // orange
                                }
                            @endphp
                            <div style="font-size: 18px; font-weight: 600; color: {{ $color }};">
                                {{ $product->so_luong }}
                            </div>
                        </td>
                        <td>
                            @if($product->so_luong == 0)
                                <span class="badge badge-danger">❌ Hết hàng</span>
                            @elseif($product->so_luong <= 5)
                                <span class="badge badge-warning">⚠️ Sắp hết</span>
                            @else
                                <span class="badge badge-success">✅ Còn hàng</span>
                            @endif
                        </td>
                        <td>
                            <form action="{{ route('admin.inventory.update', $product->id) }}" method="POST" class="inventory-update-form">
                                @csrf
                                <div style="display: flex; gap: 8px; align-items: center; justify-content: center;">
                                    <button type="button" class="qty-btn qty-minus" onclick="this.parentElement.querySelector('.qty-input').stepDown()">−</button>
                                    <input type="number" 
                                           name="quantity" 
                                           value="{{ $product->so_luong }}" 
                                           min="0" 
                                           class="qty-input">
                                    <button type="button" class="qty-btn qty-plus" onclick="this.parentElement.querySelector('.qty-input').stepUp()">+</button>
                                    <button type="submit" class="btn-update">
                                        Cập nhật
                                    </button>
                                </div>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 40px; color: var(--text-muted);">
                            Chưa có sản phẩm nào
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top: 24px;">
        {{ $products->links() }}
    </div>
</div>

<style>
.filter-tab {
    padding: 10px 20px;
    border-radius: 8px;
    background: var(--card-bg);
    border: 1px solid var(--border-color);
    color: var(--text-primary);
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.2s;
}

.filter-tab:hover {
    background: var(--hover-bg);
    border-color: var(--primary);
}

.filter-tab.active {
    background: var(--primary);
    border-color: var(--primary);
    color: white;
}

.stat-card {
    background: var(--card-bg);
    border: 1px solid var(--border-color);
    border-radius: 12px;
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 16px;
    transition: all 0.2s;
}

.stat-card:hover {
    transform: translateY(-2px);
    border-color: var(--primary);
}

.stat-icon {
    width: 56px;
    height: 56px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
}

.stat-content {
    flex: 1;
}

.stat-value {
    font-size: 28px;
    font-weight: 700;
    color: var(--text-primary);
    line-height: 1.2;
}

.stat-label {
    font-size: 13px;
    color: var(--text-muted);
    margin-top: 4px;
}

.inventory-update-form {
    margin: 0;
}

.qty-input {
    width: 70px;
    padding: 8px;
    border: 2px solid var(--border-color);
    border-radius: 6px;
    background: var(--card-bg);
    color: var(--text-primary);
    text-align: center;
    font-weight: 600;
    font-size: 15px;
}

.qty-input:focus {
    outline: none;
    border-color: var(--primary);
}

.qty-btn {
    width: 32px;
    height: 32px;
    border: none;
    border-radius: 6px;
    background: #475569;
    color: white;
    font-size: 18px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.2s;
    display: flex;
    align-items: center;
    justify-content: center;
}

.qty-btn:hover {
    background: #64748b;
    transform: scale(1.1);
}

.qty-btn:active {
    transform: scale(0.95);
}

.btn-update {
    padding: 8px 16px;
    background: #3b82f6;
    color: white;
    border: none;
    border-radius: 6px;
    font-weight: 500;
    font-size: 13px;
    cursor: pointer;
    transition: all 0.2s;
    white-space: nowrap;
}

.btn-update:hover {
    background: #2563eb;
    transform: translateY(-1px);
}

.btn-update:active {
    transform: translateY(0);
}
</style>

@endsection
