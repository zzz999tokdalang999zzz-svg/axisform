

<?php $__env->startSection('title', 'Quản lý Flash Sale'); ?>

<?php $__env->startSection('page-title', 'Flash Sale'); ?>

<?php $__env->startSection('content'); ?>
<style>
    .flash-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 32px;
    }
    
    .flash-header-left {
        display: flex;
        align-items: center;
        gap: 16px;
    }
    
    .flash-icon {
        width: 56px;
        height: 56px;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        color: white;
    }
    
    .flash-header-content h1 {
        font-size: 28px;
        font-weight: 700;
        color: #0f172a;
        margin: 0;
    }
    
    .flash-header-content p {
        font-size: 14px;
        color: #64748b;
        margin: 4px 0 0 0;
    }
    
    .stats-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 20px;
        margin-bottom: 32px;
    }
    
    .stat-card-modern {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 24px;
        transition: all 0.2s ease;
    }
    
    .stat-card-modern:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        transform: translateY(-2px);
    }
    
    .stat-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
    }
    
    .stat-icon-box {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }
    
    .stat-icon-box.ongoing {
        background: rgba(16, 185, 129, 0.1);
        color: #10b981;
    }
    
    .stat-icon-box.upcoming {
        background: rgba(59, 130, 246, 0.1);
        color: #3b82f6;
    }
    
    .stat-icon-box.total {
        background: rgba(100, 116, 139, 0.1);
        color: #64748b;
    }
    
    .stat-number {
        font-size: 36px;
        font-weight: 700;
        color: #0f172a;
        line-height: 1;
        margin-bottom: 8px;
    }
    
    .stat-label {
        font-size: 14px;
        color: #64748b;
        font-weight: 500;
    }
    
    .table-wrapper {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        overflow: hidden;
    }
    
    .table-header {
        padding: 20px 24px;
        border-bottom: 1px solid #e2e8f0;
        background: #f8fafc;
    }
    
    .table-title {
        font-size: 16px;
        font-weight: 600;
        color: #0f172a;
        margin: 0;
    }
    
    .flash-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .flash-table thead {
        background: #f8fafc;
    }
    
    .flash-table th {
        padding: 16px 24px;
        text-align: left;
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .flash-table td {
        padding: 20px 24px;
        border-bottom: 1px solid #e2e8f0;
        font-size: 14px;
        color: #0f172a;
        vertical-align: middle;
    }
    
    .flash-table tbody tr {
        transition: all 0.2s ease;
    }
    
    .flash-table tbody tr:hover {
        background: #f8fafc;
    }
    
    .product-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .product-image {
        width: 56px;
        height: 56px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
    }
    
    .product-details {
        flex: 1;
        min-width: 0;
    }
    
    .product-name {
        font-weight: 600;
        color: #0f172a;
        margin-bottom: 4px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    
    .product-price {
        font-size: 13px;
        color: #64748b;
    }
    
    .discount-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 8px 14px;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        border-radius: 8px;
        font-weight: 700;
        font-size: 15px;
    }
    
    .time-info {
        font-size: 13px;
        color: #475569;
    }
    
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
    }
    
    .status-badge.ongoing {
        background: rgba(16, 185, 129, 0.1);
        color: #10b981;
    }
    
    .status-badge.upcoming {
        background: rgba(59, 130, 246, 0.1);
        color: #3b82f6;
    }
    
    .status-badge.ended {
        background: rgba(100, 116, 139, 0.1);
        color: #64748b;
    }
    
    .status-badge.inactive {
        background: rgba(239, 68, 68, 0.1);
        color: #ef4444;
        margin-left: 4px;
    }
    
    .action-btns {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .action-btn {
        width: 36px;
        height: 36px;
        border: none;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s ease;
        font-size: 16px;
        text-decoration: none;
    }
    
    .action-btn.edit {
        background: rgba(59, 130, 246, 0.1);
        color: #3b82f6;
    }
    
    .action-btn.edit:hover {
        background: #3b82f6;
        color: white;
    }
    
    .action-btn.toggle {
        background: rgba(245, 158, 11, 0.1);
        color: #f59e0b;
    }
    
    .action-btn.toggle:hover {
        background: #f59e0b;
        color: white;
    }
    
    .action-btn.toggle.active {
        background: rgba(16, 185, 129, 0.1);
        color: #10b981;
    }
    
    .action-btn.toggle.active:hover {
        background: #10b981;
        color: white;
    }
    
    .action-btn.delete {
        background: rgba(239, 68, 68, 0.1);
        color: #ef4444;
    }
    
    .action-btn.delete:hover {
        background: #ef4444;
        color: white;
    }
    
    .empty-state {
        text-align: center;
        padding: 60px 24px;
    }
    
    .empty-icon {
        font-size: 64px;
        color: #cbd5e1;
        margin-bottom: 16px;
    }
    
    .empty-text {
        font-size: 16px;
        color: #64748b;
        margin: 0;
    }
</style>

<div class="flash-header">
    <div class="flash-header-left">
        <div class="flash-icon">
            <i class="bi bi-lightning-charge-fill"></i>
        </div>
        <div class="flash-header-content">
            <h1>Flash Sale</h1>
            <p>Quản lý chương trình giảm giá đặc biệt cho sản phẩm</p>
        </div>
    </div>
    <a href="<?php echo e(route('admin.flash-sales.create')); ?>" class="btn btn-success">
        <i class="bi bi-plus-circle"></i>
        Tạo Flash Sale
    </a>
</div>

<div class="stats-cards">
    <div class="stat-card-modern">
        <div class="stat-card-header">
            <div class="stat-icon-box ongoing">
                <i class="bi bi-lightning-charge-fill"></i>
            </div>
        </div>
        <div class="stat-number"><?php echo e($ongoingCount); ?></div>
        <div class="stat-label">Đang diễn ra</div>
    </div>
    
    <div class="stat-card-modern">
        <div class="stat-card-header">
            <div class="stat-icon-box upcoming">
                <i class="bi bi-clock-history"></i>
            </div>
        </div>
        <div class="stat-number"><?php echo e($upcomingCount); ?></div>
        <div class="stat-label">Sắp diễn ra</div>
    </div>
    
    <div class="stat-card-modern">
        <div class="stat-card-header">
            <div class="stat-icon-box total">
                <i class="bi bi-list-check"></i>
            </div>
        </div>
        <div class="stat-number"><?php echo e($flashSales->total()); ?></div>
        <div class="stat-label">Tổng chương trình</div>
    </div>
</div>

<div class="table-wrapper">
    <div class="table-header">
        <h2 class="table-title">Danh sách Flash Sale</h2>
    </div>
    <table class="flash-table">
        <thead>
            <tr>
                <th>Sản phẩm</th>
                <th>Giảm giá</th>
                <th>Thời gian bắt đầu</th>
                <th>Thời gian kết thúc</th>
                <th>Trạng thái</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $flashSales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $flashSale): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td>
                    <div class="product-info">
                        <img src="<?php echo e($flashSale->product->anh_sanpham); ?>" 
                             alt="<?php echo e($flashSale->product->ten_sanpham); ?>"
                             class="product-image">
                        <div class="product-details">
                            <div class="product-name" title="<?php echo e($flashSale->product->ten_sanpham); ?>">
                                <?php echo e($flashSale->product->ten_sanpham); ?>

                            </div>
                            <div class="product-price"><?php echo e(number_format($flashSale->product->gia)); ?>₫</div>
                        </div>
                    </div>
                </td>
                <td>
                    <span class="discount-badge">
                        <i class="bi bi-percent"></i>
                        <?php echo e(number_format($flashSale->discount_percentage, 0)); ?>

                    </span>
                </td>
                <td>
                    <div class="time-info">
                        <div style="font-weight: 600; color: #0f172a; margin-bottom: 2px;">
                            <?php echo e($flashSale->start_time->format('d/m/Y')); ?>

                        </div>
                        <div><?php echo e($flashSale->start_time->format('H:i')); ?></div>
                    </div>
                </td>
                <td>
                    <div class="time-info">
                        <div style="font-weight: 600; color: #0f172a; margin-bottom: 2px;">
                            <?php echo e($flashSale->end_time->format('d/m/Y')); ?>

                        </div>
                        <div><?php echo e($flashSale->end_time->format('H:i')); ?></div>
                    </div>
                </td>
                <td>
                    <div style="display: flex; align-items: center; gap: 4px; flex-wrap: wrap;">
                        <?php if($flashSale->isOngoing()): ?>
                            <span class="status-badge ongoing">
                                <i class="bi bi-lightning-fill"></i>
                                Đang diễn ra
                            </span>
                        <?php elseif($flashSale->start_time > now()): ?>
                            <span class="status-badge upcoming">
                                <i class="bi bi-clock"></i>
                                Sắp diễn ra
                            </span>
                        <?php else: ?>
                            <span class="status-badge ended">
                                <i class="bi bi-check-circle"></i>
                                Đã kết thúc
                            </span>
                        <?php endif; ?>
                        
                        <?php if(!$flashSale->is_active): ?>
                            <span class="status-badge inactive">
                                <i class="bi bi-x-circle"></i>
                                Vô hiệu
                            </span>
                        <?php endif; ?>
                    </div>
                </td>
                <td>
                    <div class="action-btns">
                        <a href="<?php echo e(route('admin.flash-sales.edit', $flashSale->id)); ?>" 
                           class="action-btn edit" 
                           title="Chỉnh sửa">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                        
                        <form action="<?php echo e(route('admin.flash-sales.toggle', $flashSale->id)); ?>" 
                              method="POST" 
                              style="display: inline;">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('PATCH'); ?>
                            <button type="submit" 
                                    class="action-btn toggle <?php echo e($flashSale->is_active ? '' : 'active'); ?>" 
                                    title="<?php echo e($flashSale->is_active ? 'Vô hiệu hóa' : 'Kích hoạt'); ?>">
                                <i class="bi bi-<?php echo e($flashSale->is_active ? 'pause-circle-fill' : 'play-circle-fill'); ?>"></i>
                            </button>
                        </form>
                        
                        <form action="<?php echo e(route('admin.flash-sales.destroy', $flashSale->id)); ?>" 
                              method="POST" 
                              style="display: inline;"
                              onsubmit="return confirm('Bạn có chắc chắn muốn xóa Flash Sale này?')">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="action-btn delete" title="Xóa">
                                <i class="bi bi-trash3-fill"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="6">
                    <div class="empty-state">
                        <div class="empty-icon">
                            <i class="bi bi-lightning-charge"></i>
                        </div>
                        <p class="empty-text">Chưa có Flash Sale nào. Hãy tạo Flash Sale đầu tiên!</p>
                    </div>
                </td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
    
    <?php if($flashSales->hasPages()): ?>
    <div style="padding: 20px 24px; border-top: 1px solid #e2e8f0;">
        <?php echo e($flashSales->links()); ?>

    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laravel-app - Copy - Copy\resources\views/admin/flash-sales/index.blade.php ENDPATH**/ ?>