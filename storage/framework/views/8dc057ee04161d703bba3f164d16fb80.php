

<?php $__env->startSection('title', 'Quản Lý Sản Phẩm - Admin'); ?>

<?php $__env->startSection('content'); ?>

<?php echo $__env->make('admin.partials.breadcrumb', ['items' => [
    ['label' => 'Quản lý sản phẩm']
]], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<div class="admin-header">
    <h1 class="admin-title">📦 Quản Lý Sản Phẩm</h1>
</div>

<?php if(session('success')): ?>
<div class="alert alert-success">
    ✅ <?php echo e(session('success')); ?>

</div>
<?php endif; ?>

<?php
    $totalCount = \App\Models\Product::count();
    $outOfStock = \App\Models\Product::where('so_luong', 0)->count();
    $lowStock = \App\Models\Product::whereBetween('so_luong', [1, 5])->count();
    $inStock = \App\Models\Product::where('so_luong', '>', 5)->count();
?>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px;">
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #3b82f6, #2563eb);">📦</div>
        <div class="stat-content">
            <div class="stat-value"><?php echo e(number_format($totalCount)); ?></div>
            <div class="stat-label">Tổng sản phẩm</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #10b981, #059669);">✅</div>
        <div class="stat-content">
            <div class="stat-value"><?php echo e(number_format($inStock)); ?></div>
            <div class="stat-label">Còn hàng (>5)</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #f59e0b, #d97706);">⚠️</div>
        <div class="stat-content">
            <div class="stat-value"><?php echo e(number_format($lowStock)); ?></div>
            <div class="stat-label">Sắp hết (1-5)</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #ef4444, #dc2626);">❌</div>
        <div class="stat-content">
            <div class="stat-value"><?php echo e(number_format($outOfStock)); ?></div>
            <div class="stat-label">Hết hàng / Ngưng KD</div>
        </div>
    </div>
</div>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <div>
            <h2 style="font-size: 20px; font-weight: 600; margin-bottom: 4px;">Danh sách sản phẩm</h2>
            <p style="color: var(--text-muted); font-size: 14px;">Tổng: <?php echo e($products->total()); ?> sản phẩm</p>
        </div>
        <div style="display: flex; gap: 12px;">
            <a href="<?php echo e(route('admin.inventory')); ?>" class="btn btn-secondary">
                📊 Quản lý tồn kho
            </a>
            <a href="<?php echo e(route('admin.products.archived')); ?>" class="btn btn-secondary">
                🗑️ Sản phẩm đã xóa
            </a>
            <a href="<?php echo e(route('products.create')); ?>" class="btn btn-primary">
                ➕ Thêm sản phẩm
            </a>
        </div>
    </div>

    <div style="display: flex; gap: 12px; margin-bottom: 24px; flex-wrap: wrap;">
        <a href="<?php echo e(route('admin.products')); ?>" class="filter-tab <?php echo e(!request('stock_filter') ? 'active' : ''); ?>">
            Tất cả (<?php echo e($totalCount); ?>)
        </a>
        <a href="<?php echo e(route('admin.products', ['stock_filter' => 'out_of_stock'])); ?>" class="filter-tab filter-danger <?php echo e(request('stock_filter') == 'out_of_stock' ? 'active' : ''); ?>">
            ❌ Hết hàng (<?php echo e($outOfStock); ?>)
        </a>
        <a href="<?php echo e(route('admin.products', ['stock_filter' => 'low_stock'])); ?>" class="filter-tab filter-warning <?php echo e(request('stock_filter') == 'low_stock' ? 'active' : ''); ?>">
            ⚠️ Sắp hết (<?php echo e($lowStock); ?>)
        </a>
        <a href="<?php echo e(route('admin.products', ['stock_filter' => 'in_stock'])); ?>" class="filter-tab filter-success <?php echo e(request('stock_filter') == 'in_stock' ? 'active' : ''); ?>">
            ✅ Còn hàng (<?php echo e($inStock); ?>)
        </a>
    </div>

    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 80px;">Hình ảnh</th>
                    <th>Tên sản phẩm</th>
                    <th style="width: 120px;">Loại</th>
                    <th style="width: 120px;">Thương hiệu</th>
                    <th style="width: 120px;">Giá</th>
                    <th style="width: 100px;">Tồn kho</th>
                    <th style="width: 120px;">Hiển thị</th>
                    <th style="width: 200px; text-align: center;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td>
                            <?php
                                $imageUrl = get_product_image_url($product->anh_sanpham, 'thumbnail');
                            ?>
                            <img src="<?php echo e($imageUrl); ?>" alt="<?php echo e($product->ten_sanpham); ?>" class="product-image" loading="lazy" width="60" height="60">
                        </td>
                        <td>
                            <div style="font-weight: 600;"><?php echo e($product->ten_sanpham); ?></div>
                            <div style="color: var(--text-muted); font-size: 13px;">ID: #<?php echo e($product->id); ?></div>
                        </td>
                        <td>
                            <span class="badge badge-secondary"><?php echo e($product->loai_sanpham); ?></span>
                        </td>
                        <td>
                            <span class="badge badge-secondary"><?php echo e($product->thuong_hieu); ?></span>
                        </td>
                        <td>
                            <strong style="color: var(--primary);"><?php echo e(number_format($product->gia)); ?>đ</strong>
                        </td>
                        <td>
                            <?php
                                $stockClass = 'stock-good';
                                $stockIcon = '✅';
                                $stockText = 'Còn hàng';
                                
                                if($product->so_luong == 0) {
                                    $stockClass = 'stock-out';
                                    $stockIcon = '❌';
                                    $stockText = 'HẾT HÀNG';
                                } elseif($product->so_luong <= 5) {
                                    $stockClass = 'stock-low';
                                    $stockIcon = '⚠️';
                                    $stockText = 'Sắp hết';
                                }
                            ?>
                            <div class="stock-badge <?php echo e($stockClass); ?>">
                                <span class="stock-icon"><?php echo e($stockIcon); ?></span>
                                <div class="stock-info">
                                    <div class="stock-number"><?php echo e($product->so_luong); ?></div>
                                    <div class="stock-label"><?php echo e($stockText); ?></div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <?php if($product->loai_hien_thi == 'ban_chay'): ?>
                                <span class="badge badge-info">Bán chạy</span>
                            <?php elseif($product->loai_hien_thi == 'goi_y'): ?>
                                <span class="badge badge-success">Gợi ý</span>
                            <?php elseif($product->loai_hien_thi == 'ca_hai'): ?>
                                <span class="badge badge-primary">Cả hai</span>
                            <?php else: ?>
                                <span class="badge badge-secondary">Thường</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="<?php echo e(route('products.show', $product->id)); ?>" class="btn-action btn-info">
                                    👁️ Xem
                                </a>
                                <a href="<?php echo e(route('products.edit', $product->id)); ?>" class="btn-action btn-edit">
                                    ✏️ Sửa
                                </a>
                                <form action="<?php echo e(route('products.destroy', $product->id)); ?>" method="POST" onsubmit="return confirm('Xác nhận xóa sản phẩm này?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn-action btn-delete">
                                        🗑️ Xóa
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 40px; color: var(--text-muted);">
                            Chưa có sản phẩm nào
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div style="margin-top: 24px;">
        <?php echo e($products->links()); ?>

    </div>
</div>

<?php $__env->stopSection(); ?>

<style>
.stat-card {
    background: var(--card-bg);
    border: 1px solid var(--border-color);
    border-radius: 12px;
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 16px;
    transition: all 0.2s;
}

.stat-card:hover {
    transform: translateY(-2px);
    border-color: var(--primary);
}

.stat-icon {
    width: 56px;
    height: 56px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
}

.stat-content {
    flex: 1;
}

.stat-value {
    font-size: 28px;
    font-weight: 700;
    color: var(--text-primary);
    line-height: 1.2;
}

.stat-label {
    font-size: 13px;
    color: var(--text-muted);
    margin-top: 4px;
}

.filter-tab {
    padding: 10px 20px;
    border-radius: 8px;
    background: var(--card-bg);
    border: 1px solid var(--border-color);
    color: var(--text-primary);
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.2s;
}

.filter-tab:hover {
    background: var(--hover-bg);
    border-color: var(--primary);
}

.filter-tab.active {
    background: var(--primary);
    border-color: var(--primary);
    color: white;
}

.filter-tab.filter-danger.active {
    background: #ef4444;
    border-color: #ef4444;
}

.filter-tab.filter-warning.active {
    background: #f59e0b;
    border-color: #f59e0b;
}

.filter-tab.filter-success.active {
    background: #10b981;
    border-color: #10b981;
}

.stock-badge {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 8px 12px;
    border-radius: 8px;
    border: 2px solid;
}

.stock-badge.stock-good {
    background: rgba(16, 185, 129, 0.1);
    border-color: #10b981;
}

.stock-badge.stock-low {
    background: rgba(245, 158, 11, 0.1);
    border-color: #f59e0b;
}

.stock-badge.stock-out {
    background: rgba(239, 68, 68, 0.1);
    border-color: #ef4444;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0%, 100% {
        opacity: 1;
    }
    50% {
        opacity: 0.7;
    }
}

