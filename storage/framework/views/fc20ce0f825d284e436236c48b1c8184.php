<!-- Product Card Wireframe Component -->
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['product']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['product']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div class="wireframe-product-card">
    <!-- Product Image -->
    <div class="wireframe-product-image">
        <?php
            $imageUrl = $product->anh_sanpham ? get_product_image_url($product->anh_sanpham, 'medium') : asset('img/image-1.jpg');
        ?>
        <?php if($product->anh_sanpham): ?>
            <img src="<?php echo e($imageUrl); ?>" alt="<?php echo e($product->ten_sanpham); ?>" loading="lazy">
            
            <!-- Badges -->
            <?php if($product->is_new || $product->isOnSale): ?>
                <div class="wireframe-badges">
                    <?php if($product->is_new): ?>
                        <span class="wireframe-badge wireframe-badge-new">MỚI</span>
                    <?php endif; ?>
                    <?php if($product->isOnSale): ?>
                        <span class="wireframe-badge wireframe-badge-sale">-<?php echo e($product->salePercentage); ?>%</span>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="wireframe-image-placeholder">
                <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                    <circle cx="8.5" cy="8.5" r="1.5"></circle>
                    <polyline points="21 15 16 10 5 21"></polyline>
                </svg>
            </div>
        <?php endif; ?>
    </div>

    <!-- Product Info -->
    <div class="wireframe-product-info">
        <!-- Headline - Product Name (24px) -->
        <h3 class="wireframe-product-name">
            <a href="<?php echo e(route('products.show', $product->id)); ?>"><?php echo e($product->ten_sanpham); ?></a>
        </h3>
        
        <!-- Subheadline - Category (16px) -->
        <p class="wireframe-product-category">
            <?php if($product->loai_sanpham): ?>
                <?php echo e($product->loai_sanpham); ?>

            <?php elseif($product->thuong_hieu): ?>
                <?php echo e($product->thuong_hieu); ?>

            <?php else: ?>
                Nội thất
            <?php endif; ?>
        </p>
        
        <!-- Description (14px) -->
        <p class="wireframe-product-description">
            <?php if($product->mo_ta): ?>
                <?php echo e(Str::limit($product->mo_ta, 100)); ?>

            <?php else: ?>
                <?php echo e($product->kich_thuoc ? 'Kích thước: ' . $product->kich_thuoc : ''); ?>

                <?php echo e($product->chat_lieu ? ' • Chất liệu: ' . $product->chat_lieu : ''); ?>

                <?php if(!$product->kich_thuoc && !$product->chat_lieu): ?>
                    Sản phẩm nội thất cao cấp, thiết kế hiện đại, phù hợp với mọi không gian.
                <?php endif; ?>
            <?php endif; ?>
        </p>

        <!-- Price -->
        <div class="wireframe-product-price">
            <?php if($product->isOnSale && $product->gia_goc): ?>
                <span class="wireframe-price-sale"><?php echo e(number_format($product->gia, 0, ',', '.')); ?>₫</span>
                <span class="wireframe-price-regular"><?php echo e(number_format($product->gia_goc, 0, ',', '.')); ?>₫</span>
            <?php else: ?>
                <span class="wireframe-price-current"><?php echo e(number_format($product->gia, 0, ',', '.')); ?>₫</span>
            <?php endif; ?>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="wireframe-product-actions">
        <!-- Secondary Button - Add to Cart -->
        <button class="wireframe-btn wireframe-btn-secondary" onclick="event.preventDefault(); addToCartWireframe(<?php echo e($product->id); ?>)">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="9" cy="21" r="1"></circle>
                <circle cx="20" cy="21" r="1"></circle>
                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
            </svg>
            Thêm giỏ hàng
        </button>

        <!-- Primary Button - Buy Now -->
        <button class="wireframe-btn wireframe-btn-primary" onclick="event.preventDefault(); buyNowWireframe(<?php echo e($product->id); ?>)">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
            </svg>
            Mua ngay
        </button>
    </div>
</div>

