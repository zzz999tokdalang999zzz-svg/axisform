<!-- Promotional Modal Component -->
<div class="promo-modal-overlay" id="promoModal" style="display: none;">
    <div class="promo-modal-container">
        <div class="promo-modal-content" style="display: inline-block !important; width: auto !important; max-width: none !important;">
            <!-- Promo Image - Click to view promotions -->
            <?php if(isset($popup)): ?>
                <div style="position: relative; display: inline-block;">
                    <button class="promo-modal-close" onclick="event.preventDefault(); closePromoModal();" style="position: absolute !important; top: 8px !important; right: 8px !important;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                    <a href="<?php echo e($popup->link ?? route('products.index', ['sale' => 1])); ?>">
                        <img src="<?php echo e($popup->image_path); ?>" alt="<?php echo e($popup->title ?? 'Khuyến mãi đặc biệt'); ?>" class="promo-banner-img">
                    </a>
                    <!-- Close button positioned at top-right corner of image -->
                    
                </div>
            <?php else: ?>
                <div style="position: relative; display: inline-block;">
                    <a href="<?php echo e(route('products.index', ['sale' => 1])); ?>">
                        <img src="<?php echo e(asset('img/promo-banner.jpg')); ?>" alt="Khuyến mãi đặc biệt" class="promo-banner-img">
                    </a>
                    <!-- Close button positioned at top-right corner of image -->
                    <button class="promo-modal-close" onclick="event.preventDefault(); closePromoModal();" style="position: absolute !important; top: 8px !important; right: 8px !important;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
    /* Promo Modal Overlay */
    .promo-modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.75);
        z-index: 999999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        opacity: 0;
        transition: opacity 0.3s ease;
        backdrop-filter: blur(5px);
    }

    .promo-modal-overlay.show {
        opacity: 1;
    }

    /* Modal Container */
    .promo-modal-container {
        position: relative;
        background: transparent;
        border-radius: 20px;
        overflow: visible;
        transform: scale(0.9);
        transition: transform 0.3s ease;
        box-shadow: none;
        display: inline-block;
    }

    .promo-modal-overlay.show .promo-modal-container {
        transform: scale(1);
    }

    /* Close Button */
    .promo-modal-close {
        position: absolute;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(10px);
        border: 2px solid rgba(255, 255, 255, 0.8);
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        z-index: 10;
        transition: all 0.3s ease;
    }

    .promo-modal-close:hover {
        background: rgba(0, 0, 0, 0.7);
        transform: rotate(90deg) scale(1.1);
    }

    .promo-modal-close svg {
        stroke: white;
        stroke-width: 3;
    }

    /* Modal Content */
    .promo-modal-content {
        position: relative !important;
        padding: 0;
        text-align: center;
        display: inline-block !important;
        width: auto !important;
    }

    /* Promo Banner Image */
    .promo-banner-img {
        max-width: 450px;
        width: auto;
        height: auto;
        display: block;
        cursor: pointer;
        border-radius: 20px;
    }



    /* CTA Button */
    .promo-cta-button {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 18px 50px;
        background: linear-gradient(135deg, #ff6b6b, #ee5a6f);
        color: white;
        text-decoration: none;
        border-radius: 50px;
        font-size: 18px;
        font-weight: 700;
        letter-spacing: 1px;
        transition: all 0.3s ease;
        box-shadow: 0 10px 30px rgba(238, 90, 111, 0.4);
        text-transform: uppercase;
    }

    .promo-cta-button:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 40px rgba(238, 90, 111, 0.5);
    }

    .promo-cta-button svg {
        transition: transform 0.3s ease;
    }

    .promo-cta-button:hover svg {
        transform: translateX(5px);
    }

    /* Terms */
    .promo-terms {
        margin-top: 20px;
        font-size: 12px;
        color: rgba(255, 255, 255, 0.8);
        font-style: italic;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .promo-modal-container {
            max-width: 90%;
        }

        .promo-modal-close {
            width: 32px;
            height: 32px;
            top: 10px;
            right: 10px;
        }
    }
</style>

<script>
    // Show promo modal on page load
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(function() {
            showPromoModal();
        }, 1000); // Show after 1 second
    });

    function showPromoModal() {
        const modal = document.getElementById('promoModal');
        if (modal) {
            modal.style.display = 'flex';
            setTimeout(() => {
                modal.classList.add('show');
            }, 10);
            document.body.style.overflow = 'hidden';
        }
    }

    function closePromoModal() {
        const modal = document.getElementById('promoModal');
        if (modal) {
            modal.classList.remove('show');
            setTimeout(() => {
                modal.style.display = 'none';
                document.body.style.overflow = '';
            }, 300);
        }
    }

    // Close on overlay click
    document.addEventListener('click', function(e) {
        const modal = document.getElementById('promoModal');
        if (modal && e.target === modal) {
            closePromoModal();
        }
    });

    // Close on ESC key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closePromoModal();
        }
    });
</script>
<?php /**PATH D:\laravel-app - Copy - Copy\resources\views/components/promo-modal.blade.php ENDPATH**/ ?>