.stock-icon {
    font-size: 20px;
}

.stock-info {
    display: flex;
    flex-direction: column;
    line-height: 1.2;
}

.stock-number {
    font-size: 18px;
    font-weight: 700;
    color: var(--text-primary);
}

.stock-label {
    font-size: 11px;
    color: var(--text-muted);
    text-transform: uppercase;
    font-weight: 600;
}

.stock-out .stock-number,
.stock-out .stock-label {
    color: #ef4444;
}

.stock-low .stock-number {
    color: #f59e0b;
}

.stock-good .stock-number {
    color: #10b981;
}

.action-buttons {
    display: flex;
    flex-direction: column;
    gap: 6px;
    align-items: stretch;
}

.action-buttons form {
    width: 100%;
}

.btn-action {
    padding: 8px 16px;
    font-size: 13px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 500;
    transition: all 0.2s;
    width: 100%;
    text-align: center;
    text-decoration: none;
    display: block;
    white-space: nowrap;
}

.btn-info {
    background: #0ea5e9;
    color: white;
}

.btn-info:hover {
    background: #0284c7;
    transform: translateY(-1px);
}

.btn-edit {
    background: #f59e0b;
    color: white;
}

.btn-edit:hover {
    background: #d97706;
    transform: translateY(-1px);
}

.btn-delete {
    background: #ef4444;
    color: white;
}

.btn-delete:hover {
    background: #dc2626;
    transform: translateY(-1px);
}
</style>


<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laravel-app - Copy - Copy\resources\views/admin/products.blade.php ENDPATH**/ ?>