<style>
    /* Wireframe Product Card - FIXED SIZE */
    .wireframe-product-card {
        background: white;
        border-radius: 10px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        height: 100%;
        width: 100%;
        max-width: 258px;
        min-height: 362px;
        box-shadow: 0 3px 8px rgba(0,0,0,0.08), 0 1px 3px rgba(0,0,0,0.04);
    }

    /* Product Image - FIXED RATIO */
    .wireframe-product-image {
        width: 100%;
        height: 161px;
        background: #f5f5f5;
        border-radius: 10px 10px 0 0;
        overflow: hidden;
        position: relative;
        flex-shrink: 0;
    }

    .wireframe-product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .wireframe-image-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ccc;
        background: linear-gradient(135deg, #f5f5f5 0%, #e5e5e5 100%);
    }

    /* Badges */
    .wireframe-badges {
        position: absolute;
        top: 8px;
        left: 8px;
        display: flex;
        gap: 5px;
        z-index: 2;
    }

    .wireframe-badge {
        padding: 3px 7px;
        border-radius: 4px;
        font-size: 9px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.15);
    }

    .wireframe-badge-new {
        background: linear-gradient(135deg, #3498db, #2980b9);
        color: white;
    }

    .wireframe-badge-sale {
        background: linear-gradient(135deg, #e74c3c, #c0392b);
        color: white;
    }

    /* Product Info */
    .wireframe-product-info {
        padding: 14px;
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    /* Headline - Product Name */
    .wireframe-product-name {
        font-size: 15px;
        font-weight: 700;
        color: #1a1a1a;
        margin: 0;
        line-height: 1.3;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .wireframe-product-name a {
        color: inherit;
        text-decoration: none;
        transition: color 0.2s ease;
    }

    .wireframe-product-name a:hover {
        color: #5dade2;
    }

    /* Subheadline - Category */
    .wireframe-product-category {
        font-size: 11.5px;
        font-weight: 500;
        color: #666;
        margin: 0;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    /* Description - HIDDEN */
    .wireframe-product-description {
        display: none;
    }

    /* Price */
    .wireframe-product-price {
        margin-top: auto;
        display: flex;
        align-items: center;
        gap: 9px;
        padding-top: 9px;
    }

    .wireframe-price-current,
    .wireframe-price-sale {
        font-size: 17px;
        font-weight: 700;
        color: #1a1a1a;
    }

    .wireframe-price-sale {
        color: #e74c3c;
    }

    .wireframe-price-regular {
        font-size: 14px;
        color: #999;
        text-decoration: line-through;
    }

    /* Action Buttons */
    .wireframe-product-actions {
        padding: 0 14px 14px;
        display: flex;
        gap: 9px;
    }

    /* Button Base */
    .wireframe-btn {
        flex: 1;
        padding: 9px 11px;
        border: none;
        border-radius: 8px;
        font-size: 12.5px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        position: relative;
        overflow: hidden;
    }

    .wireframe-btn svg {
        transition: transform 0.3s ease;
    }

    .wireframe-btn:hover svg {
        transform: translateY(-2px);
    }

    .wireframe-btn::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.3);
        transform: translate(-50%, -50%);
        transition: width 0.6s, height 0.6s;
    }

    .wireframe-btn:hover::before {
        width: 300px;
        height: 300px;
    }

    /* Secondary Button - Add to Cart */
    .wireframe-btn-secondary {
        background: white;
        color: #1a1a1a;
        border: 2px solid #e5e5e5;
    }

    .wireframe-btn-secondary:hover {
        background: #f8f9fa;
        border-color: #1a1a1a;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .wireframe-btn-secondary:active {
        transform: translateY(0);
    }

    /* Primary Button - Buy Now */
    .wireframe-btn-primary {
        background: #1a1a1a;
        color: white;
        border: 2px solid #1a1a1a;
    }

    .wireframe-btn-primary:hover {
        background: #000;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
    }

    .wireframe-btn-primary:active {
        transform: translateY(0);
    }

    /* Mobile First Responsive */
    @media (max-width: 768px) {
        .wireframe-product-card {
            max-width: 100%;
            min-height: 322px;
            border-radius: 8px;
        }

        .wireframe-product-image {
            height: 138px;
        }

        .wireframe-product-info {
            padding: 11.5px;
            gap: 5px;
        }

        .wireframe-product-name {
            font-size: 12.5px;
            min-height: 32px;
            -webkit-line-clamp: 2;
        }

        .wireframe-product-category {
            font-size: 10px;
        }

        .wireframe-product-description {
            display: none;
        }

        .wireframe-product-price {
            padding-top: 7px;
            gap: 7px;
        }

        .wireframe-price-current,
        .wireframe-price-sale {
            font-size: 15px;
        }

        .wireframe-price-regular {
            font-size: 11.5px;
        }

        .wireframe-product-actions {
            padding: 0 11.5px 11.5px;
            gap: 7px;
        }

        .wireframe-btn {
            font-size: 11.5px;
            padding: 8px 9px;
            border-radius: 6px;
            gap: 5px;
        }

        .wireframe-btn svg {
            width: 14px;
            height: 14px;
        }

        .wireframe-badges {
            top: 6px;
            left: 6px;
            gap: 4px;
        }

        .wireframe-badge {
            padding: 2px 5px;
            font-size: 8px;
        }
    }

    @media (max-width: 480px) {
        .wireframe-product-card {
            min-height: 299px;
        }

        .wireframe-product-image {
            height: 115px;
        }

        .wireframe-product-info {
            padding: 9px;
        }

        .wireframe-product-name {
            font-size: 11.5px;
            min-height: 30px;
        }

        .wireframe-product-category {
            font-size: 9px;
        }

        .wireframe-product-description {
            display: none;
        }

        .wireframe-price-current,
        .wireframe-price-sale {
            font-size: 14px;
        }

        .wireframe-btn {
            font-size: 10px;
            padding: 7px;
        }
    }
</style>

<script>
    function addToCartWireframe(productId) {
        // Kiểm tra đăng nhập
        if (!window.isAuthenticated) {
            if (typeof showLoginRequiredModal === 'function') {
                showLoginRequiredModal();
            } else if (typeof showAuthModal === 'function') {
                showAuthModal();
            } else {
                window.location.href = '/login';
            }
            return;
        }
        
        // Sử dụng hàm addToCart global từ header.blade.php
        if (typeof addToCart === 'function') {
            addToCart(productId, 1);
        } else {
            // Fallback nếu không có hàm global
            fetch('/cart/add', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                },
                body: JSON.stringify({ 
                    product_id: productId,
                    quantity: 1 
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.need_login) {
                    if (typeof showLoginRequiredModal === 'function') {
                        showLoginRequiredModal();
                    } else if (typeof showAuthModal === 'function') {
                        showAuthModal();
                    } else {
                        window.location.href = '/login';
                    }
                    return;
                }
                
                if (data.success) {
                    // Update cart count
                    if (typeof updateCartCount === 'function') {
                        updateCartCount(data.cartCount);
                    }
                    
                    // Load and show mini cart
                    if (typeof loadMiniCart === 'function') {
                        loadMiniCart();
                    }
                    if (typeof toggleMiniCart === 'function') {
                        toggleMiniCart();
                    }
                    
                    // Show success toast
                    if (typeof showSuccessToast === 'function') {
                        showSuccessToast('✓ Đã thêm sản phẩm vào giỏ hàng!');
                    } else {
                        alert('Đã thêm vào giỏ hàng!');
                    }
                } else {
                    alert(data.message || 'Có lỗi xảy ra');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Không thể thêm vào giỏ hàng');
            });
        }
    }
    
    function buyNowWireframe(productId) {
        // Kiểm tra đăng nhập
        if (!window.isAuthenticated) {
            if (typeof showLoginRequiredModal === 'function') {
                showLoginRequiredModal();
            } else if (typeof showAuthModal === 'function') {
                showAuthModal();
            } else {
                window.location.href = '/login';
            }
            return;
        }
        
        // Sử dụng hàm buyNow global từ header.blade.php nếu có
        if (typeof buyNow === 'function') {
            buyNow(productId, 1);
        } else {
            // Fallback: Thêm vào giỏ hàng rồi chuyển đến checkout
            fetch('/cart/add', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                },
                body: JSON.stringify({ 
                    product_id: productId,
                    quantity: 1 
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.need_login) {
                    if (typeof showAuthModal === 'function') {
                        showAuthModal();
                    } else {
                        window.location.href = '/login';
                    }
                    return;
                }
                
                if (data.success) {
                    // Redirect to checkout
                    window.location.href = '/checkout';
                } else {
                    alert(data.message || 'Có lỗi xảy ra');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Không thể mua hàng');
            });
        }
    }
</script>
<?php /**PATH D:\laravel-app - Copy - Copy\resources\views/components/product-card-wireframe.blade.php ENDPATH**/ ?>