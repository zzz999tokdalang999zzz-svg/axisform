@extends('layouts.admin')

@section('title', 'Quản Lý Đánh Giá - Admin')

@section('content')

@include('admin.partials.breadcrumb', ['items' => [
    ['label' => 'Quản lý đánh giá']
]])

<div class="admin-header">
    <h1 class="admin-title">⭐ Quản Lý Đánh Giá</h1>
</div>

@if(session('success'))
<div class="alert alert-success">
    ✅ {{ session('success') }}
</div>
@endif

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <div>
            <h2 style="font-size: 20px; font-weight: 600; margin-bottom: 4px;">Danh sách đánh giá</h2>
            <p style="color: var(--text-muted); font-size: 14px;">Tổng: {{ $reviews->total() }} đánh giá</p>
        </div>
    </div>

    <div style="display: flex; gap: 12px; margin-bottom: 24px;">
        <a href="{{ route('admin.reviews') }}" class="filter-tab {{ !request('status') ? 'active' : '' }}">
            Tất cả ({{ \App\Models\Review::count() }})
        </a>
        <a href="{{ route('admin.reviews', ['status' => 'approved']) }}" class="filter-tab {{ request('status') == 'approved' ? 'active' : '' }}">
            Đã duyệt
        </a>
        <a href="{{ route('admin.reviews', ['status' => 'pending']) }}" class="filter-tab {{ request('status') == 'pending' ? 'active' : '' }}">
            Chờ duyệt
        </a>
        <a href="{{ route('admin.reviews', ['status' => 'rejected']) }}" class="filter-tab {{ request('status') == 'rejected' ? 'active' : '' }}">
            Đã từ chối
        </a>
    </div>

    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 80px;">Sản phẩm</th>
                    <th>Nội dung đánh giá</th>
                    <th style="width: 120px;">Khách hàng</th>
                    <th style="width: 100px;">Đánh giá</th>
                    <th style="width: 100px;">Tương tác</th>
                    <th style="width: 120px;">Trạng thái</th>
                    <th style="width: 140px;">Ngày tạo</th>
                    <th style="width: 150px; text-align: center;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reviews as $review)
                    <tr>
                        <td>
                            @php
                                $imageUrl = get_product_image_url($review->product->anh_sanpham, 'thumbnail');
                            @endphp
                            <img src="{{ $imageUrl }}" alt="{{ $review->product->ten_sanpham }}" class="product-image" loading="lazy" width="60" height="60">
                        </td>
                        <td>
                            <div style="font-weight: 600; margin-bottom: 4px;">{{ $review->product->ten_sanpham }}</div>
                            <div style="color: var(--text-muted); font-size: 13px; margin-bottom: 8px;">{{ Str::limit($review->comment, 80) }}</div>
                            @if($review->images->count() > 0)
                                <div style="display: flex; gap: 4px; margin-top: 8px;">
                                    @foreach($review->images->take(3) as $image)
                                        <img src="{{ get_review_image_url($image->image_url, 'thumbnail') }}" 
                                             alt="Review image" 
                                             style="width: 40px; height: 40px; object-fit: cover; border-radius: 6px; border: 1px solid var(--border-color);"
                                             loading="lazy">
                                    @endforeach
                                    @if($review->images->count() > 3)
                                        <span style="color: var(--text-muted); font-size: 12px; align-self: center;">
                                            +{{ $review->images->count() - 3 }}
                                        </span>
                                    @endif
                                </div>
                            @endif
                        </td>
                        <td>
                            <div style="font-weight: 600;">{{ $review->user->name }}</div>
                            <div style="color: var(--text-muted); font-size: 12px;">{{ $review->user->email }}</div>
                        </td>
                        <td>
                            <div style="color: #f59e0b; font-size: 16px;">
                                @for($i = 0; $i < 5; $i++)
                                    @if($i < $review->rating)
                                        ⭐
                                    @else
                                        <span style="opacity: 0.3;">⭐</span>
                                    @endif
                                @endfor
                            </div>
                            <div style="color: var(--text-muted); font-size: 13px; font-weight: 600;">{{ $review->rating }}/5</div>
                        </td>
                        <td>
                            <div style="font-size: 13px;">
                                <div>👍 {{ $review->likes_count }}</div>
                                <div style="color: var(--text-muted);">💬 {{ $review->comments_count }}</div>
                            </div>
                        </td>
                        <td>
                            @php
                                $statusColors = [
                                    'approved' => 'success',
                                    'pending' => 'warning',
                                    'rejected' => 'danger'
                                ];
                                $statusLabels = [
                                    'approved' => 'Đã duyệt',
                                    'pending' => 'Chờ duyệt',
                                    'rejected' => 'Đã từ chối'
                                ];
                            @endphp
                            <span class="badge badge-{{ $statusColors[$review->status] ?? 'secondary' }}">
                                {{ $statusLabels[$review->status] ?? $review->status }}
                            </span>
                        </td>
                        <td>
                            <div>{{ $review->created_at->format('d/m/Y') }}</div>
                            <div style="color: var(--text-muted); font-size: 12px;">{{ $review->created_at->format('H:i') }}</div>
                            <div style="color: var(--text-muted); font-size: 11px;">{{ $review->created_at->diffForHumans() }}</div>
                        </td>
                        <td>
                            <div class="action-buttons">
                                @if($review->status == 'pending')
                                    <form action="{{ route('admin.reviews.approve', $review->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn-action btn-approve">
                                            ✓ Duyệt
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.reviews.reject', $review->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn-action btn-reject">
                                            ✕ Từ chối
                                        </button>
                                    </form>
                                @elseif($review->status == 'approved')
                                    <span class="status-text status-approved">✅ Đã duyệt</span>
                                @else
                                    <span class="status-text status-rejected">❌ Đã từ chối</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 40px; color: var(--text-muted);">
                            Chưa có đánh giá nào
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top: 24px;">
        {{ $reviews->links() }}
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
    white-space: nowrap;
}

.btn-approve {
    background: #10b981;
    color: white;
}

.btn-approve:hover {
    background: #059669;
    transform: translateY(-1px);
}

.btn-reject {
    background: #ef4444;
    color: white;
}

.btn-reject:hover {
    background: #dc2626;
    transform: translateY(-1px);
}

.status-text {
    display: block;
    padding: 8px 16px;
    font-size: 13px;
    font-weight: 500;
    text-align: center;
    border-radius: 6px;
}

.status-approved {
    background: rgba(16, 185, 129, 0.2);
    color: #10b981;
}

.status-rejected {
    background: rgba(239, 68, 68, 0.2);
    color: #ef4444;
}
</style>

@endsection
