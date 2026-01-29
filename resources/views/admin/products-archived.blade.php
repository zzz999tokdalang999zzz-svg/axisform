@extends('layouts.admin')

@section('title', 'Sản Phẩm Đã Xóa - Admin')

@section('content')

@include('admin.partials.breadcrumb', ['items' => [
    ['label' => 'Quản lý sản phẩm', 'url' => route('admin.products')],
    ['label' => 'Sản phẩm đã xóa']
]])

<div class="admin-header">
    <h1 class="admin-title">🗑️ Sản Phẩm Đã Xóa</h1>
</div>

@if(session('success'))
<div class="alert alert-success">
    ✅ {{ session('success') }}
</div>
@endif

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <div>
            <h2 style="font-size: 20px; font-weight: 600; margin-bottom: 4px;">Sản phẩm đã xóa (Soft Delete)</h2>
            <p style="color: var(--text-muted); font-size: 14px;">Tổng: {{ $products->total() }} sản phẩm</p>
        </div>
        <a href="{{ route('admin.products') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i>
            Quay lại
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
                    <th style="width: 100px;">Tồn kho</th>
                    <th style="width: 140px;">Ngày xóa</th>
                    <th style="width: 200px; text-align: center;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr style="opacity: 0.7;">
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
                            <span class="badge badge-secondary">{{ $product->so_luong }}</span>
                        </td>
                        <td>
                            <div>{{ $product->deleted_at->format('d/m/Y') }}</div>
                            <div style="color: var(--text-muted); font-size: 12px;">{{ $product->deleted_at->format('H:i') }}</div>
                            <div style="color: var(--text-muted); font-size: 11px;">{{ $product->deleted_at->diffForHumans() }}</div>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <form action="{{ route('admin.products.restore', $product->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn-action btn-restore">
                                        ↺ Khôi phục
                                    </button>
                                </form>
                                <form action="{{ route('admin.products.forceDelete', $product->id) }}" method="POST" onsubmit="return confirm('⚠️ XÓA VĨNH VIỄN sản phẩm này? Hành động này KHÔNG THỂ HOÀN TÁC!')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action btn-delete-permanent">
                                        ⚠️ Xóa vĩnh viễn
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 40px; color: var(--text-muted);">
                            Không có sản phẩm nào trong thùng rác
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

@endsection

<style>
.action-buttons {
    display: flex;
    flex-direction: column;
    gap: 6px;
    align-items: stretch;
}

.action-buttons form {
    width: 100%;
}

.btn-action {
    padding: 8px 16px;
    font-size: 13px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 500;
    transition: all 0.2s;
    width: 100%;
    text-align: center;
    text-decoration: none;
    display: block;
    white-space: nowrap;
}

.btn-restore {
    background: #10b981;
    color: white;
}

.btn-restore:hover {
    background: #059669;
    transform: translateY(-1px);
}

.btn-delete-permanent {
    background: #991b1b;
    color: white;
}

.btn-delete-permanent:hover {
    background: #7f1d1d;
    transform: translateY(-1px);
}
</style>

