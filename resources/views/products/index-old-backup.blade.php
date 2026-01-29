<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Tất cả sản phẩm - Interior Shop</title>
    <link rel="icon" type="image/png" href="{{ asset('img/logoweb011.png') }}">
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/products-list.css') }}">
    <link rel="stylesheet" href="{{ asset('css/quick-view.css') }}">
    <link rel="stylesheet" href="{{ asset('css/comparison.css') }}">
    <style>
        /* Force sticky header */
        .header {
            position: sticky !important;
            top: 0 !important;
            z-index: 9999 !important;
        }
    </style>
</head>
<body>
    @include('header')
    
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
                    <div class="products-grid">
                        @foreach($products as $product)
                            <div class="product-card">
                                <a href="{{ route('products.show', $product->id) }}" class="product-link">
                                    <div class="product-image-wrapper">
                                        <!-- Product Badges -->
                                        <div class="product-badges">
                                            @if($product->is_new)
                                                <span class="badge badge-new">MỚI</span>
                                            @endif
                                            @if($product->isOnSale)
                                                <span class="badge badge-sale">-{{ $product->salePercentage }}%</span>
                                            @endif
                                        </div>

                                        <!-- Compare Checkbox -->
                                        <div class="compare-checkbox-wrapper">
                                            <label class="compare-checkbox">
                                                <input type="checkbox" class="compare-checkbox-input" data-product-id="{{ $product->id }}">
                                                <span>So sánh</span>
                                            </label>
                                        </div>
                                        
                                        @if($product->anh_sanpham)
                                            <img src="{{ get_product_image_url($product->anh_sanpham, 'medium') }}" alt="{{ $product->ten_sanpham }}" class="product-image">
                                        @else
                                            <img src="{{ asset('img/image-1.jpg') }}" alt="{{ $product->ten_sanpham }}" class="product-image">
                                        @endif
                                        
                                        <!-- Wishlist Button -->
                                        <button class="btn-wishlist" onclick="event.preventDefault(); toggleWishlist({{ $product->id }});" title="Thêm vào yêu thích">
                                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                                            </svg>
                                        </button>

                                        <!-- Quick View Button -->
                                        <button class="btn-quick-view" onclick="event.preventDefault(); openQuickView({{ $product->id }});" title="Xem nhanh">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            </svg>
                                            Xem nhanh
                                        </button>
                                    </div>
                                </a>
                                
                                <div class="product-details">
                                    <a href="{{ route('products.show', $product->id) }}" class="product-name">
                                        {{ $product->ten_sanpham }}
                                    </a>
                                    
                                    <!-- Product Specs -->
                                    @if($product->loai_sanpham || $product->kich_thuoc || $product->chat_lieu)
                                    <div class="product-specs">
                                        @if($product->loai_sanpham)
                                            <span class="spec-item">
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                                                </svg>
                                                {{ $product->loai_sanpham }}
                                            </span>
                                        @endif
                                        @if($product->kich_thuoc)
                                            <span class="spec-item">
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                                    <line x1="3" y1="9" x2="21" y2="9"></line>
                                                    <line x1="9" y1="21" x2="9" y2="9"></line>
                                                </svg>
                                                {{ $product->kich_thuoc }}
                                            </span>
                                        @endif
                                        @if($product->chat_lieu)
                                            <span class="spec-item">
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"></path>
                                                </svg>
                                                {{ $product->chat_lieu }}
                                            </span>
                                        @endif
                                    </div>
                                    @endif
                                    
                                    <!-- Rating Display -->
                                    @if($product->rating_count > 0)
                                        <div class="product-rating">
                                            <div class="stars">
                                                @for($i = 1; $i <= 5; $i++)
                                                    @if($i <= floor($product->rating_avg))
                                                        <span class="star filled">★</span>
                                                    @elseif($i - 0.5 <= $product->rating_avg)
                                                        <span class="star half">★</span>
                                                    @else
                                                        <span class="star empty">☆</span>
                                                    @endif
                                                @endfor
                                            </div>
                                            <span class="rating-text">{{ number_format($product->rating_avg, 1) }}</span>
                                            <span class="rating-count">({{ $product->rating_count }})</span>
                                        </div>
                                    @endif
                                    
                                    <div class="product-price-row">
                                        <div class="price-container">
                                            <span class="product-price">{{ number_format($product->gia, 0, ',', '.') }}₫</span>
                                            @if($product->isOnSale)
                                                <span class="product-price-old">{{ number_format($product->gia_goc, 0, ',', '.') }}₫</span>
                                            @endif
                                        </div>
                                    </div>
                                    
                                    <div class="product-meta">
                                        <div class="meta-row">
                                            <span class="product-brand">
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <path d="M20 7h-9"></path>
                                                    <path d="M14 17H5"></path>
                                                    <circle cx="17" cy="17" r="3"></circle>
                                                    <circle cx="7" cy="7" r="3"></circle>
                                                </svg>
                                                {{ $product->thuong_hieu }}
                                            </span>
                                            @if($product->sold_count > 0)
                                                <span class="product-sold">Đã bán {{ $product->sold_count > 1000 ? number_format($product->sold_count / 1000, 1) . 'k' : $product->sold_count }}</span>
                                            @endif
                                        </div>
                                        
                                        <div class="meta-row features-row">
                                            @if($product->free_ship)
                                                <span class="feature-badge free-ship-badge">
                                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor">
                                                        <path d="M1 6v16l7-4 8 4 7-4V2l-7 4-8-4-7 4zm7 10l-6 3V7l6-3v12z"/>
                                                    </svg>
                                                    Miễn phí ship
                                                </span>
                                            @endif
                                            
                                            <!-- Warranty/Return Badge -->
                                            <span class="feature-badge warranty-badge" title="Đổi trả trong 7 ngày">
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                                                    <path d="M9 12l2 2 4-4"></path>
                                                </svg>
                                                Đổi trả 7 ngày
                                            </span>
                                            
                                            <!-- Authentic Badge -->
                                            <span class="feature-badge authentic-badge" title="Hàng chính hãng">
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                                                </svg>
                                                Chính hãng
                                            </span>
                                        </div>
                                        
                                        <div class="meta-row stock-row">
                                            @if($product->so_luong == 0)
                                                <span class="product-stock out-of-stock">⚠️ Hết hàng</span>
                                            @elseif($product->so_luong <= 5)
                                                <span class="product-stock low-stock">⚡ Chỉ còn {{ $product->so_luong }}</span>
                                            @else
                                                <span class="product-stock in-stock">
                                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                        <polyline points="20 6 9 17 4 12"></polyline>
                                                    </svg>
                                                    Còn hàng
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    
                                    @if(!Auth::check() || Auth::user()->role !== 'admin')
                                    <div class="product-actions">
                                        @if($product->so_luong > 0)
                                            <button class="btn-add-cart" onclick="event.preventDefault(); addToCart({{ $product->id }}, 1);">
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <circle cx="9" cy="21" r="1"></circle>
                                                    <circle cx="20" cy="21" r="1"></circle>
                                                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                                                </svg>
                                                Thêm vào giỏ
                                            </button>
                                            <button class="btn-buy-now" onclick="event.preventDefault(); buyNowProduct({{ $product->id }});">Mua ngay</button>
                                        @else
                                            <button class="btn-out-of-stock" disabled>
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <circle cx="12" cy="12" r="10"></circle>
                                                    <line x1="15" y1="9" x2="9" y2="15"></line>
                                                    <line x1="9" y1="9" x2="15" y2="15"></line>
                                                </svg>
                                                Hết hàng
                                            </button>
                                        @endif
                                    </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    <!-- PAGINATION -->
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

    <!-- Quick View Script -->
    <script src="{{ asset('js/quick-view.js') }}"></script>

    <!-- Comparison Script -->
    <script src="{{ asset('js/comparison.js') }}"></script>
    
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
    @include('footer')
</body>
</html>