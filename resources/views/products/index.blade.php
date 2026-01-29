@extends('layouts.main')

@section('title', 'Tất cả sản phẩm - Interior Shop')

@section('content')
<div class="products-page">
    <div class="products-container">
        <!-- SIDEBAR FILTERS -->
        @include('partials.product-sidebar')
        
        <!-- MAIN CONTENT -->
        <main class="products-main">
            <!-- BREADCRUMB -->
            <div class="breadcrumb">
                <a href="{{ url('/') }}">Trang chủ</a>
                <span class="separator">/</span>
                <span class="current">Tất cả sản phẩm</span>
            </div>
            
            <!-- TOOLBAR -->
            <div class="products-toolbar">
                <div class="toolbar-left">
                    <h1 class="page-title">Tất cả sản phẩm</h1>
                    <span class="products-count">({{ $products->total() }} sản phẩm)</span>
                </div>
                
                <div class="toolbar-right">
                    <label class="sort-label">Sắp xếp theo:</label>
                    <select id="sortSelect" onchange="changeSortAjax()" class="sort-select">
                        <option value="latest" {{ $sortBy == 'latest' ? 'selected' : '' }}>Mới nhất</option>
                        <option value="best_seller" {{ $sortBy == 'best_seller' ? 'selected' : '' }}>Bán chạy nhất</option>
                        <option value="highest_rating" {{ $sortBy == 'highest_rating' ? 'selected' : '' }}>Đánh giá cao nhất</option>
                        <option value="price_asc" {{ $sortBy == 'price_asc' ? 'selected' : '' }}>Giá: Thấp đến cao</option>
                        <option value="price_desc" {{ $sortBy == 'price_desc' ? 'selected' : '' }}>Giá: Cao đến thấp</option>
                        <option value="name_asc" {{ $sortBy == 'name_asc' ? 'selected' : '' }}>Tên: A-Z</option>
                        <option value="name_desc" {{ $sortBy == 'name_desc' ? 'selected' : '' }}>Tên: Z-A</option>
                    </select>
                </div>
            </div>
            
            <!-- PRODUCTS GRID -->
            @if($products->count() > 0)
                <div class="products-grid wireframe-products-grid-page">
                    @foreach($products as $product)
                        <x-product-card-wireframe :product="$product" />
                    @endforeach
                </div>
                
                <!-- Pagination -->
                <div class="pagination-wrapper">
                    {{ $products->links() }}
                </div>
            @else
                <div class="no-products">
                    <svg width="120" height="120" viewBox="0 0 24 24" fill="none" stroke="#ccc" stroke-width="1.5">
                        <circle cx="11" cy="11" r="8"></circle>
                        <path d="m21 21-4.35-4.35"></path>
                    </svg>
                    <h3>Không tìm thấy sản phẩm</h3>
                    <p>Hãy thử thay đổi bộ lọc hoặc tìm kiếm từ khóa khác</p>
                    <button onclick="clearFiltersAjax()" class="btn-clear-filters">Xóa bộ lọc</button>
                </div>
            @endif
        </main>
    </div>
</div>

<!-- Quick View Modal -->
<div class="quick-view-modal" id="quickViewModal">
    <div class="quick-view-content">
        <button class="quick-view-close" onclick="closeQuickView()">×</button>
        <div class="quick-view-body" id="quickViewBody">
            <!-- Content will be loaded dynamically -->
            <div style="text-align: center; padding: 60px; color: #999;">
                <p>Đang tải...</p>
            </div>
        </div>
    </div>
</div>

<!-- Comparison Floating Button -->
<button class="compare-float-btn" id="compareFloatBtn" style="display: none;" onclick="CompareManager.openComparisonModal()">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
    </svg>
    So sánh
    <span class="compare-count-badge" id="compareCountBadge">0</span>
</button>

