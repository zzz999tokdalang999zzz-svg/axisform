<div class="admin-breadcrumb">
    <a href="<?php echo e(route('admin.dashboard')); ?>" class="breadcrumb-item">
        <i class="bi bi-house-door"></i>
        Dashboard
    </a>
    <?php if(isset($items) && count($items) > 0): ?>
        <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <span class="breadcrumb-separator">›</span>
            <?php if(isset($item['url'])): ?>
                <a href="<?php echo e($item['url']); ?>" class="breadcrumb-item"><?php echo e($item['label']); ?></a>
            <?php else: ?>
                <span class="breadcrumb-item active"><?php echo e($item['label']); ?></span>
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>
</div>

<style>
    .admin-breadcrumb {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 12px 20px;
        background: #1e293b;
        border-radius: 8px;
        margin-bottom: 24px;
        border: 1px solid #334155;
    }

    .breadcrumb-item {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #94a3b8;
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
        transition: color 0.2s;
    }

    .breadcrumb-item:hover {
        color: #f59e0b;
    }

    .breadcrumb-item.active {
        color: #e2e8f0;
        cursor: default;
    }

    .breadcrumb-separator {
        color: #475569;
        font-size: 18px;
        user-select: none;
    }

    .breadcrumb-item svg {
        flex-shrink: 0;
    }
</style>
<?php /**PATH D:\laravel-app - Copy - Copy\resources\views/admin/partials/breadcrumb.blade.php ENDPATH**/ ?>