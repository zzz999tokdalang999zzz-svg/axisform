<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $product->ten_sanpham }} - Interior Shop</title>
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/product-detail.css') }}">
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
    
    <!-- Breadcrumb -->
    <div style="max-width: 1400px; margin: 0 auto; padding: 100px 20px 20px;">
        <nav style="font-size: 14px; color: #565959;">
            <a href="/" style="color: #007185; text-decoration: none;">Trang chủ</a>
            <span style="margin: 0 8px;">/</span>
            <a href="{{ route('products.index', ['category' => $product->loai_sanpham]) }}" style="color: #007185; text-decoration: none;">{{ $product->loai_sanpham }}</a>
            <span style="margin: 0 8px;">/</span>
            <span style="color: #0F1111;">{{ $product->ten_sanpham }}</span>
        </nav>
    </div>
    
    <div class="product-detail-page">
        <div class="product-detail-container">
            <!-- Product Main Section - 2 Columns -->
            <div class="product-main-grid">
                <!-- LEFT: Product Images Gallery with Thumbnails -->
                <div class="product-images-section">
                    <!-- Main Image with Zoom -->
                    <div class="main-image-wrapper" id="imageZoomContainer" style="position: relative; margin-bottom: 15px; overflow: hidden;">
                        <img src="{{ get_product_image_url($product->anh_sanpham, 'large') }}" 
                             alt="{{ $product->ten_sanpham }}" 
                             id="mainProductImage" 
                             class="main-product-image"
                             style="width: 100%; border-radius: 8px; border: 1px solid #e0e0e0; cursor: zoom-in; transition: transform 0.3s;"
                             onclick="openImageLightbox()">
                        
                        <!-- Zoom Icon -->
                        <div style="position: absolute; bottom: 12px; right: 12px; background: rgba(255,255,255,0.9); padding: 8px 12px; border-radius: 6px; font-size: 12px; color: #565959; display: flex; align-items: center; gap: 6px; pointer-events: none;">
                            <svg width="14" height="14" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
                            </svg>
                            Click to enlarge
                        </div>
                        
                        <!-- Zoom Lens (appears on hover) -->
                        <div id="zoomLens" style="position: absolute; border: 2px solid #007185; background: rgba(255,255,255,0.3); pointer-events: none; display: none; width: 150px; height: 150px;"></div>
                    </div>
                    
                    <!-- Zoomed Image Preview (appears on hover) -->
                    <div id="zoomResult" style="position: absolute; left: 105%; top: 0; width: 500px; height: 500px; border: 1px solid #ddd; background: white; display: none; z-index: 100; box-shadow: 0 4px 20px rgba(0,0,0,0.15); border-radius: 8px; overflow: hidden;"></div>
                    
                    <!-- Thumbnail Images -->
                    <div style="display: flex; gap: 10px; overflow-x: auto;">
                        <img src="{{ get_product_image_url($product->anh_sanpham, 'thumbnail') }}" 
                             alt="Ảnh 1"
                             class="thumbnail-image active-thumb"
                             style="width: 60px; height: 60px; object-fit: cover; border-radius: 6px; border: 2px solid #007185; cursor: pointer; flex-shrink: 0;">
                        <!-- Placeholder thumbnails - có thể thêm nhiều ảnh sau -->
                        @for($i = 2; $i <= 4; $i++)
                            <div style="width: 60px; height: 60px; background: #f5f5f5; border-radius: 6px; border: 2px solid #e0e0e0; display: flex; align-items: center; justify-content: center; color: #999; font-size: 12px; cursor: not-allowed; flex-shrink: 0;">
                                <svg width="24" height="24" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M4.502 9a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3z"/>
                                    <path d="M14.002 13a2 2 0 0 1-2 2h-10a2 2 0 0 1-2-2V5A2 2 0 0 1 2 3a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v8a2 2 0 0 1-1.998 2zM14 2H4a1 1 0 0 0-1 1h9.002a2 2 0 0 1 2 2v7A1 1 0 0 0 15 11V3a1 1 0 0 0-1-1zM2.002 4a1 1 0 0 0-1 1v8l2.646-2.354a.5.5 0 0 1 .63-.062l2.66 1.773 3.71-3.71a.5.5 0 0 1 .577-.094l1.777 1.947V5a1 1 0 0 0-1-1h-10z"/>
                                </svg>
                            </div>
                        @endfor
                    </div>
                </div>
                
                <!-- RIGHT: Product Info -->
                <div class="product-info-section">
                    <!-- Product Title - Amazon Style -->
                    <h1 style="font-size: 24px; line-height: 32px; font-weight: 400; color: #0F1111; margin: 0 0 8px 0;">
                        {{ $product->ten_sanpham }}
                    </h1>
                    
                    <!-- Badges -->
                    <div style="display: flex; gap: 8px; margin-bottom: 12px; flex-wrap: wrap;">
                        @if($product->is_new)
                            <span style="background: #FF9800; color: white; padding: 4px 12px; border-radius: 4px; font-size: 12px; font-weight: 600;">MỚI</span>
                        @endif
                        @if($product->free_ship)
                            <span style="background: #4CAF50; color: white; padding: 4px 12px; border-radius: 4px; font-size: 12px; font-weight: 600;">MIỄN PHÍ VẬN CHUYỂN</span>
                        @endif
                        @if($product->gia_goc && $product->gia_goc > $product->gia)
                            <span style="background: #CC0C39; color: white; padding: 4px 12px; border-radius: 4px; font-size: 12px; font-weight: 600;">
                                Limited time deal
                            </span>
                        @endif
                    </div>

                    <!-- Rating & Reviews - Amazon Style with Popup -->
                    <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 8px;">
                        @if($product->rating_count > 0)
                            <div style="display: flex; align-items: center; gap: 6px; position: relative;" class="rating-container" id="rating-hover-trigger">
                                <span style="font-size: 14px; color: #0F1111; font-weight: 400;">{{ number_format($product->rating_avg, 1) }}</span>
                                <div style="color: #ffa41c; font-size: 18px; letter-spacing: 2px; line-height: 1; cursor: pointer;" title="{{ number_format($product->rating_avg, 1) }} out of 5 stars">
                                    @php $avgRating = round($product->rating_avg * 2) / 2; @endphp
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= floor($avgRating))
                                            ★
                                        @elseif($i == ceil($avgRating) && $avgRating - floor($avgRating) >= 0.5)
                                            ★
                                        @else
                                            ☆
                                        @endif
                                    @endfor
                                </div>
                                
                                <!-- Simple Tooltip -->
                                <div class="rating-tooltip" style="position: absolute; top: -35px; left: 50%; transform: translateX(-50%); background: #232F3E; color: white; padding: 6px 12px; border-radius: 4px; font-size: 11px; white-space: nowrap; opacity: 0; pointer-events: none; transition: opacity 0.3s; z-index: 100;">
                                    {{ number_format($product->rating_avg, 1) }} out of 5 stars
                                    <div style="position: absolute; bottom: -4px; left: 50%; transform: translateX(-50%); width: 0; height: 0; border-left: 4px solid transparent; border-right: 4px solid transparent; border-top: 4px solid #232F3E;"></div>
                                </div>
                                
                                <!-- Rating Popup - Amazon Style -->
                                <div class="rating-popup" id="rating-popup" style="position: absolute; top: 100%; left: 0; margin-top: 10px; background: white; border: 1px solid #bbb; border-radius: 8px; padding: 20px; width: 400px; box-shadow: 0 4px 16px rgba(0,0,0,0.2); opacity: 0; pointer-events: none; transition: opacity 0.3s, transform 0.3s; transform: translateY(-10px); z-index: 1000;">
                                    <!-- Arrow -->
                                    <div style="position: absolute; top: -8px; left: 30px; width: 0; height: 0; border-left: 8px solid transparent; border-right: 8px solid transparent; border-bottom: 8px solid #bbb;"></div>
                                    <div style="position: absolute; top: -7px; left: 30px; width: 0; height: 0; border-left: 8px solid transparent; border-right: 8px solid transparent; border-bottom: 8px solid white;"></div>
                                    
                                    <!-- Popup Content -->
                                    <div style="margin-bottom: 16px;">
                                        <div style="font-size: 16px; font-weight: 700; color: #0F1111; margin-bottom: 8px;">
                                            Customer reviews
                                        </div>
                                        
                                        <!-- Overall Rating -->
                                        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 12px;">
                                            <div style="color: #ffa41c; font-size: 20px; letter-spacing: 2px; line-height: 1;">
                                                @for($i = 1; $i <= 5; $i++)
                                                    @if($i <= floor($avgRating))
                                                        ★
                                                    @elseif($i == ceil($avgRating) && $avgRating - floor($avgRating) >= 0.5)
                                                        ★
                                                    @else
                                                        ☆
                                                    @endif
                                                @endfor
                                            </div>
                                            <span style="font-size: 14px; color: #0F1111; font-weight: 600;">
                                                {{ number_format($product->rating_avg, 1) }} out of 5
                                            </span>
                                        </div>
                                        
                                        <div style="font-size: 13px; color: #565959; margin-bottom: 16px;">
                                            {{ number_format($product->rating_count) }} global ratings
                                        </div>
                                        
                                        <!-- Rating Bars -->
                                        @php
                                            // Calculate rating distribution
                                            $ratingCounts = [];
                                            $totalRatings = $product->rating_count;
                                            
                                            // Mock distribution based on average (you can get real data from reviews)
                                            if($reviews && $reviews->count() > 0) {
                                                for($star = 5; $star >= 1; $star--) {
                                                    $ratingCounts[$star] = $reviews->where('rating', $star)->count();
                                                }
                                            } else {
                                                // Mock distribution if no reviews yet
                                                $ratingCounts = [
                                                    5 => round($totalRatings * 0.78),
                                                    4 => round($totalRatings * 0.11),
                                                    3 => round($totalRatings * 0.05),
                                                    2 => round($totalRatings * 0.02),
                                                    1 => round($totalRatings * 0.04),
                                                ];
                                            }
                                        @endphp
                                        
                                        @foreach([5,4,3,2,1] as $star)
                                            <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 5px;">
                                                <a href="#reviews-section" style="font-size: 13px; color: #007185; text-decoration: none; width: 50px; text-align: right; transition: color 0.2s;" onmouseover="this.style.color='#C7511F'" onmouseout="this.style.color='#007185'">
                                                    {{ $star }} star
                                                </a>
                                                <div style="flex: 1; height: 20px; background: #e0e0e0; border-radius: 4px; overflow: hidden; position: relative;">
                                                    @php
                                                        $percentage = $totalRatings > 0 ? ($ratingCounts[$star] / $totalRatings * 100) : 0;
                                                    @endphp
                                                    <div style="height: 100%; background: linear-gradient(to right, #f99b0c, #ffa724); width: {{ $percentage }}%;"></div>
                                                </div>
                                                <span style="font-size: 13px; color: #007185; width: 35px;">
                                                    {{ number_format($percentage, 0) }}%
                                                </span>
                                            </div>
                                        @endforeach
                                    </div>
                                    
                                    <!-- See customer reviews link -->
                                    <div style="border-top: 1px solid #e0e0e0; padding-top: 12px;">
                                        <a href="#reviews-section" style="color: #007185; text-decoration: none; font-size: 13px; display: inline-flex; align-items: center; gap: 4px;" onmouseover="this.style.color='#C7511F'; this.style.textDecoration='underline'" onmouseout="this.style.color='#007185'; this.style.textDecoration='none'">
                                            See customer reviews
                                            <svg width="10" height="10" fill="currentColor" viewBox="0 0 16 16">
                                                <path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708z"/>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            
                            <a href="#reviews-section" style="color: #007185; text-decoration: none; font-size: 14px;">
                                {{ number_format($product->rating_count) }} ratings
                            </a>
                        @else
                            <span style="font-size: 14px; color: #565959;">No ratings yet</span>
                        @endif
                        
                        @if($product->sold_count > 0)
                            <span style="color: #e0e0e0; font-size: 18px;">|</span>
                            <span style="font-size: 14px; color: #565959;">
                                <strong style="color: #0F1111;">{{ number_format($product->sold_count) }}+</strong> bought in past month
                            </span>
                        @endif
                    </div>
                    
                    <div style="border-top: 1px solid #e0e0e0; padding-top: 12px; margin-bottom: 12px;"></div>
                    
                    <!-- Price - Amazon Style -->
                    <div style="margin-bottom: 16px;">
                        @if($product->gia_goc && $product->gia_goc > $product->gia)
                            <!-- Limited Time Deal Badge -->
                            <div style="background: #CC0C39; color: white; padding: 2px 6px; border-radius: 3px; font-size: 11px; font-weight: 600; display: inline-block; margin-bottom: 6px;">
                                -{{ round((($product->gia_goc - $product->gia) / $product->gia_goc) * 100) }}%
                            </div>
                        @endif
                        
                        <div style="display: flex; align-items: baseline; gap: 12px; flex-wrap: wrap;">
                            <div style="display: flex; align-items: baseline; gap: 4px;">
                                <span style="font-size: 13px; color: #565959; position: relative; top: -2px;">₫</span>
                                <span style="font-size: 28px; line-height: 1; color: #B12704; font-weight: 400;">
                                    {{ number_format($product->gia, 0, ',', '.') }}
                                </span>
                            </div>
                            
                            @if($product->gia_goc && $product->gia_goc > $product->gia)
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <span style="font-size: 13px; color: #565959;">List Price:</span>
                                    <span style="font-size: 13px; color: #565959; text-decoration: line-through;">
                                        ₫{{ number_format($product->gia_goc, 0, ',', '.') }}
                                    </span>
                                </div>
                            @endif
                        </div>
                        
                        @if($product->free_ship)
                            <div style="margin-top: 8px; font-size: 14px;">
                                <span style="color: #007600; font-weight: 500;">FREE delivery</span>
                                <span style="color: #565959;"> for orders over ₫500,000</span>
                            </div>
                        @endif
                    </div>
                    
                    <!-- Product Details -->
                    <div class="product-details-info">
                        @if($product->mo_ta)
                            <div class="detail-item" style="margin-bottom: 15px;">
                                <strong>Mô tả:</strong>
                                <p style="margin-top: 8px; line-height: 1.6; color: #565959;">{{ $product->mo_ta }}</p>
                            </div>
                        @endif
                        
                        <div class="detail-item">
                            <strong>Kích thước:</strong> {{ $product->kich_thuoc ?? 'Dài 180cm x Rộng 85cm x Cao 78cm' }}
                        </div>
                        <div class="detail-item">
                            <strong>Chất liệu:</strong> {{ $product->chat_lieu ?? 'Gỗ cao su tự nhiên' }}
                        </div>
                        <div class="detail-item">
                            <strong>Tình trạng:</strong> 
                            @if($product->so_luong > 0)
                                <span style="color: #4CAF50; font-weight: 600;">Còn {{ $product->so_luong }} sản phẩm</span>
                            @else
                                <span style="color: #f44336; font-weight: 600;">Hết hàng</span>
                            @endif
                        </div>
                    </div>
                    
                    <!-- Quantity Selector -->
                    <div class="quantity-section">
                        <button class="qty-btn" id="qtyDecrease">-</button>
                        <input type="number" id="productQuantity" value="1" min="1" max="{{ $product->so_luong }}" readonly>
                        <button class="qty-btn" id="qtyIncrease">+</button>
                    </div>
                    
                    @if(!Auth::check() || Auth::user()->role !== 'admin')
                    <!-- CTA Buttons -->
                    <div class="product-cta-section">
                        <button class="btn-cta btn-add-to-cart-blue" onclick="addToCart({{ $product->id }}, document.getElementById('productQuantity').value)">
                            THÊM VÀO GIỎ
                        </button>
                        <button class="btn-cta btn-buy-now-orange" onclick="buyNow({{ $product->id }})">
                            MUA NGAY
                        </button>
                    </div>
                    @endif
                    
                    <!-- Wishlist Button -->
                    <div style="margin-top: 15px;">
                        <button class="btn-wishlist-detail {{ auth()->check() && auth()->user()->wishlists()->where('product_id', $product->id)->exists() ? 'active' : '' }}" 
                                onclick="toggleWishlistDetail({{ $product->id }})" 
                                id="wishlist-btn-{{ $product->id }}"
                                style="width: 100%; padding: 12px; border: 2px solid #ff4757; background: {{ auth()->check() && auth()->user()->wishlists()->where('product_id', $product->id)->exists() ? '#ff4757' : 'white' }}; color: {{ auth()->check() && auth()->user()->wishlists()->where('product_id', $product->id)->exists() ? 'white' : '#ff4757' }}; border-radius: 8px; cursor: pointer; font-size: 14px; font-weight: 600; display: flex; align-items: center; justify-content: center; gap: 8px; transition: all 0.3s;">
                            <svg width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M8 1.314C12.438-3.248 23.534 4.735 8 15-7.534 4.736 3.562-3.248 8 1.314z"/>
                            </svg>
                            <span id="wishlist-text-{{ $product->id }}">
                                {{ auth()->check() && auth()->user()->wishlists()->where('product_id', $product->id)->exists() ? 'Đã thêm vào yêu thích' : 'Thêm vào danh sách yêu thích' }}
                            </span>
                        </button>
                    </div>
                    
                    <!-- Share Product -->
                    <div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid #e0e0e0;">
                        <div style="font-size: 14px; color: #0F1111; font-weight: 600; margin-bottom: 10px;">Chia sẻ sản phẩm:</div>
                        <div style="display: flex; gap: 10px;">
                            <button onclick="shareOnFacebook()" style="flex: 1; padding: 10px; background: #1877f2; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 14px; font-weight: 500; display: flex; align-items: center; justify-content: center; gap: 6px; transition: all 0.3s;">
                                <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951z"/>
                                </svg>
                                Facebook
                            </button>
                            <button onclick="shareOnTwitter()" style="flex: 1; padding: 10px; background: #1DA1F2; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 14px; font-weight: 500; display: flex; align-items: center; justify-content: center; gap: 6px; transition: all 0.3s;">
                                <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M5.026 15c6.038 0 9.341-5.003 9.341-9.334 0-.14 0-.282-.006-.422A6.685 6.685 0 0 0 16 3.542a6.658 6.658 0 0 1-1.889.518 3.301 3.301 0 0 0 1.447-1.817 6.533 6.533 0 0 1-2.087.793A3.286 3.286 0 0 0 7.875 6.03a9.325 9.325 0 0 1-6.767-3.429 3.289 3.289 0 0 0 1.018 4.382A3.323 3.323 0 0 1 .64 6.575v.045a3.288 3.288 0 0 0 2.632 3.218 3.203 3.203 0 0 1-.865.115 3.23 3.23 0 0 1-.614-.057 3.283 3.283 0 0 0 3.067 2.277A6.588 6.588 0 0 1 .78 13.58a6.32 6.32 0 0 1-.78-.045A9.344 9.344 0 0 0 5.026 15z"/>
                                </svg>
                                Twitter
                            </button>
                            <button onclick="copyProductLink()" style="flex: 1; padding: 10px; background: #666; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 14px; font-weight: 500; display: flex; align-items: center; justify-content: center; gap: 6px; transition: all 0.3s;">
                                <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M13.854 3.646a.5.5 0 0 1 0 .708l-7 7a.5.5 0 0 1-.708 0l-3.5-3.5a.5.5 0 1 1 .708-.708L6.5 10.293l6.646-6.647a.5.5 0 0 1 .708 0z"/>
                                    <path d="M4 1.5H3a2 2 0 0 0-2 2V14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V3.5a2 2 0 0 0-2-2h-1v1h1a1 1 0 0 1 1 1V14a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V3.5a1 1 0 0 1 1-1h1v-1z"/>
                                </svg>
                                Copy Link
                            </button>
                        </div>
                    </div>
                    
                    <!-- Shipping Info -->
                    <div class="shipping-info">
                        <div class="shipping-item">
                            <span class="check-icon">✓</span>
                            <span>Miễn phí giao hàng & lắp đặt tại <strong>tất cả quận huyện thuộc TP.HCM, Hà Nội, Khu đô thị Ecopark, Biên Hòa</strong> và một số quận thuộc Bình Dương (*)</span>
                        </div>
                        <div class="shipping-item">
                            <span class="check-icon">✓</span>
                            <span>Miễn phí 1 đổi 1 - Bảo hành 5 năm - Bảo trì trọn đời (**)</span>
                        </div>
                        <div class="shipping-note">
                            <p>(*) Không áp dụng cho danh mục Đồ Trang Trí</p>
                            <p>(**) Không áp dụng cho các sản phẩm Clearance. Chi bảo hành 01 năm cho khung ghế, màm và cần đối với Ghế Văn Phòng</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Thông số kỹ thuật -->
            <div class="detail-section specs-section" style="background: white; border: 1px solid #e0e0e0; border-left: none; border-radius: 8px; padding: 24px;">
                <h2 style="font-size: 18px; font-weight: 700; color: #0F1111; margin: 0 0 20px 0; padding-bottom: 12px; border-bottom: 1px solid #e7e7e7;">
                    Thông tin sản phẩm
                </h2>
                <table style="width: 100%; border-collapse: collapse;">
                    <tbody>
                        <tr style="border-bottom: 1px solid #e7e7e7;">
                            <td style="padding: 12px 16px; font-size: 14px; color: #0F1111; font-weight: 600; width: 200px; background: #f7f8fa;">Loại sản phẩm</td>
                            <td style="padding: 12px 16px; font-size: 14px; color: #565959;">{{ $product->loai_sanpham }}</td>
                        </tr>
                        <tr style="border-bottom: 1px solid #e7e7e7;">
                            <td style="padding: 12px 16px; font-size: 14px; color: #0F1111; font-weight: 600; background: #f7f8fa;">Thương hiệu</td>
                            <td style="padding: 12px 16px; font-size: 14px; color: #565959;">{{ $product->thuong_hieu }}</td>
                        </tr>
                        <tr style="border-bottom: 1px solid #e7e7e7;">
                            <td style="padding: 12px 16px; font-size: 14px; color: #0F1111; font-weight: 600; background: #f7f8fa;">Kích thước</td>
                            <td style="padding: 12px 16px; font-size: 14px; color: #565959;">{{ $product->kich_thuoc ?? 'Liên hệ' }}</td>
                        </tr>
                        <tr style="border-bottom: 1px solid #e7e7e7;">
                            <td style="padding: 12px 16px; font-size: 14px; color: #0F1111; font-weight: 600; background: #f7f8fa;">Chất liệu</td>
                            <td style="padding: 12px 16px; font-size: 14px; color: #565959;">{{ $product->chat_lieu ?? 'Liên hệ' }}</td>
                        </tr>
                        <tr style="border-bottom: 1px solid #e7e7e7;">
                            <td style="padding: 12px 16px; font-size: 14px; color: #0F1111; font-weight: 600; background: #f7f8fa;">Bảo hành</td>
                            <td style="padding: 12px 16px; font-size: 14px; color: #565959;">12 tháng</td>
                        </tr>
                        <tr>
                            <td style="padding: 12px 16px; font-size: 14px; color: #0F1111; font-weight: 600; background: #f7f8fa;">Xuất xứ</td>
                            <td style="padding: 12px 16px; font-size: 14px; color: #565959;">Việt Nam</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <!-- Sản phẩm liên quan (Grid 2x2) -->
            <div class="detail-section related-section" style="background: white; border: 1px solid #e0e0e0; border-left: none; border-radius: 8px; padding: 24px;">
                <h2 style="font-size: 18px; font-weight: 700; color: #0F1111; margin: 0 0 20px 0; padding-bottom: 12px; border-bottom: 1px solid #e7e7e7;">
                    Sản phẩm liên quan
                </h2>
                <div class="related-products-grid-2x2">
                    @php
                        $relatedProducts = App\Models\Product::where('loai_sanpham', $product->loai_sanpham)
                            ->where('id', '!=', $product->id)
                            ->limit(4)
                            ->get();
                    @endphp
                    
                    @forelse($relatedProducts as $relatedProduct)
                        <a href="{{ route('products.show', $relatedProduct->id) }}" class="related-product-card">
                            <div class="related-product-image">
                                <img src="{{ asset('img/products/' . $relatedProduct->anh_sanpham) }}" alt="{{ $relatedProduct->ten_sanpham }}">
                            </div>
                            <div class="related-product-info">
                                <h3 class="related-product-name">{{ $relatedProduct->ten_sanpham }}</h3>
                                <p class="related-product-price">{{ number_format($relatedProduct->gia, 0, ',', '.') }}₫</p>
                            </div>
                        </a>
                    @empty
                        <p style="grid-column: 1 / -1; text-align: center; color: #666; padding: 40px;">Không có sản phẩm liên quan</p>
                    @endforelse
                </div>
            </div>

            <!-- REVIEWS SECTION - Amazon Style -->
            <div id="reviews-section" style="background: white; border: 1px solid #e0e0e0; border-radius: 8px; padding: 24px; margin-top: 40px;">
                <h2 style="font-size: 24px; font-weight: 700; color: #0F1111; margin-bottom: 20px;">
                    Customer reviews
                </h2>
                
                @if($reviews->total() > 0)
                    <!-- Rating Summary - Amazon Style -->
                    <div style="display: flex; gap: 40px; margin-bottom: 30px; padding-bottom: 24px; border-bottom: 1px solid #e7e7e7;">
                        <!-- Overall Rating - LEFT -->
                        <div style="min-width: 200px;">
                            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 6px;">
                                <span style="font-size: 48px; font-weight: 700; color: #0F1111; line-height: 1;">
                                    {{ number_format($reviews->avg('rating'), 1) }}
                                </span>
                                <div>
                                    <div style="color: #ffa41c; font-size: 20px; letter-spacing: 2px; line-height: 1; margin-bottom: 4px;">
                                        @php $avgRating = round($reviews->avg('rating') * 2) / 2; @endphp
                                        @for($i = 1; $i <= 5; $i++)
                                            @if($i <= floor($avgRating))
                                                ★
                                            @elseif($i == ceil($avgRating) && $avgRating - floor($avgRating) >= 0.5)
                                                ★
                                            @else
                                                ☆
                                            @endif
                                        @endfor
                                    </div>
                                    <div style="font-size: 12px; color: #007185;">
                                        {{ number_format($reviews->total()) }} ratings
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Rating Bars - RIGHT -->
                        <div style="flex: 1; max-width: 500px;">
                            @php
                                $ratingCounts = [
                                    5 => $reviews->where('rating', 5)->count(),
                                    4 => $reviews->where('rating', 4)->count(),
                                    3 => $reviews->where('rating', 3)->count(),
                                    2 => $reviews->where('rating', 2)->count(),
                                    1 => $reviews->where('rating', 1)->count(),
                                ];
                                $totalReviews = $reviews->total();
                            @endphp
                            
                            @foreach([5,4,3,2,1] as $star)
                                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 6px;">
                                    <a href="?sort=latest&filter={{ $star }}" style="font-size: 14px; color: #007185; text-decoration: none; width: 60px; text-align: right; white-space: nowrap; transition: color 0.2s;" onmouseover="this.style.color='#C7511F'; this.style.textDecoration='underline'" onmouseout="this.style.color='#007185'; this.style.textDecoration='none'">
                                        {{ $star }} star
                                    </a>
                                    <div style="flex: 1; height: 22px; background: #e0e0e0; border-radius: 4px; overflow: hidden; position: relative; cursor: pointer;" onclick="window.location.href='?sort=latest&filter={{ $star }}'">
                                        <div style="height: 100%; background: linear-gradient(to right, #f99b0c, #ffa724); width: {{ $totalReviews > 0 ? ($ratingCounts[$star] / $totalReviews * 100) : 0 }}%; transition: width 0.3s;"></div>
                                    </div>
                                    <span style="font-size: 14px; color: #007185; width: 45px; text-align: left;">
                                        {{ number_format($totalReviews > 0 ? ($ratingCounts[$star] / $totalReviews * 100) : 0, 0) }}%
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    
                    <!-- "See customer reviews" link -->
                    <div style="margin-bottom: 24px;">
                        <a href="#reviews-list" style="color: #007185; text-decoration: none; font-size: 14px; display: inline-flex; align-items: center; gap: 4px; transition: all 0.2s;" onmouseover="this.style.color='#C7511F'; this.style.textDecoration='underline'" onmouseout="this.style.color='#007185'; this.style.textDecoration='none'">
                            See customer reviews
                            <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16" style="margin-top: 2px;">
                                <path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708z"/>
                            </svg>
                        </a>
                    </div>
                    
                    <!-- Filter/Sort Bar -->
                    <div id="reviews-list" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; padding-top: 20px; border-top: 1px solid #e7e7e7;">
                        <h3 style="font-size: 18px; font-weight: 700; color: #0F1111; margin: 0;">
                            Customer Reviews
                        </h3>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <label style="font-size: 13px; color: #0F1111;">Sort by</label>
                            <select id="sortReviews" onchange="sortReviews()" style="padding: 8px 32px 8px 12px; border: 1px solid #d5d9d9; border-radius: 8px; font-size: 13px; background: white; cursor: pointer; color: #0F1111; appearance: none; background-image: url('data:image/svg+xml;charset=UTF-8,%3csvg width=\'10\' height=\'6\' viewBox=\'0 0 10 6\' fill=\'none\' xmlns=\'http://www.w3.org/2000/svg\'%3e%3cpath d=\'M1 1L5 5L9 1\' stroke=\'%230F1111\' stroke-width=\'1.5\' stroke-linecap=\'round\'/%3e%3c/svg%3e'); background-repeat: no-repeat; background-position: right 10px center; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
                                <option value="most_helpful" {{ $sortBy == 'most_helpful' ? 'selected' : '' }}>Top reviews</option>
                                <option value="latest" {{ $sortBy == 'latest' ? 'selected' : '' }}>Most recent</option>
                            </select>
                        </div>
                    </div>
                    
                    <!-- Reviews List -->
                    <div class="reviews-list">
                        @foreach($reviews as $review)
                            <div style="padding: 16px 0; border-bottom: 1px solid #e7e7e7;">
                                <!-- Review Header - Compact -->
                                <div style="display: flex; align-items: flex-start; gap: 12px; margin-bottom: 10px;">
                                    <!-- Avatar -->
                                    <div style="width: 36px; height: 36px; border-radius: 50%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 14px; flex-shrink: 0;">
                                        {{ strtoupper(substr($review->user->full_name, 0, 1)) }}
                                    </div>
                                    
                                    <!-- Info -->
                                    <div style="flex: 1;">
                                        <div style="font-size: 13px; font-weight: 600; color: #0F1111; margin-bottom: 2px;">
                                            {{ $review->user->full_name }}
                                        </div>
                                        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
                                            <div style="color: #ffa41c; font-size: 14px; letter-spacing: 1px; line-height: 1;">
                                                @for($i = 1; $i <= 5; $i++)
                                                    @if($i <= $review->rating)
                                                        ★
                                                    @else
                                                        ☆
                                                    @endif
                                                @endfor
                                            </div>
                                            <span style="font-size: 14px; font-weight: 700; color: #0F1111;">
                                                @if($review->rating == 5)
                                                    Tuyệt vời
                                                @elseif($review->rating == 4)
                                                    Hài lòng
                                                @elseif($review->rating == 3)
                                                    Bình thường
                                                @elseif($review->rating == 2)
                                                    Chưa tốt
                                                @else
                                                    Rất tệ
                                                @endif
                                            </span>
                                        </div>
                                        <div style="font-size: 12px; color: #565959;">
                                            Đánh giá tại Việt Nam vào {{ $review->created_at->format('d/m/Y') }}
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Review Content -->
                                <div style="margin-left: 48px;">
                                    <div style="font-size: 13px; line-height: 1.5; color: #0F1111; margin-bottom: 12px;">
                                        {{ $review->comment }}
                                    </div>
                                    
                                    <!-- Interaction Buttons - Minimal -->
                                    <div style="display: flex; align-items: center; gap: 6px; flex-wrap: wrap;">
                                        @auth
                                            <!-- Helpful Button -->
                                            <button onclick="likeReview({{ $review->id }})" 
                                                    class="amazon-btn {{ isset($userInteractions[$review->id]) && in_array('like', $userInteractions[$review->id]) ? 'active-like' : '' }}"
                                                    id="like-btn-{{ $review->id }}"
                                                    style="padding: 5px 10px; border: 1px solid {{ isset($userInteractions[$review->id]) && in_array('like', $userInteractions[$review->id]) ? '#FF9800' : '#d5d9d9' }}; background: {{ isset($userInteractions[$review->id]) && in_array('like', $userInteractions[$review->id]) ? '#FFF8E1' : 'white' }}; color: #0F1111; border-radius: 8px; cursor: pointer; font-size: 12px; transition: all 0.15s; display: inline-flex; align-items: center; gap: 4px;">
                                                <span>Hữu ích</span>
                                                @if($review->likes_count > 0)
                                                    <span style="display: inline;" id="likes-wrapper-{{ $review->id }}">(<span id="likes-{{ $review->id }}">{{ $review->likes_count }}</span>)</span>
                                                @else
                                                    <span style="display: none;" id="likes-wrapper-{{ $review->id }}">(<span id="likes-{{ $review->id }}">0</span>)</span>
                                                @endif
                                            </button>
                                            
                                            <!-- Report Button -->
                                            @if(!isset($userInteractions[$review->id]) || !in_array('report', $userInteractions[$review->id]))
                                                <button onclick="reportReview({{ $review->id }})"
                                                        id="report-btn-{{ $review->id }}"
                                                        style="padding: 5px 10px; border: 1px solid #d5d9d9; background: white; color: #565959; border-radius: 8px; cursor: pointer; font-size: 12px; transition: all 0.15s;">
                                                    Báo cáo
                                                </button>
                                            @endif
                                        @else
                                            <div style="font-size: 12px; color: #565959;">
                                                @if($review->likes_count > 0)
                                                    <span>{{ $review->likes_count }} người thấy hữu ích</span>
                                                @endif
                                            </div>
                                        @endauth
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    <!-- Pagination -->
                    <div style="margin-top: 20px; text-align: center;">
                        {{ $reviews->links() }}
                    </div>
                @else
                    <div style="text-align: center; padding: 40px 20px; background: #f7f8fa; border: 1px solid #e0e0e0; border-radius: 8px;">
                        <div style="font-size: 18px; margin-bottom: 10px; color: #0F1111; font-weight: 600;">Chưa có đánh giá</div>
                        <p style="font-size: 13px; color: #565959;">Hãy là người đầu tiên chia sẻ đánh giá của bạn</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Report Modal - Amazon Style -->
    <div id="reportModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; justify-content: center; align-items: center;">
        <div style="background: white; border-radius: 8px; padding: 30px; max-width: 500px; width: 90%; box-shadow: 0 10px 40px rgba(0,0,0,0.2); animation: modalSlideIn 0.3s ease-out;">
            <h3 style="font-size: 20px; margin-bottom: 8px; color: #0F1111; font-weight: 600;">
                Báo cáo đánh giá
            </h3>
            <p style="color: #565959; margin-bottom: 20px; font-size: 14px; line-height: 1.5;">
                Nếu bạn cho rằng đánh giá này vi phạm nguyên tắc của chúng tôi, vui lòng cho chúng tôi biết.
            </p>
            
            <form id="reportForm" onsubmit="return false;">
                <label style="display: block; margin-bottom: 8px; color: #0F1111; font-weight: 600; font-size: 14px;">
                    Lý do báo cáo <span style="color: #C7511F;">*</span>
                </label>
                <select id="reportReasonSelect" style="width: 100%; padding: 10px; border: 1px solid #888c8c; border-radius: 8px; margin-bottom: 15px; font-size: 14px; color: #0F1111;">
                    <option value="">-- Chọn lý do --</option>
                    <option value="Ngôn từ không phù hợp">Ngôn từ không phù hợp hoặc xúc phạm</option>
                    <option value="Spam hoặc quảng cáo">Spam hoặc quảng cáo</option>
                    <option value="Thông tin sai sự thật">Thông tin sai sự thật hoặc gây hiểu lầm</option>
                    <option value="Vi phạm quyền riêng tư">Vi phạm quyền riêng tư</option>
                    <option value="Khác">Lý do khác</option>
                </select>
                
                <label style="display: block; margin-bottom: 8px; color: #0F1111; font-weight: 600; font-size: 14px;">
                    Thông tin bổ sung (tùy chọn)
                </label>
                <textarea id="reportReasonText" 
                          placeholder="Cung cấp thêm chi tiết để giúp chúng tôi hiểu vấn đề..." 
                          maxlength="500" 
                          style="width: 100%; min-height: 100px; padding: 10px; border: 1px solid #888c8c; border-radius: 8px; resize: vertical; font-size: 14px; font-family: inherit; margin-bottom: 6px; color: #0F1111;"></textarea>
                <small style="color: #565959; font-size: 12px; display: block; margin-bottom: 20px;">
                    <span id="charCount">0</span>/500 ký tự
                </small>
                
                <div style="display: flex; gap: 10px; justify-content: flex-end;">
                    <button type="button" 
                            onclick="closeReportModal()" 
                            style="padding: 10px 24px; border: 1px solid #d5d9d9; background: white; color: #0F1111; border-radius: 8px; cursor: pointer; font-size: 14px; font-weight: 500; transition: all 0.2s;">
                        Hủy
                    </button>
                    <button type="button" 
                            onclick="submitReport()" 
                            style="padding: 10px 24px; border: none; background: #FFD814; color: #0F1111; border-radius: 8px; cursor: pointer; font-size: 14px; font-weight: 500; transition: all 0.2s; border: 1px solid #FCD200;">
                        Gửi báo cáo
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    
    <script>
        // Quantity controls
        const qtyInput = document.getElementById('productQuantity');
        const qtyDecrease = document.getElementById('qtyDecrease');
        const qtyIncrease = document.getElementById('qtyIncrease');
        
        if (qtyDecrease) {
            qtyDecrease.addEventListener('click', () => {
                const currentValue = parseInt(qtyInput.value);
                if (currentValue > 1) {
                    qtyInput.value = currentValue - 1;
                }
            });
        }
        
        if (qtyIncrease) {
            qtyIncrease.addEventListener('click', () => {
                const currentValue = parseInt(qtyInput.value);
                const maxValue = parseInt(qtyInput.max);
                if (currentValue < maxValue) {
                    qtyInput.value = currentValue + 1;
                }
            });
        }
        
        // Buy now function
        function buyNow(productId) {
            const quantity = document.getElementById('productQuantity').value;
            if (typeof addToCart === 'function') {
                addToCart(productId, quantity);
                setTimeout(() => {
                    window.location.href = '{{ url("/cart") }}';
                }, 500);
            } else {
                window.toast.error('Có lỗi xảy ra. Vui lòng tải lại trang.');
            }
        }

        // Sort reviews function
        function sortReviews() {
            const sortValue = document.getElementById('sortReviews').value;
            const url = new URL(window.location.href);
            url.searchParams.set('sort', sortValue);
            window.location.href = url.toString();
        }

        // Review interaction functions
        function likeReview(reviewId) {
            fetch(`/reviews/${reviewId}/like`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update counts
                    const likesSpan = document.getElementById(`likes-${reviewId}`);
                    const likesWrapper = document.getElementById(`likes-wrapper-${reviewId}`);
                    const likeBtn = document.getElementById(`like-btn-${reviewId}`);
                    
                    likesSpan.textContent = data.likes_count;
                    
                    // Show/hide likes count
                    if (data.likes_count > 0) {
                        likesWrapper.style.display = 'inline';
                    } else {
                        likesWrapper.style.display = 'none';
                    }
                    
                    // Update button styles - Amazon minimal style
                    if (data.liked) {
                        likeBtn.style.background = '#FFF8E1';
                        likeBtn.style.borderColor = '#FF9800';
                    } else {
                        likeBtn.style.background = 'white';
                        likeBtn.style.borderColor = '#d5d9d9';
                    }
                    
                    // Show message
                    showMessage(data.message, 'success');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showMessage('Có lỗi xảy ra. Vui lòng thử lại.', 'error');
            });
        }

        function dislikeReview(reviewId) {
            fetch(`/reviews/${reviewId}/dislike`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update like button when dislike is clicked
                    const likesSpan = document.getElementById(`likes-${reviewId}`);
                    const likesWrapper = document.getElementById(`likes-wrapper-${reviewId}`);
                    const likeBtn = document.getElementById(`like-btn-${reviewId}`);
                    
                    likesSpan.textContent = data.likes_count;
                    
                    // Show/hide likes count
                    if (data.likes_count > 0) {
                        likesWrapper.style.display = 'inline';
                    } else {
                        likesWrapper.style.display = 'none';
                    }
                    
                    // Reset like button style
                    likeBtn.style.background = 'white';
                    likeBtn.style.borderColor = '#d5d9d9';
                    
                    // Show message
                    showMessage(data.message, 'success');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showMessage('Có lỗi xảy ra. Vui lòng thử lại.', 'error');
            });
        }

        function reportReview(reviewId) {
            // Store reviewId in modal for later use
            document.getElementById('reportModal').dataset.reviewId = reviewId;
            openReportModal();
        }

        function openReportModal() {
            const modal = document.getElementById('reportModal');
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden'; // Prevent background scrolling
        }

        function closeReportModal() {
            const modal = document.getElementById('reportModal');
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
            
            // Reset form
            document.getElementById('reportReasonSelect').value = '';
            document.getElementById('reportReasonText').value = '';
            document.getElementById('charCount').textContent = '0';
        }

        function submitReport() {
            const reviewId = document.getElementById('reportModal').dataset.reviewId;
            const reasonSelect = document.getElementById('reportReasonSelect').value;
            const reasonText = document.getElementById('reportReasonText').value.trim();
            
            if (!reasonSelect) {
                window.toast.warning('Vui lòng chọn lý do báo cáo.');
                return;
            }
            
            // Combine reason
            let finalReason = reasonSelect;
            if (reasonText) {
                finalReason += ': ' + reasonText;
            }
            
            if (finalReason.length > 500) {
                window.toast.warning('Tổng nội dung báo cáo không được vượt quá 500 ký tự.');
                return;
            }
            
            fetch(`/reviews/${reviewId}/report`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ reason: finalReason })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Hide report button and show reported status
                    const reportBtn = document.getElementById(`report-btn-${reviewId}`);
                    reportBtn.outerHTML = '<span style="padding: 8px 15px; color: #999; font-size: 13px;">✓ Đã báo cáo</span>';
                    
                    closeReportModal();
                    showMessage(data.message, 'success');
                } else {
                    showMessage(data.message || 'Có lỗi xảy ra.', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showMessage('Có lỗi xảy ra. Vui lòng thử lại.', 'error');
            });
        }

        // Character counter for textarea
        document.addEventListener('DOMContentLoaded', function() {
            const textarea = document.getElementById('reportReasonText');
            const charCount = document.getElementById('charCount');
            
            if (textarea) {
                textarea.addEventListener('input', function() {
                    charCount.textContent = this.value.length;
                });
            }
            
            // Close modal when clicking outside
            document.getElementById('reportModal').addEventListener('click', function(e) {
                if (e.target === this) {
                    closeReportModal();
                }
            });
        });

        function showMessage(message, type) {
            const messageDiv = document.createElement('div');
            messageDiv.textContent = message;
            messageDiv.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                padding: 15px 25px;
                background: ${type === 'success' ? '#4caf50' : '#f44336'};
                color: white;
                border-radius: 8px;
                box-shadow: 0 4px 12px rgba(0,0,0,0.2);
                z-index: 10000;
                font-size: 14px;
                font-weight: 500;
                animation: slideIn 0.3s ease-out;
            `;
            
            document.body.appendChild(messageDiv);
            
            setTimeout(() => {
                messageDiv.style.animation = 'slideOut 0.3s ease-out';
                setTimeout(() => {
                    document.body.removeChild(messageDiv);
                }, 300);
            }, 3000);
        }

        // Wishlist toggle function for detail page
        async function toggleWishlistDetail(productId) {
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
                    const button = document.getElementById(`wishlist-btn-${productId}`);
                    const text = document.getElementById(`wishlist-text-${productId}`);
                    
                    if (data.action === 'added') {
                        button.style.background = '#ff4757';
                        button.style.color = 'white';
                        button.classList.add('active');
                        text.textContent = 'Đã thêm vào yêu thích';
                    } else {
                        button.style.background = 'white';
                        button.style.color = '#ff4757';
                        button.classList.remove('active');
                        text.textContent = 'Thêm vào danh sách yêu thích';
                    }
                    
                    showMessage(data.message, 'success');
                } else {
                    showMessage('Có lỗi xảy ra. Vui lòng thử lại.', 'error');
                }
            } catch (error) {
                console.error('Error toggling wishlist:', error);
                showMessage('Có lỗi xảy ra. Vui lòng thử lại.', 'error');
            }
        }

        // Share functions
        function shareOnFacebook() {
            const url = encodeURIComponent(window.location.href);
            window.open(`https://www.facebook.com/sharer/sharer.php?u=${url}`, '_blank', 'width=600,height=400');
        }

        function shareOnTwitter() {
            const url = encodeURIComponent(window.location.href);
            const text = encodeURIComponent('{{ $product->ten_sanpham }} - {{ number_format($product->gia, 0, ',', '.') }}₫');
            window.open(`https://twitter.com/intent/tweet?url=${url}&text=${text}`, '_blank', 'width=600,height=400');
        }

        function copyProductLink() {
            const url = window.location.href;
            navigator.clipboard.writeText(url).then(function() {
                showMessage('Đã copy link sản phẩm!', 'success');
            }, function() {
                // Fallback for older browsers
                const input = document.createElement('input');
                input.value = url;
                document.body.appendChild(input);
                input.select();
                document.execCommand('copy');
                document.body.removeChild(input);
                showMessage('Đã copy link sản phẩm!', 'success');
            });
        }

        // Add CSS animations
        const style = document.createElement('style');
        style.textContent = `
            @keyframes slideIn {
                from {
                    transform: translateX(400px);
                    opacity: 0;
                }
                to {
                    transform: translateX(0);
                    opacity: 1;
                }
            }
            @keyframes slideOut {
                from {
                    transform: translateX(0);
                    opacity: 1;
                }
                to {
                    transform: translateX(400px);
                    opacity: 0;
                }
            }
            @keyframes modalSlideIn {
                from {
                    transform: translateY(-50px);
                    opacity: 0;
                }
                to {
                    transform: translateY(0);
                    opacity: 1;
                }
            }
            .amazon-btn:hover {
                background: #f7f8fa !important;
                border-color: #8b9196 !important;
                box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            }
            .amazon-btn:active {
                background: #e7e8ea !important;
                transform: scale(0.98);
            }
            #reportReasonSelect:focus,
            #reportReasonText:focus {
                outline: none;
                border-color: #ff9800;
                box-shadow: 0 0 0 3px rgba(255, 152, 0, 0.1);
            }
            #sortReviews:focus {
                outline: none;
                border-color: #007185;
                box-shadow: 0 0 0 3px rgba(0, 113, 133, 0.1);
            }
            #sortReviews:hover {
                background-color: #f7f8fa;
                border-color: #8b9196;
            }
            .btn-wishlist-detail:hover {
                transform: translateY(-2px);
                box-shadow: 0 4px 12px rgba(255, 71, 87, 0.3);
            }
            .btn-wishlist-detail:active {
                transform: translateY(0);
            }
            .btn-wishlist-detail.active:hover {
                background: #e63946 !important;
            }
            button[onclick^="share"]:hover,
            button[onclick^="copy"]:hover {
                opacity: 0.9;
                transform: translateY(-2px);
                box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            }
            button[onclick^="share"]:active,
            button[onclick^="copy"]:active {
                transform: translateY(0);
            }
            .rating-container:hover .rating-tooltip {
                opacity: 1;
            }
            
            /* Rating Popup Hover Effect */
            #rating-hover-trigger:hover #rating-popup {
                opacity: 1;
                pointer-events: auto;
                transform: translateY(0);
            }
            
            /* Keep popup open when hovering over it */
            #rating-popup:hover {
                opacity: 1;
                pointer-events: auto;
            }
            
            .thumbnail-image {
                transition: all 0.3s;
            }
            .thumbnail-image:hover {
                transform: scale(1.05);
                box-shadow: 0 4px 8px rgba(0,0,0,0.15);
            }
            .thumbnail-image.active-thumb {
                border-color: #007185;
            }
            #mainProductImage:hover {
                transform: scale(1.02);
                transition: transform 0.3s;
            }
        `;
        document.head.appendChild(style);

        // ========================================
        // IMAGE ZOOM & LIGHTBOX
        // ========================================
        const mainImage = document.getElementById('mainProductImage');
        const zoomContainer = document.getElementById('imageZoomContainer');
        const zoomLens = document.getElementById('zoomLens');
        const zoomResult = document.getElementById('zoomResult');
        let isZooming = false;

        // Hover zoom functionality
        if (mainImage && zoomLens && zoomResult) {
            zoomContainer.addEventListener('mouseenter', function() {
                zoomLens.style.display = 'block';
                zoomResult.style.display = 'block';
                isZooming = true;
                
                // Set background image for zoomed view
                zoomResult.style.backgroundImage = `url('${mainImage.src}')`;
                zoomResult.style.backgroundSize = `${mainImage.width * 2}px ${mainImage.height * 2}px`;
            });

            zoomContainer.addEventListener('mouseleave', function() {
                zoomLens.style.display = 'none';
                zoomResult.style.display = 'none';
                isZooming = false;
            });

            zoomContainer.addEventListener('mousemove', function(e) {
                if (!isZooming) return;
                
                const rect = mainImage.getBoundingClientRect();
                let x = e.clientX - rect.left;
                let y = e.clientY - rect.top;

                // Prevent lens from going outside image
                x = x - (zoomLens.offsetWidth / 2);
                y = y - (zoomLens.offsetHeight / 2);

                const maxX = mainImage.width - zoomLens.offsetWidth;
                const maxY = mainImage.height - zoomLens.offsetHeight;

                x = Math.max(0, Math.min(x, maxX));
                y = Math.max(0, Math.min(y, maxY));

                // Position the lens
                zoomLens.style.left = x + 'px';
                zoomLens.style.top = y + 'px';

                // Calculate background position for zoomed area
                const fx = zoomResult.offsetWidth / zoomLens.offsetWidth;
                const fy = zoomResult.offsetHeight / zoomLens.offsetHeight;

                zoomResult.style.backgroundPosition = `-${x * fx}px -${y * fy}px`;
            });
        }

        // Click to open lightbox
        function openImageLightbox() {
            const lightbox = document.getElementById('imageLightbox');
            const lightboxImage = document.getElementById('lightboxImage');
            
            lightboxImage.src = mainImage.src;
            lightbox.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }

        function closeLightbox() {
            const lightbox = document.getElementById('imageLightbox');
            lightbox.style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        // Close lightbox on ESC key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeLightbox();
            }
        });
    </script>

    <!-- Image Lightbox Modal -->
    <div id="imageLightbox" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.95); z-index: 10000; justify-content: center; align-items: center;">
        <button onclick="closeLightbox()" style="position: absolute; top: 20px; right: 30px; background: rgba(255,255,255,0.1); border: 2px solid white; color: white; font-size: 36px; width: 50px; height: 50px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.3s;" onmouseover="this.style.background='rgba(255,255,255,0.3)'" onmouseout="this.style.background='rgba(255,255,255,0.1)'">
            ×
        </button>
        
        <div style="max-width: 90%; max-height: 90%; position: relative;">
            <img id="lightboxImage" src="" alt="Full size" style="max-width: 100%; max-height: 90vh; object-fit: contain; border-radius: 8px;">
            
            <!-- Zoom Controls -->
            <div style="position: absolute; bottom: 20px; left: 50%; transform: translateX(-50%); background: rgba(0,0,0,0.7); padding: 10px 20px; border-radius: 30px; display: flex; gap: 15px; align-items: center;">
                <button onclick="zoomLightboxImage(-0.2)" style="background: none; border: none; color: white; font-size: 24px; cursor: pointer; padding: 5px 10px;">−</button>
                <span id="zoomLevel" style="color: white; font-size: 14px; min-width: 50px; text-align: center;">100%</span>
                <button onclick="zoomLightboxImage(0.2)" style="background: none; border: none; color: white; font-size: 24px; cursor: pointer; padding: 5px 10px;">+</button>
                <button onclick="resetZoom()" style="background: rgba(255,255,255,0.2); border: none; color: white; font-size: 12px; cursor: pointer; padding: 6px 12px; border-radius: 4px; margin-left: 10px;">Reset</button>
            </div>
        </div>
        
        <div onclick="closeLightbox()" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; z-index: -1;"></div>
    </div>

    <script>
        let currentZoom = 1;
        
        function zoomLightboxImage(delta) {
            const lightboxImage = document.getElementById('lightboxImage');
            const zoomLevel = document.getElementById('zoomLevel');
            
            currentZoom += delta;
            currentZoom = Math.max(0.5, Math.min(currentZoom, 3)); // Min 50%, Max 300%
            
            lightboxImage.style.transform = `scale(${currentZoom})`;
            zoomLevel.textContent = Math.round(currentZoom * 100) + '%';
        }
        
        function resetZoom() {
            currentZoom = 1;
            const lightboxImage = document.getElementById('lightboxImage');
            const zoomLevel = document.getElementById('zoomLevel');
            
            lightboxImage.style.transform = `scale(1)`;
            zoomLevel.textContent = '100%';
        }

        // ========================================
        // RECENTLY VIEWED PRODUCTS
        // ========================================
        function addToRecentlyViewed() {
            @php
                $imageUrl = get_product_image_url($product->anh_sanpham, 'medium');
            @endphp
            
            const product = {
                id: {{ $product->id }},
                name: "{{ $product->ten_sanpham }}",
                image: "{{ $imageUrl }}",
                price: {{ $product->gia }},
                url: "{{ route('products.show', $product->id) }}",
                timestamp: Date.now()
            };

            // Get existing recently viewed
            let recentlyViewed = JSON.parse(localStorage.getItem('recentlyViewed') || '[]');

            // Remove if already exists (to update timestamp)
            recentlyViewed = recentlyViewed.filter(p => p.id !== product.id);

            // Add to beginning
            recentlyViewed.unshift(product);

            // Keep only last 10 products
            recentlyViewed = recentlyViewed.slice(0, 10);

            // Save back to localStorage
            localStorage.setItem('recentlyViewed', JSON.stringify(recentlyViewed));
        }

        // Track this product view
        addToRecentlyViewed();
    </script>

    <!-- Recently Viewed Products -->
    @include('partials.recently-viewed')
    @include('footer')

</body>
</html>
