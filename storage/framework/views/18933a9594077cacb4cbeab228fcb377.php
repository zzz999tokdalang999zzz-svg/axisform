

<?php $__env->startSection('title', 'Trang chủ - Axis & Form'); ?>

<?php $__env->startSection('content'); ?>
<!-- Promotional Modal -->
<?php if(isset($promoPopup) && $promoPopup): ?>
    <?php echo $__env->make('components.promo-modal', ['popup' => $promoPopup], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php endif; ?>

<!-- Hero Banner Slider -->
<section class="hero-slider">
    <div class="slider-container">
        <div class="slider-wrapper" id="heroSlider">
            <?php if(isset($heroBanners) && $heroBanners->count() > 0): ?>
                <?php $__currentLoopData = $heroBanners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $banner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="slide <?php echo e($index === 0 ? 'active' : ''); ?>">
                        <?php if($banner->link): ?>
                            <a href="<?php echo e($banner->link); ?>">
                                <img src="<?php echo e($banner->image_path); ?>" alt="<?php echo e($banner->title ?? 'Banner ' . ($index + 1)); ?>">
                            </a>
                        <?php else: ?>
                            <img src="<?php echo e($banner->image_path); ?>" alt="<?php echo e($banner->title ?? 'Banner ' . ($index + 1)); ?>">
                        <?php endif; ?>
                        <?php if($banner->title): ?>
                            <div class="slide-content">
                                <h2><?php echo e($banner->title); ?></h2>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php else: ?>
                <!-- Fallback banners if no data in database -->
                <div class="slide active">
                    <img src="<?php echo e(asset('img/banner1.jpg')); ?>" alt="Banner 1">
                    <div class="slide-content">
                        <h2>Nội thất hiện đại</h2>
                        <p>Thiết kế sang trọng cho không gian sống của bạn</p>
                        <a href="<?php echo e(route('products.index')); ?>" class="btn-explore">Khám phá ngay</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        
        <?php if(isset($heroBanners) && $heroBanners->count() > 1): ?>
        <button class="slider-btn prev" onclick="changeSlide(-1)">
            <i class="bi bi-chevron-left"></i>
        </button>
        <button class="slider-btn next" onclick="changeSlide(1)">
            <i class="bi bi-chevron-right"></i>
        </button>
        
        <div class="slider-dots">
            <?php $__currentLoopData = $heroBanners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $banner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <span class="dot <?php echo e($index === 0 ? 'active' : ''); ?>" onclick="goToSlide(<?php echo e($index); ?>)"></span>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- Sản phẩm bán chạy -->
<section class="product-section">
    <div class="section-header">
        <h2 class="section-title">Sản phẩm bán chạy</h2>
        <div class="section-nav">
            <button class="nav-btn" onclick="scrollProducts('bestseller', -1)">
                <i class="bi bi-chevron-left"></i>
            </button>
            <button class="nav-btn" onclick="scrollProducts('bestseller', 1)">
                <i class="bi bi-chevron-right"></i>
            </button>
        </div>
    </div>
    
    <div class="wireframe-products-grid" id="bestseller">
        <?php $__empty_1 = true; $__currentLoopData = $sanphamBanChay; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php if (isset($component)) { $__componentOriginal418f2284f17879ae4af9328c64b56b28 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal418f2284f17879ae4af9328c64b56b28 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.product-card-wireframe','data' => ['product' => $product]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('product-card-wireframe'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['product' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal418f2284f17879ae4af9328c64b56b28)): ?>
<?php $attributes = $__attributesOriginal418f2284f17879ae4af9328c64b56b28; ?>
<?php unset($__attributesOriginal418f2284f17879ae4af9328c64b56b28); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal418f2284f17879ae4af9328c64b56b28)): ?>
<?php $component = $__componentOriginal418f2284f17879ae4af9328c64b56b28; ?>
<?php unset($__componentOriginal418f2284f17879ae4af9328c64b56b28); ?>
<?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p style="text-align: center; color: #999; padding: 40px;">Chưa có sản phẩm bán chạy</p>
        <?php endif; ?>
    </div>
</section>

