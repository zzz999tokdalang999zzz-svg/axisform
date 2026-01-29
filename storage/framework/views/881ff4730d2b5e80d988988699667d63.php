<?php
    // $cart: associative array keyed by product id
?>
<div class="mini-cart">
    <?php if(empty($cart)): ?>
        <div class="mini-cart-empty" style="padding:30px;text-align:center;color:#999">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="margin:0 auto 10px">
                <circle cx="9" cy="21" r="1"></circle>
                <circle cx="20" cy="21" r="1"></circle>
                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
            </svg>
            <div>Giỏ hàng trống</div>
        </div>
    <?php else: ?>
        <ul style="list-style:none;padding:0;margin:0;max-height:400px;overflow-y:auto">
            <?php $__currentLoopData = $cart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li class="mini-cart-item" data-product-id="<?php echo e($id); ?>" style="display:flex;gap:12px;padding:12px 0;border-bottom:1px solid #f0f0f0;align-items:flex-start">
                    <?php
                        $imageUrl = $item['anh_sanpham'] ?? asset('img/placeholder.png');
                        if (!empty($item['anh_sanpham']) && strpos($item['anh_sanpham'], 'http') !== 0) {
                            $imageUrl = asset('img/products/' . $item['anh_sanpham']);
                        }
                    ?>
                    <img src="<?php echo e($imageUrl); ?>" alt="<?php echo e($item['ten_sanpham']); ?>" style="width:60px;height:60px;object-fit:cover;border-radius:8px;flex-shrink:0">
                    <div style="flex:1;min-width:0">
                        <div style="font-size:14px;font-weight:600;margin-bottom:8px;line-height:1.3"><?php echo e(Str::limit($item['ten_sanpham'], 40)); ?></div>
                        
                        <!-- Quantity Controls -->
                        <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px">
                            <div style="display:flex;align-items:center;border:1px solid #e5e5e5;border-radius:6px;overflow:hidden">
                                <button onclick="handleDecreaseQty(<?php echo e($id); ?>, <?php echo e($item['quantity']); ?>)" 
                                        class="mini-cart-qty-btn" 
                                        style="width:28px;height:28px;border:none;background:#fff;cursor:pointer;font-size:16px;font-weight:600;color:#666;transition:all 0.2s"
                                        onmouseover="this.style.background='#f5f5f5'"
                                        onmouseout="this.style.background='#fff'">−</button>
                                <span class="mini-cart-qty" data-product-id="<?php echo e($id); ?>" style="padding:0 12px;font-size:13px;font-weight:600;min-width:30px;text-align:center"><?php echo e($item['quantity']); ?></span>
                                <button onclick="handleIncreaseQty(<?php echo e($id); ?>, <?php echo e($item['quantity']); ?>)" 
                                        class="mini-cart-qty-btn" 
                                        style="width:28px;height:28px;border:none;background:#fff;cursor:pointer;font-size:16px;font-weight:600;color:#666;transition:all 0.2s"
                                        onmouseover="this.style.background='#f5f5f5'"
                                        onmouseout="this.style.background='#fff'">+</button>
                            </div>
                            <button onclick="handleRemoveItem(<?php echo e($id); ?>)" 
                                    style="padding:4px 8px;border:none;background:transparent;color:#999;cursor:pointer;font-size:12px;transition:color 0.2s"
                                    onmouseover="this.style.color='#e74c3c'"
                                    onmouseout="this.style.color='#999'">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polyline points="3 6 5 6 21 6"></polyline>
                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                </svg>
                            </button>
                        </div>
                        
                        <div class="mini-cart-item-price" data-product-id="<?php echo e($id); ?>" data-unit-price="<?php echo e($item['gia']); ?>" style="font-size:15px;font-weight:700;color:#1a1a1a"><?php echo e(number_format($item['gia'] * $item['quantity'], 0, ',', '.')); ?>₫</div>
                    </div>
                </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>

        <div style="display:flex;justify-content:space-between;align-items:center;margin-top:15px;padding-top:15px;border-top:2px solid #e5e5e5">
            <div style="font-size:16px;font-weight:600">Tổng cộng</div>
            <div class="mini-cart-total" style="font-size:18px;font-weight:700;color:#1a1a1a"><?php echo e(number_format($cartTotal, 0, ',', '.')); ?>₫</div>
        </div>

        <div style="margin-top:15px;display:flex;gap:10px">
            <a href="<?php echo e(route('cart.index')); ?>" class="btn" style="flex:1;padding:10px;text-align:center;background:white;color:#1a1a1a;border:2px solid #e5e5e5;border-radius:8px;text-decoration:none;font-weight:600;font-size:14px;transition:all 0.2s">Xem giỏ</a>
            <a href="<?php echo e(route('checkout.index')); ?>" class="btn" style="flex:1;padding:10px;text-align:center;background:#1a1a1a;color:white;border:2px solid #1a1a1a;border-radius:8px;text-decoration:none;font-weight:600;font-size:14px;transition:all 0.2s">Thanh toán</a>
        </div>
    <?php endif; ?>
</div>

<style>
    .mini-cart-item {
        transition: background 0.2s;
    }
    
    .mini-cart-item:hover {
        background: #f9f9f9;
    }
    
    .mini-cart ul::-webkit-scrollbar {
        width: 6px;
    }
    
    .mini-cart ul::-webkit-scrollbar-thumb {
        background: #ddd;
        border-radius: 3px;
    }
    
    .mini-cart ul::-webkit-scrollbar-track {
        background: #f5f5f5;
    }
</style>
<?php /**PATH D:\laravel-app - Copy - Copy\resources\views/cart/_mini.blade.php ENDPATH**/ ?>