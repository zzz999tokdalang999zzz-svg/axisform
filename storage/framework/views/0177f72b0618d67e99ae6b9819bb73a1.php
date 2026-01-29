

<?php $__env->startSection('title', 'Quản lý hình ảnh'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="page-header mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="page-title">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                        <circle cx="8.5" cy="8.5" r="1.5"></circle>
                        <polyline points="21 15 16 10 5 21"></polyline>
                    </svg>
                    Quản lý hình ảnh
                </h2>
                <p class="text-muted mb-0">Quản lý banner, popup và hình ảnh khuyến mãi</p>
            </div>
            <a href="<?php echo e(route('admin.images.create')); ?>" class="btn btn-primary btn-lg" style="background: #20883d; border: none;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="16"></line>
                    <line x1="8" y1="12" x2="16" y2="12"></line>
                </svg>
                Thêm hình ảnh mới
            </a>
        </div>
    </div>

    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 8px;">
                <polyline points="20 6 9 17 4 12"></polyline>
            </svg>
            <?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 8px;">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="15" y1="9" x2="9" y2="15"></line>
                <line x1="9" y1="9" x2="15" y2="15"></line>
            </svg>
            <?php echo e(session('error')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Hero Banners -->
    <div class="image-section-card mb-4">
        <div class="section-header banner-header">
            <div class="section-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2" y="7" width="20" height="15" rx="2" ry="2"></rect>
                    <polyline points="17 2 12 7 7 2"></polyline>
                </svg>
            </div>
            <div>
                <h5 class="section-title">Banner trang chủ</h5>
                <p class="section-subtitle">Slider hiển thị trên trang chủ (khuyến nghị: 1920x600px)</p>
            </div>
        </div>
        <div class="section-body">
            <?php if($banners->count() > 0): ?>
                <div class="image-grid">
                    <?php $__currentLoopData = $banners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $banner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="image-card">
                            <div class="image-preview">
                                <img src="<?php echo e($banner->image_path); ?>" alt="<?php echo e($banner->title); ?>">
                                <div class="image-overlay">
                                    <span class="badge-order"><?php echo e($banner->order); ?></span>
                                    <span class="badge-status <?php echo e($banner->is_active ? 'active' : 'inactive'); ?>">
                                        <?php echo e($banner->is_active ? 'Đang hiển thị' : 'Đã ẩn'); ?>

                                    </span>
                                </div>
                            </div>
                            <div class="image-info">
                                <h6 class="image-title"><?php echo e($banner->title ?: $banner->key); ?></h6>
                                <p class="image-meta">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path>
                                        <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path>
                                    </svg>
                                    <?php echo e($banner->link ? Str::limit($banner->link, 30) : 'Không có link'); ?>

                                </p>
                            </div>
                            <div class="image-actions">
                                <form action="<?php echo e(route('admin.images.toggle', $banner)); ?>" method="POST" class="d-inline">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PATCH'); ?>
                                    <button type="submit" class="action-btn <?php echo e($banner->is_active ? 'success' : 'secondary'); ?>" title="<?php echo e($banner->is_active ? 'Ẩn banner' : 'Hiện banner'); ?>">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <?php if($banner->is_active): ?>
                                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            <?php else: ?>
                                                <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                                                <line x1="1" y1="1" x2="23" y2="23"></line>
                                            <?php endif; ?>
                                        </svg>
                                    </button>
                                </form>
                                <a href="<?php echo e(route('admin.images.edit', $banner)); ?>" class="action-btn warning" title="Chỉnh sửa">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                    </svg>
                                </a>
                                <form action="<?php echo e(route('admin.images.destroy', $banner)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc muốn xóa banner này?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="action-btn danger" title="Xóa">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <polyline points="3 6 5 6 21 6"></polyline>
                                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                            <line x1="10" y1="11" x2="10" y2="17"></line>
                                            <line x1="14" y1="11" x2="14" y2="17"></line>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                        <circle cx="8.5" cy="8.5" r="1.5"></circle>
                        <polyline points="21 15 16 10 5 21"></polyline>
                    </svg>
                    <p>Chưa có banner nào. Hãy thêm banner đầu tiên!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Popup Promotion -->
    <div class="image-section-card mb-4">
        <div class="section-header popup-header">
            <div class="section-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                    <line x1="9" y1="9" x2="15" y2="9"></line>
                    <line x1="9" y1="15" x2="15" y2="15"></line>
                </svg>
            </div>
            <div>
                <h5 class="section-title">Popup quảng cáo</h5>
                <p class="section-subtitle">Popup hiển thị khi vào trang chủ (khuyến nghị: 800x600px)</p>
            </div>
        </div>
        <div class="section-body">
            <?php if($popup): ?>
                <div class="popup-preview">
                    <div class="popup-image">
                        <img src="<?php echo e($popup->image_path); ?>" alt="<?php echo e($popup->title); ?>">
                        <span class="badge-status <?php echo e($popup->is_active ? 'active' : 'inactive'); ?>">
                            <?php echo e($popup->is_active ? 'Đang hiển thị' : 'Đã ẩn'); ?>

                        </span>
                    </div>
                    <div class="popup-details">
                        <h5><?php echo e($popup->title ?: $popup->key); ?></h5>
                        <div class="detail-item">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path>
                                <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path>
                            </svg>
                            <span><?php echo e($popup->link ?: 'Không có link'); ?></span>
                        </div>
                        <div class="popup-actions">
                            <form action="<?php echo e(route('admin.images.toggle', $popup)); ?>" method="POST" class="d-inline">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PATCH'); ?>
                                <button type="submit" class="action-btn <?php echo e($popup->is_active ? 'success' : 'secondary'); ?>">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <?php if($popup->is_active): ?>
                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                            <circle cx="12" cy="12" r="3"></circle>
                                        <?php else: ?>
                                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                                            <line x1="1" y1="1" x2="23" y2="23"></line>
                                        <?php endif; ?>
                                    </svg>
                                    <?php echo e($popup->is_active ? 'Ẩn popup' : 'Hiện popup'); ?>

                                </button>
                            </form>
                            <a href="<?php echo e(route('admin.images.edit', $popup)); ?>" class="action-btn warning">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                </svg>
                                Chỉnh sửa
                            </a>
                            <form action="<?php echo e(route('admin.images.destroy', $popup)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc muốn xóa popup này?')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="action-btn danger">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="3 6 5 6 21 6"></polyline>
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                    </svg>
                                    Xóa
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                        <line x1="9" y1="9" x2="15" y2="9"></line>
                        <line x1="9" y1="15" x2="15" y2="15"></line>
                    </svg>
                    <p>Chưa có popup quảng cáo. Hãy tạo popup để thu hút khách hàng!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
    .page-header {
        background: #7f9aa4;
        padding: 2rem;
        border-radius: 12px;
        color: white;
        margin-bottom: 2rem;
    }

    .page-title {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 1.75rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .page-title svg {
        stroke: white;
    }

    .image-section-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        overflow: hidden;
    }

    .section-header {
        padding: 1.5rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        border-bottom: 1px solid #e5e7eb;
    }

    .banner-header { background: #7f9aa4; color: white; }
    .popup-header { background: #7f9aa4; color: white; }
    .flashsale-header { background: #7f9aa4; color: white; }

    .section-icon {
        width: 48px;
        height: 48px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .section-icon svg {
        stroke: white;
    }

    .section-title {
        font-size: 1.25rem;
        font-weight: 700;
        margin: 0;
    }

    .section-subtitle {
        font-size: 0.875rem;
        opacity: 0.9;
        margin: 0;
    }

    .section-body {
        padding: 1.5rem;
    }

    .image-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 1.5rem;
    }

    .image-card {
        background: #f9fafb;
        border-radius: 12px;
        overflow: hidden;
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .image-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 16px rgba(0,0,0,0.12);
    }

    .image-preview {
        position: relative;
        padding-top: 56.25%;
        overflow: hidden;
        background: #e5e7eb;
    }

    .image-preview img {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .image-overlay {
        position: absolute;
        top: 12px;
        left: 12px;
        right: 12px;
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
    }

    .badge-order {
        background: rgba(0, 0, 0, 0.7);
        color: white;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.875rem;
        font-weight: 600;
    }

    .badge-status {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .badge-status.active {
        background: #10b981;
        color: white;
    }

    .badge-status.inactive {
        background: #6b7280;
        color: white;
    }

    .image-info {
        padding: 1rem;
    }

    .image-title {
        font-size: 1rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: #111827;
    }

    .image-meta {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 0.875rem;
        color: #6b7280;
        margin: 0;
    }

    .image-meta svg {
        flex-shrink: 0;
        stroke: #9ca3af;
    }

    .image-actions {
        padding: 1rem;
        display: flex;
        gap: 0.5rem;
        border-top: 1px solid #e5e7eb;
    }

    .action-btn {
        flex: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 0.5rem 1rem;
        border: none;
        border-radius: 8px;
        font-size: 0.875rem;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s;
    }

    .action-btn.success {
        background: #10b981;
        color: white;
    }

    .action-btn.success:hover {
        background: #059669;
    }

    .action-btn.secondary {
        background: #6b7280;
        color: white;
    }

    .action-btn.secondary:hover {
        background: #4b5563;
    }

    .action-btn.warning {
        background: #f59e0b;
        color: white;
    }

    .action-btn.warning:hover {
        background: #d97706;
    }

    .action-btn.danger {
        background: #ef4444;
        color: white;
    }

    .action-btn.danger:hover {
        background: #dc2626;
    }

    .popup-preview {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 2rem;
        align-items: start;
    }

    .popup-image {
        position: relative;
        border-radius: 12px;
        overflow: hidden;
        background: #f3f4f6;
    }

    .popup-image img {
        width: 100%;
        height: auto;
        display: block;
    }

    .popup-image .badge-status {
        position: absolute;
        top: 12px;
        right: 12px;
    }

    .popup-details h5 {
        font-size: 1.25rem;
        font-weight: 700;
        margin-bottom: 1rem;
        color: #111827;
    }

    .detail-item {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 0.75rem;
        background: #f9fafb;
        border-radius: 8px;
        margin-bottom: 1rem;
        font-size: 0.875rem;
        color: #6b7280;
    }

    .detail-item svg {
        flex-shrink: 0;
        stroke: #9ca3af;
    }

    .popup-actions {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        color: #9ca3af;
    }

    .empty-state svg {
        margin-bottom: 1rem;
        stroke: #d1d5db;
    }

    .empty-state p {
        font-size: 1rem;
        margin: 0;
    }

    @media (max-width: 768px) {
        .image-grid {
            grid-template-columns: 1fr;
        }

        .popup-preview {
            grid-template-columns: 1fr;
        }

        .page-header .d-flex {
            flex-direction: column;
            gap: 1rem;
        }
    }
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laravel-app - Copy - Copy\resources\views/admin/images/index.blade.php ENDPATH**/ ?>