<!-- Khám phá theo phòng -->
<section class="room-section">
    <div class="section-header">
        <h2 class="section-title">Khám phá theo phòng</h2>
    </div>
    
    <div class="room-grid">
        <div class="room-card">
            <img src="<?php echo e(asset('img/banner2.jpg')); ?>" alt="Phòng khách">
            <div class="room-overlay">
                <h3>Phòng khách</h3>
                <a href="<?php echo e(route('products.index', ['category' => 'Phòng khách'])); ?>" class="btn-room">Xem ngay</a>
            </div>
        </div>
        <div class="room-card">
            <img src="<?php echo e(asset('img/banner1.jpg')); ?>" alt="Phòng ngủ">
            <div class="room-overlay">
                <h3>Phòng ngủ</h3>
                <a href="<?php echo e(route('products.index', ['category' => 'Phòng ngủ'])); ?>" class="btn-room">Xem ngay</a>
            </div>
        </div>
        <div class="room-card">
            <img src="<?php echo e(asset('img/banner3.jpg')); ?>" alt="Phòng ăn">
            <div class="room-overlay">
                <h3>Phòng ăn</h3>
                <a href="<?php echo e(route('products.index', ['category' => 'Phòng bếp'])); ?>" class="btn-room">Xem ngay</a>
            </div>
        </div>
        <div class="room-card">
            <img src="<?php echo e(asset('img/banner4.jpg')); ?>" alt="Phòng làm việc">
            <div class="room-overlay">
                <h3>Phòng làm việc</h3>
                <a href="<?php echo e(route('products.index', ['category' => 'Văn phòng'])); ?>" class="btn-room">Xem ngay</a>
            </div>
        </div>
    </div>
</section>

<!-- Sản phẩm gợi ý -->
<section class="product-section">
    <div class="section-header">
        <h2 class="section-title">Sản phẩm gợi ý</h2>
        <div class="section-nav">
            <button class="nav-btn" onclick="scrollProducts('suggested', -1)">
                <i class="bi bi-chevron-left"></i>
            </button>
            <button class="nav-btn" onclick="scrollProducts('suggested', 1)">
                <i class="bi bi-chevron-right"></i>
            </button>
        </div>
    </div>
    
    <div class="wireframe-products-grid" id="suggested">
        <?php $__empty_1 = true; $__currentLoopData = $sanphamGoiY; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php if (isset($component)) { $__componentOriginal418f2284f17879ae4af9328c64b56b28 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal418f2284f17879ae4af9328c64b56b28 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.product-card-wireframe','data' => ['product' => $product]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('product-card-wireframe'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['product' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal418f2284f17879ae4af9328c64b56b28)): ?>
<?php $attributes = $__attributesOriginal418f2284f17879ae4af9328c64b56b28; ?>
<?php unset($__attributesOriginal418f2284f17879ae4af9328c64b56b28); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal418f2284f17879ae4af9328c64b56b28)): ?>
<?php $component = $__componentOriginal418f2284f17879ae4af9328c64b56b28; ?>
<?php unset($__componentOriginal418f2284f17879ae4af9328c64b56b28); ?>
<?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p style="text-align: center; color: #999; padding: 40px;">Chưa có sản phẩm gợi ý</p>
        <?php endif; ?>
    </div>
</section>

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

