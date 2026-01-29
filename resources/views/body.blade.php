@extends('layouts.app')
@section('content')
@php
    // Use direct public assets for images (no Vite)
    $img1 = asset('img/image-1.jpg');
    $img2 = asset('img/image-2.jpg');
    $img3 = asset('img/image3.jpg');
    $img4 = asset('img/image.jpg');
@endphp

    @if(session('success'))
    <div id="successToast" style="
        position: fixed;
        top: 20px;
        right: 20px;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 16px 20px;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        z-index: 10000;
        font-size: 14px;
        min-width: 300px;
        max-width: 400px;
        animation: slideInRight 0.3s ease-out;
    ">
        <div style="display: flex; align-items: center; gap: 12px;">
            <svg width="20" height="20" fill="currentColor" viewBox="0 0 16 16" style="flex-shrink: 0;">
                <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
            </svg>
            <span style="flex: 1;">{{ session('success') }}</span>
        </div>
    </div>
    <style>
        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(100%);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        @keyframes slideOutRight {
            from {
                opacity: 1;
                transform: translateX(0);
            }
            to {
                opacity: 0;
                transform: translateX(100%);
            }
        }
    </style>
    <script>
        window.addEventListener('DOMContentLoaded', function() {
            const toast = document.getElementById('successToast');
            if (toast) {
                setTimeout(function() {
                    toast.style.animation = 'slideOutRight 0.3s ease-out';
                    setTimeout(function() {
                        toast.remove();
                    }, 300);
                }, 2000); // 2 giây
            }
        });
    </script>
    @php session()->forget('success'); @endphp
    @endif

    <!-- Banner toàn màn hình -->
    <section class="hero-banner">
        <div class="banner-slider">
            <div class="banner-slide active">
                <img src="{{ $img1 }}" alt="Banner 1">
                <div class="banner-content">
                    <h1>Nội Thất Hiện Đại Cao Cấp</h1>
                    <p>Tạo không gian sống hoàn hảo với những thiết kế độc đáo và sang trọng</p>
                    @if(!Auth::check() || Auth::user()->role !== 'admin')
                    <div class="banner-buttons">
                        <button class="btn-primary">Xem thêm</button>
                        <button class="btn-secondary">Mua ngay</button>
                    </div>
                    @endif
                </div>
            </div>
            <div class="banner-slide">
                <img src="{{ $img2 }}" alt="Banner 2">
                <div class="banner-content">
                    <h1>Phòng Ngủ Sang Trọng</h1>
                    <p>Nghỉ ngơi trong không gian ấm cúng và thoải mái nhất</p>
                    @if(!Auth::check() || Auth::user()->role !== 'admin')
                    <div class="banner-buttons">
                        <button class="btn-primary">Xem thêm</button>
                        <button class="btn-secondary">Mua ngay</button>
                    </div>
                    @endif
                </div>
            </div>
            <div class="banner-slide">
                <img src="{{ $img3 }}" alt="Banner 3">
                <div class="banner-content">
                    <h1>Phòng Bếp Tiện Nghi</h1>
                    <p>Nấu nướng trở nên dễ dàng hơn với thiết kế thông minh</p>
                    @if(!Auth::check() || Auth::user()->role !== 'admin')
                    <div class="banner-buttons">
                        <button class="btn-primary">Xem thêm</button>
                        <button class="btn-secondary">Mua ngay</button>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        <button class="banner-arrow banner-prev" onclick="changeBannerSlide(-1)">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path d="M15 18L9 12L15 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </button>
        <button class="banner-arrow banner-next" onclick="changeBannerSlide(1)">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path d="M9 6L15 12L9 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </button>
    </section>

    <!-- Sản phẩm bán chạy -->
    <section class="best-sellers">
        <div class="container">
            <h2 class="section-title">Sản Phẩm Bán Chạy</h2>
            <div class="products-slider-wrapper">
                <button class="products-arrow products-prev" onclick="changeProductSlide(-1)">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                        <path d="M15 18L9 12L15 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
                <div class="products-slider">
                    <div class="products-track wireframe-body-grid">
                        @forelse($sanphamBanChay as $product)
                        <x-product-card-wireframe :product="$product" />
                        <div class="product-card">
                            <a href="{{ route('products.show', $product->id) }}" class="product-link-card">
                                <div class="product-image">
                                    <!-- Product Badges -->
                                    <div class="product-badges">
                                        @if($product->is_new)
                                            <span class="badge badge-new">MỚI</span>
                                        @endif
                                        @if($product->isOnSale)
                                            <span class="badge badge-sale">-{{ $product->salePercentage }}%</span>
                                        @endif
                                    </div>
                                    
                                    @php
                                        $imageUrl = get_product_image_url($product->anh_sanpham, 'medium');
                                    @endphp
                                    <img src="{{ $imageUrl }}" alt="{{ $product->ten_sanpham }}" loading="lazy">
                                    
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
                            <div class="product-info">
                                <a href="{{ route('products.show', $product->id) }}" style="text-decoration: none; color: inherit;">
                                    <h3 class="product-name">{{ $product->ten_sanpham }}</h3>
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
                                
                                <!-- Product Meta -->
                                <div class="product-meta-home">
                                    <div class="meta-row">
                                        @if($product->thuong_hieu)
                                            <span class="product-brand">
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <path d="M20 7h-9"></path>
                                                    <path d="M14 17H5"></path>
                                                    <circle cx="17" cy="17" r="3"></circle>
                                                    <circle cx="7" cy="7" r="3"></circle>
                                                </svg>
                                                {{ $product->thuong_hieu }}
                                            </span>
                                        @endif
                                        @if($product->sold_count > 0)
                                            <span class="product-sold">
                                                Đã bán @if($product->sold_count > 1000){{ number_format($product->sold_count / 1000, 1) }}k @else{{ $product->sold_count }}@endif
                                            </span>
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
                        </div> --}}
                        @empty
                        <div style="width: 100%; text-align: center; padding: 40px; color: #666;">
                            <p>Chưa có sản phẩm bán chạy. Hãy thêm sản phẩm với loại "Sản phẩm bán chạy"!</p>
                        </div>
                        @endforelse
                    </div>
                </div>
                <button class="products-arrow products-next" onclick="changeProductSlide(1)">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                        <path d="M9 6L15 12L9 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
            </div>
        </div>
    </section>

    <!-- 4 Phòng -->
    <section class="room-categories">
        <div class="container">
            <h2 class="section-title">Khám Phá Theo Phòng</h2>
            <div class="rooms-grid">
                <div class="room-card">
                    <img src="{{ asset('img/image-2.jpg') }}" alt="Bedroom">
                    <div class="room-overlay">
                        <h3>Phòng Ngủ</h3>
                        <a href="#" class="room-link">Khám phá ngay →</a>
                    </div>
                </div>
                <div class="room-card">
                    <img src="{{ asset('img/image-1.jpg') }}" alt="Living Room">
                    <div class="room-overlay">
                        <h3>Phòng Khách</h3>
                        <a href="#" class="room-link">Khám phá ngay →</a>
                    </div>
                </div>
                <div class="room-card">
                    <img src="{{ asset('img/image3.jpg') }}" alt="Kitchen">
                    <div class="room-overlay">
                        <h3>Phòng Bếp</h3>
                        <a href="#" class="room-link">Khám phá ngay →</a>
                    </div>
                </div>
                <div class="room-card">
                    <img src="{{ asset('img/image.jpg') }}" alt="Office Room">
                    <div class="room-overlay">
                        <h3>Phòng Làm Việc</h3>
                        <a href="#" class="room-link">Khám phá ngay →</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Sản phẩm gợi ý -->
    <section class="suggested-products">
        <div class="container">
            <h2 class="section-title">Gợi Ý Cho Bạn</h2>
            <div class="products-grid">
                @forelse($sanphamGoiY as $product)
                <div class="product-card">
                    <a href="{{ route('products.show', $product->id) }}" class="product-link-card">
                        <div class="product-image">
                            <!-- Product Badges -->
                            <div class="product-badges">
                                @if($product->is_new)
                                    <span class="badge badge-new">MỚI</span>
                                @endif
                                @if($product->isOnSale)
                                    <span class="badge badge-sale">-{{ $product->salePercentage }}%</span>
                                @endif
                            </div>
                            
                            @php
                                $imageUrl = get_product_image_url($product->anh_sanpham, 'medium');
                            @endphp
                            <img src="{{ $imageUrl }}" alt="{{ $product->ten_sanpham }}" loading="lazy">
                            
                            <!-- Wishlist Button -->
                            <button class="btn-wishlist" onclick="event.preventDefault(); toggleWishlist({{ $product->id }});" title="Thêm vào yêu thích">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                                </svg>
                            </button>
                        </div>
                    </a>
                    <div class="product-info">
                        <a href="{{ route('products.show', $product->id) }}" style="text-decoration: none; color: inherit;">
                            <h3 class="product-name">{{ $product->ten_sanpham }}</h3>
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
                        
                        <!-- Product Meta -->
                        <div class="product-meta-home">
                            <div class="meta-row">
                                @if($product->thuong_hieu)
                                    <span class="product-brand">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M20 7h-9"></path>
                                            <path d="M14 17H5"></path>
                                            <circle cx="17" cy="17" r="3"></circle>
                                            <circle cx="7" cy="7" r="3"></circle>
                                        </svg>
                                        {{ $product->thuong_hieu }}
                                    </span>
                                @endif
                                @if($product->sold_count > 0)
                                    <span class="product-sold">
                                        Đã bán @if($product->sold_count > 1000){{ number_format($product->sold_count / 1000, 1) }}k @else{{ $product->sold_count }}@endif
                                    </span>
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
                            <button class="btn-buy-now" onclick="event.preventDefault(); buyNowProduct({{ $product->id }});">Mua ngay</button>
                        </div>
                        @endif
                    </div>
                </div>
                @empty
                <div style="width: 100%; text-align: center; padding: 40px; color: #666;">
                    <p>Chưa có sản phẩm gợi ý. Hãy thêm sản phẩm với loại "Gợi ý cho bạn"!</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <script>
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
                    window.toast.error('Có lỗi xảy ra. Vui lòng tải lại trang.');
                }
            }
        }
        
        // Wishlist functionality
        async function toggleWishlist(productId) {
            const button = event.currentTarget;
            
            // Kiểm tra xem user đã đăng nhập chưa
            @guest
                // Nếu chưa đăng nhập, hiển thị modal như khi mua hàng
                if (typeof showAuthModal === 'function') {
                    showAuthModal();
                } else {
                    window.location.href = '{{ route("login") }}';
                }
                return;
            @endguest
            
            try {
                // Gọi API để toggle wishlist
                const response = await fetch('{{ route("wishlist.toggle") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        product_id: productId
                    })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    // Toggle trạng thái button
                    button.classList.toggle('active');
                    
                    // Update wishlist counter in header
                    if (typeof window.updateWishlistCount === 'function') {
                        window.updateWishlistCount(data.count);
                    }
                    
                    // Hiển thị thông báo
                    showNotification(data.message, 'success');
                } else {
                    showNotification('Có lỗi xảy ra. Vui lòng thử lại.', 'error');
                }
            } catch (error) {
                console.error('Error toggling wishlist:', error);
                showNotification('Có lỗi xảy ra. Vui lòng thử lại.', 'error');
            }
        }
        
        // Load wishlist status khi trang load
        @auth
        document.addEventListener('DOMContentLoaded', async function() {
            try {
                const response = await fetch('{{ route("wishlist.ids") }}');
                const data = await response.json();
                
                if (data.success && data.product_ids) {
                    // Đánh dấu các sản phẩm đã có trong wishlist
                    data.product_ids.forEach(productId => {
                        const buttons = document.querySelectorAll(`.btn-wishlist[onclick*="${productId}"]`);
                        buttons.forEach(btn => btn.classList.add('active'));
                    });
                }
            } catch (error) {
                console.error('Error loading wishlist:', error);
            }
        });
        @endauth
        
        // Helper function để hiển thị notification
        function showNotification(message, type = 'success') {
            const notification = document.createElement('div');
            notification.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                padding: 15px 25px;
                background: ${type === 'success' ? '#4caf50' : '#f44336'};
                color: white;
                border-radius: 5px;
                box-shadow: 0 4px 8px rgba(0,0,0,0.2);
                z-index: 10000;
                animation: slideIn 0.3s ease-out;
            `;
            notification.textContent = message;
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.style.animation = 'slideOut 0.3s ease-out';
                setTimeout(() => notification.remove(), 300);
            }, 3000);
        }
        
        // Test if CSRF token is available
        document.addEventListener('DOMContentLoaded', function() {
            const csrfToken = document.querySelector('meta[name="csrf-token"]');
            if (!csrfToken) {
                console.error('CSRF token not found!');
            }
            
            // Test if addToCart is defined in header
            if (typeof addToCart !== 'function') {
                console.error('✗ addToCart function is NOT available');
            }

            // Force sticky header
            const header = document.querySelector('.header');
            if (header) {
                header.style.position = 'sticky';
                header.style.top = '0';
                header.style.zIndex = '9999';
                console.log('✓ Sticky header applied to body page');
            }
        });
    </script>

    <!-- Recently Viewed Products -->
    @include('partials.recently-viewed')

    <link rel="stylesheet" href="{{ asset('css/body.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ asset('css/quick-view.css') }}?v={{ time() }}">
    
    <style>
        /* Wireframe Grid for Body Page */
        .wireframe-body-grid {
            display: grid !important;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 24px;
            padding: 0 !important;
        }

        @media (max-width: 1200px) {
            .wireframe-body-grid {
                grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
                gap: 20px;
            }
        }

        @media (max-width: 768px) {
            .wireframe-body-grid {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
                gap: 16px;
            }
        }

        @media (max-width: 576px) {
            .wireframe-body-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }
        }
    </style>
    
    <!-- Quick View Modal -->
    <div id="quickViewModal" class="quick-view-modal">
        <div class="quick-view-content">
            <button class="quick-view-close" onclick="closeQuickView()">&times;</button>
            <div id="quickViewBody" class="quick-view-body">
                <div style="text-align: center; padding: 60px;">
                    <div class="spinner"></div>
                    <p>Đang tải...</p>
                </div>
            </div>
        </div>
    </div>
    
    <script src="{{ asset('js/quick-view.js') }}"></script>
    <script src="{{ asset('js/banner.js') }}"></script>
@endsection