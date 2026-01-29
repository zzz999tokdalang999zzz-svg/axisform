

<?php $__env->startSection('title', 'Tạo Flash Sale'); ?>

<?php $__env->startSection('content'); ?>
<div class="admin-header">
    <div>
        <h1 class="admin-title">⚡ Tạo Flash Sale Mới</h1>
        <p class="admin-subtitle">Chọn sản phẩm và thiết lập thời gian Flash Sale</p>
    </div>
    <a href="<?php echo e(route('admin.flash-sales.index')); ?>" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Quay lại
    </a>
</div>

<?php if($errors->any()): ?>
<div class="alert alert-danger">
    <ul style="margin: 0; padding-left: 20px;">
        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li><?php echo e($error); ?></li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul>
</div>
<?php endif; ?>

<form action="<?php echo e(route('admin.flash-sales.store')); ?>" method="POST">
    <?php echo csrf_field(); ?>
    
    <div class="admin-card" style="margin-bottom: 24px;">
        <h3 style="margin-bottom: 20px; color: #1a202c;">
            <i class="bi bi-box-seam"></i> Chọn sản phẩm
        </h3>
        
        <div class="form-group">
            <label class="form-label">Tìm kiếm sản phẩm</label>
            <input type="text" id="searchProduct" class="form-control" placeholder="Nhập tên sản phẩm để tìm kiếm...">
        </div>
        
        <div style="max-height: 400px; overflow-y: auto; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px;">
            <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <label class="product-checkbox-item">
                <input type="checkbox" name="product_ids[]" value="<?php echo e($product->id); ?>" class="product-checkbox">
                <div class="product-info">
                    <img src="<?php echo e($product->anh_sanpham); ?>" alt="<?php echo e($product->ten_sanpham); ?>">
                    <div class="product-details">
                        <div class="product-name"><?php echo e($product->ten_sanpham); ?></div>
                        <div class="product-price"><?php echo e(number_format($product->gia)); ?>₫</div>
                    </div>
                </div>
            </label>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div style="text-align: center; padding: 40px; color: #718096;">
                <i class="bi bi-inbox" style="font-size: 48px; opacity: 0.3;"></i>
                <p style="margin-top: 12px;">Tất cả sản phẩm đã có Flash Sale đang hoạt động</p>
            </div>
            <?php endif; ?>
        </div>
        
        <div style="margin-top: 12px; padding: 12px; background: #f7fafc; border-radius: 8px;">
            <span style="font-weight: 600; color: #2d3748;">Đã chọn: </span>
            <span id="selectedCount" style="color: #667eea; font-weight: 700;">0</span> sản phẩm
        </div>
    </div>
    
    <div class="admin-card" style="margin-bottom: 24px;">
        <h3 style="margin-bottom: 20px; color: #1a202c;">
            <i class="bi bi-percent"></i> Thiết lập giảm giá
        </h3>
        
        <div class="form-group">
            <label class="form-label">Phần trăm giảm giá *</label>
            <div style="position: relative;">
                <input type="number" 
                       name="discount_percentage" 
                       class="form-control" 
                       min="1" 
                       max="99" 
                       step="0.01"
                       value="<?php echo e(old('discount_percentage', 20)); ?>"
                       required
                       style="padding-right: 40px;">
                <span style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); color: #718096; font-weight: 600;">%</span>
            </div>
            <small style="color: #718096;">Nhập số từ 1 đến 99</small>
        </div>
    </div>
    
    <div class="admin-card" style="margin-bottom: 24px;">
        <h3 style="margin-bottom: 20px; color: #1a202c;">
            <i class="bi bi-calendar-event"></i> Thời gian Flash Sale
        </h3>
        
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Thời gian bắt đầu *</label>
                    <input type="datetime-local" 
                           name="start_time" 
                           class="form-control" 
                           value="<?php echo e(old('start_time', now()->format('Y-m-d\TH:i'))); ?>"
                           required>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Thời gian kết thúc *</label>
                    <input type="datetime-local" 
                           name="end_time" 
                           class="form-control" 
                           value="<?php echo e(old('end_time', now()->addDays(7)->format('Y-m-d\TH:i'))); ?>"
                           required>
                </div>
            </div>
        </div>
        
        <div style="margin-top: 12px; padding: 12px; background: #fef3c7; border-radius: 8px; border-left: 4px solid #f59e0b;">
            <i class="bi bi-info-circle" style="color: #f59e0b;"></i>
            <span style="color: #92400e; font-size: 14px;">Thời gian kết thúc phải sau thời gian bắt đầu</span>
        </div>
    </div>
    
    <div class="form-actions">
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-lightning-charge-fill"></i> Tạo Flash Sale
        </button>
        <a href="<?php echo e(route('admin.flash-sales.index')); ?>" class="btn btn-secondary">Hủy</a>
    </div>
</form>

<style>
.product-checkbox-item {
    display: flex;
    align-items: center;
    padding: 12px;
    border-bottom: 1px solid #f1f5f9;
    cursor: pointer;
    transition: background 0.2s;
}

.product-checkbox-item:hover {
    background: #f8fafc;
}

.product-checkbox-item:last-child {
    border-bottom: none;
}

.product-checkbox {
    margin-right: 12px;
    width: 18px;
    height: 18px;
    cursor: pointer;
}

.product-info {
    display: flex;
    align-items: center;
    gap: 12px;
    flex: 1;
}

.product-info img {
    width: 50px;
    height: 50px;
    object-fit: cover;
    border-radius: 8px;
}

.product-details {
    flex: 1;
}

.product-name {
    font-weight: 600;
    color: #1a202c;
    margin-bottom: 4px;
}

.product-price {
    font-size: 14px;
    color: #667eea;
    font-weight: 600;
}

.row {
    display: flex;
    gap: 20px;
    margin: 0 -10px;
}

.col-md-6 {
    flex: 1;
    padding: 0 10px;
}
</style>

<script>
// Count selected products
document.addEventListener('DOMContentLoaded', function() {
    const checkboxes = document.querySelectorAll('.product-checkbox');
    const counter = document.getElementById('selectedCount');
    
    function updateCount() {
        const checked = document.querySelectorAll('.product-checkbox:checked').length;
        counter.textContent = checked;
    }
    
    checkboxes.forEach(cb => {
        cb.addEventListener('change', updateCount);
    });
    
    // Search functionality
    const searchInput = document.getElementById('searchProduct');
    const productItems = document.querySelectorAll('.product-checkbox-item');
    
    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        
        productItems.forEach(item => {
            const productName = item.querySelector('.product-name').textContent.toLowerCase();
            if (productName.includes(searchTerm)) {
                item.style.display = 'flex';
            } else {
                item.style.display = 'none';
            }
        });
    });
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laravel-app - Copy - Copy\resources\views/admin/flash-sales/create.blade.php ENDPATH**/ ?>