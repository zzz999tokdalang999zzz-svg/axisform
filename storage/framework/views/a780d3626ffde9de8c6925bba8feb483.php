<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Admin Panel'); ?> - Interior Shop</title>
    
    <!-- Preconnect to external domains -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link rel="preconnect" href="https://res.cloudinary.com">
    <link rel="dns-prefetch" href="https://res.cloudinary.com">
    
    <!-- Fonts - with display swap for better performance -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Icons - preload -->
    <link rel="preload" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css"></noscript>
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #10b981;
            --primary-dark: #059669;
            --primary-light: #818cf8;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --info: #3b82f6;
            
            --bg-main: #f8fafc;
            --bg-card: #ffffff;
            --bg-sidebar: #1e293b;
            --bg-sidebar-hover: #334155;
            
            --text-primary: #0f172a;
            --text-secondary: #64748b;
            --text-sidebar: #e2e8f0;
            --text-sidebar-muted: #94a3b8;
            
            --border: #e2e8f0;
            --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
            --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1);
            --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1);
            
            --sidebar-width: 260px;
            --topbar-height: 70px;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--bg-main);
            color: var(--text-primary);
            line-height: 1.6;
        }

        /* ============= SIDEBAR ============= */
        .admin-sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: linear-gradient(180deg, #2c3e50 0%, #34495e 100%);
            color: white;
            overflow-y: auto;
            overflow-x: hidden;
            z-index: 1000;
            transition: transform 0.3s ease;
        }

        .admin-sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .admin-sidebar::-webkit-scrollbar-track {
            background: transparent;
        }

        .admin-sidebar::-webkit-scrollbar-thumb {
            background: var(--bg-sidebar-hover);
            border-radius: 3px;
        }

        .sidebar-header {
            padding: 24px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: var(--text-sidebar);
        }

        .sidebar-logo i {
            font-size: 32px;
            color: #ede6d8;
        }

        .sidebar-logo-text {
            font-size: 20px;
            font-weight: 700;
            letter-spacing: -0.5px;
            color: white;
        }

        .sidebar-nav {
            padding: 20px 0;
        }

        .nav-section-title {
            padding: 20px 20px 10px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text-sidebar-muted);
        }

        .nav-item {
            margin: 2px 12px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            text-decoration: none;
            color: rgba(255, 255, 255, 0.7);
            border-radius: 8px;
            transition: all 0.2s ease;
            font-size: 14px;
            font-weight: 500;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }

        .nav-link.active {
            background: rgba(52, 211, 153, 0.2);
            color: #34d399;
            border-left: 3px solid #34d399;
            padding-left: 13px;
        }

        .nav-link i {
            font-size: 18px;
            width: 20px;
            text-align: center;
        }

        .nav-badge {
            margin-left: auto;
            background: var(--danger);
            color: white;
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 11px;
            font-weight: 600;
        }

        /* ============= MAIN CONTENT ============= */
        .admin-main {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
        }

        /* ============= TOPBAR ============= */
        .admin-topbar {
            position: sticky;
            top: 0;
            height: var(--topbar-height);
            background: var(--bg-card);
            border-bottom: 1px solid var(--border);
            padding: 0 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            z-index: 100;
            box-shadow: var(--shadow-sm);
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .topbar-title {
            font-size: 24px;
            font-weight: 700;
            color: var(--text-primary);
        }

        .topbar-breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--text-secondary);
            font-size: 14px;
        }

        .topbar-breadcrumb i {
            font-size: 12px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .topbar-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border: none;
            background: var(--bg-main);
            color: var(--text-secondary);
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s ease;
            font-size: 18px;
        }

        .topbar-btn:hover {
            background: var(--primary);
            color: white;
        }

        .topbar-user {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px 12px;
            background: var(--bg-main);
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .topbar-user:hover {
            background: var(--primary-light);
            color: white;
        }

        .topbar-user img {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            object-fit: cover;
        }

        .topbar-user-info {
            display: flex;
            flex-direction: column;
        }

        .topbar-user-name {
            font-size: 14px;
            font-weight: 600;
        }

        .topbar-user-role {
            font-size: 12px;
            color: var(--text-secondary);
        }

        /* ============= CONTENT AREA ============= */
        .admin-content {
            padding: 32px;
        }

        /* ============= CARDS ============= */
        .card {
            background: var(--bg-card);
            border-radius: 12px;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .card-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .card-title {
            font-size: 18px;
            font-weight: 700;
            color: var(--text-primary);
        }

        .card-body {
            padding: 24px;
        }

        /* ============= STATS CARDS ============= */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: var(--bg-card);
            border-radius: 12px;
            padding: 24px;
            border: 1px solid var(--border);
            box-shadow: var(--shadow-sm);
            transition: all 0.2s ease;
        }

        .stat-card:hover {
            box-shadow: var(--shadow-md);
            transform: translateY(-2px);
        }

        .stat-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }

        .stat-card-title {
            font-size: 14px;
            color: var(--text-secondary);
            font-weight: 500;
        }

        .stat-card-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .stat-card-icon.primary { background: rgba(99, 102, 241, 0.1); color: var(--primary); }
        .stat-card-icon.success { background: rgba(16, 185, 129, 0.1); color: var(--success); }
        .stat-card-icon.warning { background: rgba(245, 158, 11, 0.1); color: var(--warning); }
        .stat-card-icon.danger { background: rgba(239, 68, 68, 0.1); color: var(--danger); }
        .stat-card-icon.info { background: rgba(59, 130, 246, 0.1); color: var(--info); }

        .stat-card-value {
            font-size: 32px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 4px;
        }

        .stat-card-change {
            font-size: 13px;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .stat-card-change.up { color: var(--success); }
        .stat-card-change.down { color: var(--danger); }

        /* ============= BUTTONS ============= */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
        }

        .btn i { font-size: 16px; }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            box-shadow: var(--shadow-md);
        }

        .btn-success {
            background: var(--success);
            color: white;
        }

        .btn-success:hover {
            background: #059669;
        }

        .btn-danger {
            background: var(--danger);
            color: white;
        }

        .btn-danger:hover {
            background: #dc2626;
        }

        .btn-warning {
            background: var(--warning);
            color: white;
        }

        .btn-warning:hover {
            background: #d97706;
        }

        .btn-outline {
            background: transparent;
            border: 1px solid var(--border);
            color: var(--text-primary);
        }

        .btn-outline:hover {
            background: var(--bg-main);
        }

        /* ============= TABLE ============= */
        .table-container {
            overflow-x: auto;
            background: var(--bg-card);
            border-radius: 12px;
            border: 1px solid var(--border);
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table thead {
            background: var(--bg-main);
        }

        .table th {
            padding: 16px;
            text-align: left;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-secondary);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .table td {
            padding: 16px;
            border-top: 1px solid var(--border);
            font-size: 14px;
        }

        .table tbody tr {
            transition: all 0.2s ease;
        }

        .table tbody tr:hover {
            background: var(--bg-main);
        }

        .product-image {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid var(--border);
        }

        /* ============= BADGES ============= */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-primary { background: rgba(99, 102, 241, 0.1); color: var(--primary); }
        .badge-success { background: rgba(16, 185, 129, 0.1); color: var(--success); }
        .badge-warning { background: rgba(245, 158, 11, 0.1); color: var(--warning); }
        .badge-danger { background: rgba(239, 68, 68, 0.1); color: var(--danger); }
        .badge-info { background: rgba(59, 130, 246, 0.1); color: var(--info); }

        /* ============= TABS ============= */
        .tabs {
            display: flex;
            gap: 8px;
            border-bottom: 2px solid var(--border);
            margin-bottom: 24px;
        }

        .tab {
            padding: 12px 24px;
            background: transparent;
            border: none;
            color: var(--text-secondary);
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            border-bottom: 2px solid transparent;
            margin-bottom: -2px;
            transition: all 0.2s ease;
            text-decoration: none;
        }

        .tab:hover {
            color: var(--text-primary);
        }

        .tab.active {
            color: var(--primary);
            border-bottom-color: var(--primary);
        }

        /* ============= ALERTS ============= */
        .alert {
            padding: 16px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .alert i { font-size: 20px; }

        .alert-success {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success);
            border: 1px solid rgba(16, 185, 129, 0.2);
        }

        .alert-danger {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger);
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        .alert-warning {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning);
            border: 1px solid rgba(245, 158, 11, 0.2);
        }

        .alert-info {
            background: rgba(59, 130, 246, 0.1);
            color: var(--info);
            border: 1px solid rgba(59, 130, 246, 0.2);
        }

        /* ============= FORMS ============= */
        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: var(--text-primary);
            font-weight: 500;
            font-size: 14px;
        }

        input[type="text"],
        input[type="number"],
        input[type="email"],
        input[type="file"],
        select,
        textarea {
            width: 100%;
            padding: 12px 16px;
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--text-primary);
            font-size: 14px;
            transition: all 0.2s;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        /* Lazy loading placeholder */
        img[loading="lazy"] {
            background: var(--bg-main);
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }

        /* ============= RESPONSIVE ============= */
        @media (max-width: 1024px) {
            .admin-sidebar {
                transform: translateX(-100%);
            }

            .admin-sidebar.mobile-open {
                transform: translateX(0);
            }

            .admin-main {
                margin-left: 0;
            }

            .topbar-title {
                font-size: 20px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .admin-content {
                padding: 20px;
            }

            .admin-topbar {
                padding: 0 20px;
            }

            .topbar-breadcrumb {
                display: none;
            }

            .topbar-user-info {
                display: none;
            }
        }

        <?php echo $__env->yieldContent('styles'); ?>
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
    <!-- Sidebar -->
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="sidebar-header">
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="sidebar-logo">
                <i class="bi bi-grid-3x3-gap-fill"></i>
                <span class="sidebar-logo-text">Admin Panel</span>
            </a>
        </div>

        <nav class="sidebar-nav">
            <?php if(Auth::user()->role === 'admin'): ?>
            <div class="nav-section-title">Tổng quan</div>
            <div class="nav-item">
                <a href="<?php echo e(route('admin.dashboard')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
            </div>
            <?php endif; ?>

            <div class="nav-section-title">Bán hàng</div>
            <div class="nav-item">
                <a href="<?php echo e(route('admin.orders')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.orders') ? 'active' : ''); ?>">
                    <i class="bi bi-bag-check"></i>
                    <span>Quản lý đơn hàng</span>
                    <?php
                        $pendingCount = \App\Models\Order::where('status', 'pending')->count();
                    ?>
                    <?php if($pendingCount > 0): ?>
                        <span class="nav-badge"><?php echo e($pendingCount); ?></span>
                    <?php endif; ?>
                </a>
            </div>

            <div class="nav-section-title">Sản phẩm</div>
            <div class="nav-item">
                <a href="<?php echo e(route('admin.products')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.products') ? 'active' : ''); ?>">
                    <i class="bi bi-box-seam"></i>
                    <span>Danh sách sản phẩm</span>
                </a>
            </div>
            <?php if(Auth::user()->role === 'admin' || Auth::user()->role === 'manager'): ?>
            <div class="nav-item">
                <a href="<?php echo e(route('admin.inventory')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.inventory') ? 'active' : ''); ?>">
                    <i class="bi bi-boxes"></i>
                    <span>Quản lý tồn kho</span>
                </a>
            </div>
            <?php endif; ?>
            <?php if(Auth::user()->role === 'admin'): ?>
            <div class="nav-item">
                <a href="<?php echo e(route('admin.products.archived')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.products.archived') ? 'active' : ''); ?>">
                    <i class="bi bi-archive"></i>
                    <span>Sản phẩm đã xóa</span>
                </a>
            </div>
            <?php endif; ?>

            <?php if(Auth::user()->role === 'admin'): ?>
            <div class="nav-section-title">Giao diện</div>
            <div class="nav-item">
                <a href="<?php echo e(route('admin.images.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.images.*') ? 'active' : ''); ?>">
                    <i class="bi bi-images"></i>
                    <span>Quản lý hình ảnh</span>
                </a>
            </div>
            
            <div class="nav-item">
                <a href="<?php echo e(route('admin.flash-sales.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.flash-sales.*') ? 'active' : ''); ?>">
                    <i class="bi bi-lightning-charge-fill"></i>
                    <span>Flash Sale</span>
                </a>
            </div>
            <?php endif; ?>

            <?php if(Auth::user()->role === 'admin'): ?>
            <div class="nav-section-title">Khách hàng</div>
            <div class="nav-item">
                <a href="<?php echo e(route('admin.reviews')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.reviews') ? 'active' : ''); ?>">
                    <i class="bi bi-star"></i>
                    <span>Đánh giá sản phẩm</span>
                </a>
            </div>
            
            <div class="nav-item">
                <a href="<?php echo e(route('admin.role-requests.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.role-requests.*') ? 'active' : ''); ?>">
                    <i class="bi bi-person-badge"></i>
                    <span>Yêu cầu phân quyền</span>
                    <?php
                        $pendingRoleRequestsCount = \App\Models\RoleRequest::where('status', 'pending')->count();
                    ?>
                    <?php if($pendingRoleRequestsCount > 0): ?>
                        <span class="nav-badge"><?php echo e($pendingRoleRequestsCount); ?></span>
                    <?php endif; ?>
                </a>
            </div>

            <div class="nav-section-title">Marketing</div>
            <div class="nav-item">
                <a href="<?php echo e(route('admin.coupons.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.coupons.*') ? 'active' : ''); ?>">
                    <i class="bi bi-ticket-perforated"></i>
                    <span>Mã giảm giá</span>
                </a>
            </div>
            <?php endif; ?>

            <?php if(Auth::user()->role === 'admin'): ?>
            <div class="nav-section-title">Nhân sự</div>
            <div class="nav-item">
                <a href="<?php echo e(route('admin.staff.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.staff.*') ? 'active' : ''); ?>">
                    <i class="bi bi-people"></i>
                    <span>Quản lý nhân viên</span>
                </a>
            </div>
            <?php endif; ?>

            <div class="nav-section-title">Hệ thống</div>
            <div class="nav-item">
                <a href="<?php echo e(route('profile.show')); ?>" class="nav-link <?php echo e(request()->routeIs('profile.show') ? 'active' : ''); ?>">
                    <i class="bi bi-person-circle"></i>
                    <span>Tài khoản của tôi</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="/" class="nav-link" target="_blank">
                    <i class="bi bi-globe"></i>
                    <span>Xem website</span>
                    <i class="bi bi-box-arrow-up-right" style="margin-left: auto; font-size: 14px;"></i>
                </a>
            </div>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="admin-main">
        <!-- Topbar -->
        <div class="admin-topbar">
            <div class="topbar-left">
                <button class="topbar-btn" id="sidebarToggle">
                    <i class="bi bi-list"></i>
                </button>
                <h1 class="topbar-title"><?php echo $__env->yieldContent('page-title', 'Dashboard'); ?></h1>
            </div>

            <div class="topbar-right">
                <button class="topbar-btn" onclick="window.open('/', '_blank')">
                    <i class="bi bi-globe"></i>
                </button>
                
                <div class="topbar-user">
                    <?php if(auth()->user()->avatar): ?>
                        <img src="<?php echo e(auth()->user()->avatar); ?>" alt="User">
                    <?php else: ?>
                        <img src="https://ui-avatars.com/api/?name=<?php echo e(urlencode(auth()->user()->full_name ?? 'User')); ?>&background=6366f1&color=fff" alt="User">
                    <?php endif; ?>
                    <div class="topbar-user-info">
                        <div class="topbar-user-name"><?php echo e(auth()->user()->full_name ?? 'User'); ?></div>
                        <div class="topbar-user-role">
                            <?php if(Auth::user()->role === 'admin'): ?>
                                Quản trị viên
                            <?php elseif(Auth::user()->role === 'manager'): ?>
                                Quản lý
                            <?php elseif(Auth::user()->role === 'staff'): ?>
                                Nhân viên
                            <?php else: ?>
                                Người dùng
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <form method="POST" action="<?php echo e(route('logout')); ?>" style="display: inline;">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="topbar-btn" title="Đăng xuất">
                        <i class="bi bi-box-arrow-right"></i>
                    </button>
                </form>
            </div>
        </div>

        <!-- Content Area -->
        <div class="admin-content">
            <?php if(session('success')): ?>
                <div class="alert alert-success">
                    <i class="bi bi-check-circle-fill"></i>
                    <div><?php echo e(session('success')); ?></div>
                </div>
            <?php endif; ?>

            <?php if(session('error')): ?>
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <div><?php echo e(session('error')); ?></div>
                </div>
            <?php endif; ?>

            <?php if($errors->any()): ?>
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <div>
                        <strong>Có lỗi xảy ra:</strong>
                        <ul style="margin: 8px 0 0 20px;">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                </div>
            <?php endif; ?>

            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </main>

    <script>
        // Sidebar toggle for mobile
        const sidebarToggle = document.getElementById('sidebarToggle');
        const adminSidebar = document.getElementById('adminSidebar');

        sidebarToggle.addEventListener('click', () => {
            adminSidebar.classList.toggle('mobile-open');
        });

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', (e) => {
            if (window.innerWidth <= 1024) {
                if (!adminSidebar.contains(e.target) && !sidebarToggle.contains(e.target)) {
                    adminSidebar.classList.remove('mobile-open');
                }
            }
        });
    </script>

    <?php echo $__env->yieldContent('scripts'); ?>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH D:\laravel-app - Copy - Copy\resources\views/layouts/admin.blade.php ENDPATH**/ ?>