<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset('css/home-products.css')); ?>?v=<?php echo e(time()); ?>">
<link rel="stylesheet" href="<?php echo e(asset('css/quick-view.css')); ?>?v=<?php echo e(time()); ?>">
<style>
    /* Wireframe Grid Layout - Fixed card size */
    .wireframe-products-grid {
        display: grid !important;
        grid-template-columns: repeat(auto-fit, 258px) !important;
        gap: 20px;
        padding: 0 !important;
        overflow-x: visible !important;
        justify-content: center;
        justify-items: center;
    }

    /* NO change when sidebar expands - cards stay same size */
    body:has(.sidebar:hover:not(.sidebar-locked)) .wireframe-products-grid,
    body:has(.sidebar.sidebar-locked) .wireframe-products-grid {
        grid-template-columns: repeat(auto-fit, 258px) !important;
        gap: 20px;
    }

    @media (max-width: 1400px) {
        .wireframe-products-grid {
            grid-template-columns: repeat(auto-fit, 242px) !important;
            gap: 16px;
            justify-content: center;
        }
        
        body:has(.sidebar:hover:not(.sidebar-locked)) .wireframe-products-grid,
        body:has(.sidebar.sidebar-locked) .wireframe-products-grid {
            grid-template-columns: repeat(auto-fit, 242px) !important;
        }
    }

    @media (max-width: 1200px) {
        .wireframe-products-grid {
            grid-template-columns: repeat(auto-fit, 225px) !important;
            gap: 15px;
            justify-content: center;
        }
    }

    @media (max-width: 768px) {
        .wireframe-products-grid {
            grid-template-columns: repeat(auto-fit, minmax(161px, 1fr)) !important;
            gap: 13px;
            justify-content: center;
        }
    }

    @media (max-width: 576px) {
        .wireframe-products-grid {
            grid-template-columns: 1fr !important;
            gap: 11px;
            justify-content: center;
        }
    }

    .hero-slider {
        margin-bottom: 50px;
        border-radius: 12px;
        overflow: hidden;
    }

    .slider-container {
        position: relative;
        height: 480px;
        overflow: hidden;
        background: #f0f0f0;
    }

    .slider-wrapper {
        display: flex;
        height: 100%;
        position: relative;
    }

    .slide {
        min-width: 100%;
        height: 100%;
        position: absolute;
        opacity: 0;
        transition: opacity 0.6s ease;
    }

    .slide.active {
        opacity: 1;
        position: relative;
    }

    .slide img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .slide-content {
        position: absolute;
        top: 80%;
        left: 50px;
        transform: translateY(-50%);
        color: white;
        z-index: 2;
        max-width: 500px;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
    }

    .slide-content h2 {
        font-size: 42px;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .slide-content p {
        font-size: 18px;
        margin-bottom: 20px;
    }

    .btn-explore {
        display: inline-block;
        padding: 12px 30px;
        background: #5dade2;
        color: white;
        text-decoration: none;
        border-radius: 25px;
        font-weight: 600;
        transition: all 0.3s;
        position: relative;
        z-index: 2;
        box-shadow: 0 4px 12px rgba(0,0,0,0.3);
    }

    .btn-explore:hover {
        background: #3498db;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(93,173,226,0.4);
    }

    .slider-btn {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background: rgba(255,255,255,0.95);
        border: none;
        width: 48px;
        height: 48px;
        border-radius: 8px;
        cursor: pointer;
        z-index: 3;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .slider-btn:hover {
        background: white;
        box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        transform: translateY(-50%) scale(1.05);
    }

    .slider-btn:active {
        transform: translateY(-50%) scale(0.98);
    }

    .slider-btn.prev { 
        left: 16px;
        opacity: 0.8;
    }
    
    .slider-btn.next { 
        right: 16px;
        opacity: 0.8;
    }

    .slider-btn::before {
        content: '';
        width: 6px;
        height: 10px;
        border-right: 2.5px solid #333;
        border-top: 2.5px solid #333;
    }

    .slider-btn.prev::before {
        transform: rotate(-135deg) translateX(1px);
    }

    .slider-btn.next::before {
        transform: rotate(45deg) translateX(-1px);
    }

    .slider-btn i {
        display: none;
    }

    .slider-dots {
        position: absolute;
        bottom: 20px;
        left: 50%;
        transform: translateX(-50%);
        display: flex;
        gap: 10px;
        z-index: 3;
    }

    .dot {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: rgba(255,255,255,0.5);
        cursor: pointer;
        transition: all 0.3s;
    }

    .dot.active {
        background: white;
        width: 30px;
        border-radius: 6px;
    }

    /* Product styles are in home-products.css */

    /* Mobile Responsive - Priority */
    @media (max-width: 768px) {
        .hero-slider {
            margin-bottom: 30px;
            border-radius: 8px;
        }

        .slider-container {
            height: 280px;
        }

        .slide-content {
            left: 20px;
            top: 50%;
            max-width: 85%;
        }

        .slide-content h2 {
            font-size: 22px;
            margin-bottom: 8px;
            line-height: 1.2;
        }

        .slide-content p {
            font-size: 13px;
            margin-bottom: 10px;
            line-height: 1.4;
        }

        .btn-explore {
            padding: 10px 24px;
            font-size: 14px;
            border-radius: 20px;
            display: inline-block;
            white-space: nowrap;
        }

        .slider-btn {
            width: 36px;
            height: 36px;
        }

        .slider-dots {
            bottom: 12px;
        }

        .dot {
            width: 8px;
            height: 8px;
        }

        .dot.active {
            width: 20px;
        }

        .wireframe-products-grid {
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 12px !important;
            justify-content: center !important;
        }

        .product-section {
            margin-bottom: 60px;
        }

        .section-title {
            font-size: 18px;
        }

        .room-grid {
            grid-template-columns: 1fr;
            gap: 16px;
        }

        .room-card {
            height: 200px;
        }
    }

    /* Small Mobile */
    @media (max-width: 480px) {
        body {
            -webkit-tap-highlight-color: rgba(0,0,0,0.1);
        }

        .slider-container {
            height: 220px;
        }

        .slide-content {
            left: 16px;
            top: 50%;
        }

        .slide-content h2 {
            font-size: 18px;
            margin-bottom: 6px;
        }

        .slide-content p {
            font-size: 12px;
            margin-bottom: 8px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .btn-explore {
            padding: 8px 20px;
            font-size: 13px;
            border-radius: 18px;
        }

        .wireframe-products-grid {
            gap: 10px !important;
            justify-content: center !important;
        }

        .product-section {
            margin-bottom: 40px;
        }

        .section-header {
            padding: 0 12px;
            margin-bottom: 16px;
        }

        .section-title {
            font-size: 16px;
        }

        .section-nav {
            gap: 8px;
        }

        .nav-btn {
            width: 32px;
            height: 32px;
            font-size: 14px;
        }

        .room-card {
            height: 180px;
            border-radius: 10px;
        }

        .room-overlay h3 {
            font-size: 18px;
        }

        .btn-room {
            padding: 8px 20px;
            font-size: 13px;
        }
    }

    /* Very Small Mobile - Landscape */
    @media (max-width: 375px) {
        .slider-container {
            height: 200px;
        }

        .section-title {
            font-size: 15px;
        }
    }

    .room-section {
        margin-bottom: 50px;
    }

    .room-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
    }

    .room-card {
        position: relative;
        height: 300px;
        border-radius: 12px;
        overflow: hidden;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1), 0 2px 4px rgba(0,0,0,0.06);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .room-card:hover {
        box-shadow: 0 12px 32px rgba(0,0,0,0.18), 0 4px 8px rgba(0,0,0,0.1);
        transform: translateY(-8px);
    }

    .room-card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s;
    }

    .room-card:hover img {
        transform: scale(1.08);
    }


    .room-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(to bottom, transparent 0%, rgba(0,0,0,0.7) 100%);
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        align-items: center;
        padding: 30px;
        color: white;
    }

    .room-overlay h3 {
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 15px;
    }

    .btn-room {
        padding: 10px 25px;
        background: white;
        color: #2c3e50;
        text-decoration: none;
        border-radius: 25px;
        font-weight: 600;
        transition: all 0.3s;
    }

    .btn-room:hover {
        background: #5dade2;
        color: white;
    }

    @media (max-width: 768px) {
        .slide-content {
            left: 20px;
            max-width: 90%;
        }

        .slide-content h2 {
            font-size: 32px;
        }

        .slide-content p {
            font-size: 16px;
        }

        .section-title {
            font-size: 22px;
        }

        /* Product card styles moved to home-products.css */
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    let currentSlide = 0;
    let slideInterval;

    function startAutoSlide() {
        slideInterval = setInterval(() => {
            changeSlide(1);
        }, 10000);
    }

    function stopAutoSlide() {
        clearInterval(slideInterval);
    }

    function changeSlide(direction) {
        stopAutoSlide();
        const slides = document.querySelectorAll('.slide');
        const dots = document.querySelectorAll('.dot');
        
        slides[currentSlide].classList.remove('active');
        dots[currentSlide].classList.remove('active');
        
        currentSlide = (currentSlide + direction + slides.length) % slides.length;
        
        slides[currentSlide].classList.add('active');
        dots[currentSlide].classList.add('active');
        
        startAutoSlide();
    }

    function goToSlide(index) {
        stopAutoSlide();
        const slides = document.querySelectorAll('.slide');
        const dots = document.querySelectorAll('.dot');
        
        slides[currentSlide].classList.remove('active');
        dots[currentSlide].classList.remove('active');
        
        currentSlide = index;
        
        slides[currentSlide].classList.add('active');
        dots[currentSlide].classList.add('active');
        
        startAutoSlide();
    }

    function scrollProducts(sectionId, direction) {
        const container = document.getElementById(sectionId);
        const scrollAmount = 300;
        container.scrollBy({
            left: direction * scrollAmount,
            behavior: 'smooth'
        });
    }

    // Buy now function - adds to cart then redirects to checkout
    function buyNowProduct(productId) {
        // Use the global buyNow function from header if available
        if (typeof buyNow === 'function') {
            buyNow(productId, 1);
        } else {
            // Fallback: check authentication and show modal or redirect
            if (!window.isAuthenticated) {
                if (typeof showAuthModal === 'function') {
                    showAuthModal();
                } else {
                    window.location.href = '<?php echo e(route("login")); ?>';
                }
                return;
            }
            
            // If buyNow not found, use addToCart and redirect
            if (typeof addToCart === 'function') {
                addToCart(productId, 1);
                setTimeout(() => {
                    window.location.href = '<?php echo e(url("/checkout")); ?>';
                }, 800);
            } else {
                console.error('addToCart function not found');
            }
        }
    }

    // Wishlist functionality
    function toggleWishlist(productId) {
        const button = event.currentTarget;
        
        // Use the global toggleWishlist from layouts if available
        if (typeof window.toggleWishlistGlobal === 'function') {
            window.toggleWishlistGlobal(productId);
        } else {
            button.classList.toggle('active');
        }
    }

    // Quick View functionality
    function openQuickView(productId) {
        // Use the global quick view function if available
        if (typeof window.openQuickViewModal === 'function') {
            window.openQuickViewModal(productId);
        } else {
            window.location.href = '/products/' + productId;
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        startAutoSlide();
    });
</script>

<!-- Quick View Script -->
<script src="<?php echo e(asset('js/quick-view.js')); ?>"></script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laravel-app - Copy - Copy\resources\views/home.blade.php ENDPATH**/ ?>