<!-- Comparison Modal -->
<div class="comparison-modal-overlay" id="comparisonModal">
    <div class="comparison-modal">
        <div class="comparison-modal-header">
            <h2>🔄 So sánh sản phẩm</h2>
            <div>
                <button class="btn-clear-compare" onclick="CompareManager.clearCompare()">Xóa tất cả</button>
                <button class="comparison-modal-close" onclick="CompareManager.closeComparisonModal()">×</button>
            </div>
        </div>
        <div class="comparison-modal-body" id="comparisonTableContainer">
            <table class="comparison-table" id="comparisonTable">
                <tbody>
                    <!-- Dynamic content -->
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/products-list.css') }}">
<link rel="stylesheet" href="{{ asset('css/quick-view.css') }}">
<link rel="stylesheet" href="{{ asset('css/comparison.css') }}">
@endpush

@push('scripts')
<!-- AJAX Filter Script -->
<script src="{{ asset('js/products-filter.js') }}"></script>

<script>
    // Wishlist functionality (placeholder - will be implemented later)
    function toggleWishlist(productId) {
        const button = event.currentTarget;
        
        // Use the global toggleWishlist from body.blade.php if available
        if (typeof window.toggleWishlist === 'function' && window.toggleWishlist !== toggleWishlist) {
            window.toggleWishlist(productId);
        } else {
            button.classList.toggle('active');
        }
    }
    
    // Buy now function - adds to cart then redirects to checkout
    function buyNowProduct(productId) {
        // Use the global buyNow function from header
        if (typeof buyNow === 'function') {
            buyNow(productId, 1);
        } else {
            // Fallback: check authentication and show modal or redirect
            if (!window.isAuthenticated) {
                if (typeof showAuthModal === 'function') {
                    showAuthModal();
                } else {
                    window.location.href = '{{ route("login") }}';
                }
                return;
            }
            
            // If buyNow not found, use addToCart and redirect
            if (typeof addToCart === 'function') {
                addToCart(productId, 1);
                setTimeout(() => {
                    window.location.href = '{{ url("/checkout") }}';
                }, 800);
            } else {
                window.toast.error('Vui lòng thử lại sau!');
            }
        }
    }
</script>

<!-- Quick View Script -->
<script src="{{ asset('js/quick-view.js') }}"></script>

<!-- Comparison Script -->
<script src="{{ asset('js/comparison.js') }}"></script>

<style>
    /* Wireframe Grid for Products Index - FIXED SIZE like home */
    .wireframe-products-grid-page {
        display: grid !important;
        grid-template-columns: repeat(auto-fit, 320px) !important;
        gap: 24px;
        justify-content: start;
    }

    /* NO change when sidebar expands - cards stay same size */
    body:has(.sidebar:hover:not(.sidebar-locked)) .wireframe-products-grid-page,
    body:has(.sidebar.sidebar-locked) .wireframe-products-grid-page {
        grid-template-columns: repeat(auto-fit, 320px) !important;
        gap: 24px;
    }

    @media (max-width: 1400px) {
        .wireframe-products-grid-page {
            grid-template-columns: repeat(auto-fit, 300px) !important;
            gap: 20px;
        }
        
        body:has(.sidebar:hover:not(.sidebar-locked)) .wireframe-products-grid-page,
        body:has(.sidebar.sidebar-locked) .wireframe-products-grid-page {
            grid-template-columns: repeat(auto-fit, 300px) !important;
        }
    }

    @media (max-width: 1200px) {
        .wireframe-products-grid-page {
            grid-template-columns: repeat(auto-fit, 280px) !important;
            gap: 18px;
        }
    }

    @media (max-width: 768px) {
        .wireframe-products-grid-page {
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)) !important;
            gap: 16px;
        }
    }

    @media (max-width: 576px) {
        .wireframe-products-grid-page {
            grid-template-columns: 1fr !important;
            gap: 16px;
        }
    }
</style>

<script>
    // Initialize Comparison on page load
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof CompareManager !== 'undefined') {
            CompareManager.init();
        }
    });
</script>

<!-- Recently Viewed Products -->
@include('partials.recently-viewed')
@endpush
