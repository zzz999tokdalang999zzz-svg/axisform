<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="preconnect" href="https://res.cloudinary.com">
    
    <link rel="icon" type="image/png" href="<?php echo e(asset('img/logoweb011.png')); ?>">
    <title><?php echo $__env->yieldContent('title', 'Axis & Form - Nội thất cao cấp'); ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Sidebar Icon CSS -->
    <link rel="stylesheet" href="<?php echo e(asset('css/sidebar-icon.css')); ?>?v=<?php echo e(time()); ?>">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f9fa;
            overflow-x: hidden;
        }

        /* Layout Container */
        .layout-container {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }

        /* Sidebar styles moved to sidebar-icon.css */

        /* Header - Fixed Top */
        .top-header {
            position: sticky;
            top: 0;
            background: white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            z-index: 999;
            padding: 15px 30px;
        }

        .header-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        /* Search Bar */
        .search-container {
            flex: 1;
            max-width: 500px;
            position: relative;
        }

        .search-input {
            width: 100%;
            padding: 10px 45px 10px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 25px;
            font-size: 14px;
            transition: all 0.3s;
        }

        .search-input:focus {
            outline: none;
            border-color: #8d6e63;
            box-shadow: 0 0 0 3px rgba(141,110,99,0.1);
        }

        .search-btn {
            position: absolute;
            right: 5px;
            top: 50%;
            transform: translateY(-50%);
            background: #7d7d7d;
            border: none;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            color: white;
            cursor: pointer;
            transition: all 0.3s;
        }

        .search-btn:hover {
            background: #5d5d5d;
        }

        /* Header Actions */
        .header-actions {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .header-icon {
            position: relative;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: transparent;
            color: #666;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
        }

        .header-icon:hover {
            background: rgba(93, 173, 226, 0.1);
            color: #5dade2;
            transform: scale(1.1);
        }

        .header-icon i {
            font-size: 20px;
        }

        .badge-count {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #e74c3c;
            color: white;
            font-size: 11px;
            font-weight: bold;
            padding: 2px 6px;
            border-radius: 10px;
            min-width: 18px;
            text-align: center;
        }

        /* User Account Dropdown */
        .user-account {
            position: relative;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: transparent;
            color: #666;
            border: 2px solid #e0e0e0;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s;
        }

        .user-avatar:hover {
            background: rgba(93, 173, 226, 0.1);
            border-color: #5dade2;
            color: #5dade2;
            transform: scale(1.1);
        }

        /* Main Content Container */
        .main-content {
            display: flex;
            flex-direction: column;
            flex: 1;
            min-height: 100%;
        }

        /* Content Area */
        .content-wrapper {
            flex: 1;
            padding: 20px 20px;
        }

        /* Footer - stick to bottom */
        .footer {
            flex-shrink: 0;
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {

            .mobile-menu-btn {
                display: block;
                background: none;
                border: none;
                font-size: 24px;
                cursor: pointer;
            }

            .search-container {
                max-width: 100%;
            }
        }

        @media (min-width: 769px) {
            .mobile-menu-btn {
                display: none;
            }
        }
    </style>
    
    <?php echo $__env->yieldPushContent('styles'); ?>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/js/app.js']); ?>
</head>
<body>
    <div class="layout-container">
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-logo">
                <a href="<?php echo e(url('/')); ?>" style="display: flex; align-items: center; gap: 12px; text-decoration: none;">
                    <img src="<?php echo e(asset('img/logoweb011.png')); ?>" alt="Axis & Form">
                    <span class="sidebar-logo-text">Axis & Form</span>
                </a>
            </div>
            
            <nav class="sidebar-menu">
                <a href="<?php echo e(url('/')); ?>" class="sidebar-menu-item <?php echo e(request()->is('/') ? 'active' : ''); ?>">
                    <svg class="sidebar-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M3 9L12 2L21 9V20C21 20.5304 20.7893 21.0391 20.4142 21.4142C20.0391 21.7893 19.5304 22 19 22H5C4.46957 22 3.96086 21.7893 3.58579 21.4142C3.21071 21.0391 3 20.5304 3 20V9Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M9 22V12H15V22" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span>Trang chủ</span>
                </a>
                <a href="<?php echo e(url('/about')); ?>" class="sidebar-menu-item <?php echo e(request()->is('about') ? 'active' : ''); ?>">
                    <svg class="sidebar-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M12 16V12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <circle cx="12" cy="8" r="0.5" fill="currentColor" stroke="currentColor" stroke-width="1.5"/>
                    </svg>
                    <span>Giới thiệu</span>
                </a>
                <a href="<?php echo e(route('products.index')); ?>" class="sidebar-menu-item <?php echo e(request()->is('products*') ? 'active' : ''); ?>">
                    <svg class="sidebar-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="3" y="3" width="7" height="7" rx="1" stroke="currentColor" stroke-width="2"/>
                        <rect x="14" y="3" width="7" height="7" rx="1" stroke="currentColor" stroke-width="2"/>
                        <rect x="14" y="14" width="7" height="7" rx="1" stroke="currentColor" stroke-width="2"/>
                        <rect x="3" y="14" width="7" height="7" rx="1" stroke="currentColor" stroke-width="2"/>
                    </svg>
                    <span>Sản phẩm</span>
                </a>
                <a href="<?php echo e(url('/design')); ?>" class="sidebar-menu-item <?php echo e(request()->is('design') ? 'active' : ''); ?>">
                    <svg class="sidebar-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2L2 7L12 12L22 7L12 2Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M2 17L12 22L22 17" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M2 12L12 17L22 12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span>Thiết kế - Thi công</span>
                </a>
                
                <!-- spacer to push helper icons toward bottom -->
                <div style="flex:1"></div>

                <!-- Helper icons: search, cart, user -->
                <a href="#" class="sidebar-menu-item js-panel-toggle" data-panel="search">
                    <svg class="sidebar-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="11" cy="11" r="8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M21 21L16.65 16.65" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span>Tìm kiếm</span>
                </a>

                <a href="#" class="sidebar-menu-item js-panel-toggle" data-panel="cart">
                    <svg class="sidebar-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="9" cy="21" r="1" fill="currentColor"/>
                        <circle cx="20" cy="21" r="1" fill="currentColor"/>
                        <path d="M1 1H5L7.68 14.39C7.77144 14.8504 8.02191 15.264 8.38755 15.5583C8.75318 15.8526 9.2107 16.009 9.68 16H19.4C19.8693 16.009 20.3268 15.8526 20.6925 15.5583C21.0581 15.264 21.3086 14.8504 21.4 14.39L23 6H6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span>Giỏ hàng</span>
                    <span class="badge-count" id="cartCount"><?php echo e(array_sum(array_column(session()->get('cart', []), 'quantity'))); ?></span>
                </a>

                <a href="#" class="sidebar-menu-item js-panel-toggle" data-panel="user">
                    <?php if(auth()->guard()->check()): ?>
                        <svg class="sidebar-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/>
                            <circle cx="12" cy="10" r="3" stroke="currentColor" stroke-width="2"/>
                            <path d="M6.168 18.849A4 4 0 0 1 10 16h4a4 4 0 0 1 3.834 2.855" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    <?php else: ?>
                        <svg class="sidebar-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M20 21V19C20 17.9391 19.5786 16.9217 18.8284 16.1716C18.0783 15.4214 17.0609 15 16 15H8C6.93913 15 5.92172 15.4214 5.17157 16.1716C4.42143 16.9217 4 17.9391 4 19V21" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <circle cx="12" cy="7" r="4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    <?php endif; ?>
                    <span>Tài khoản</span>
                </a>
            </nav>
            
            <!-- Panels (hidden by default) -->
            <div id="panel-search" class="sidebar-panel" aria-hidden="true">
                <div>Tìm kiếm sản phẩm</div>
                <form action="<?php echo e(route('products.index')); ?>" method="GET">
                    <input type="text" name="search" class="search-input" placeholder="Nhập tên sản phẩm..." value="<?php echo e(request('search')); ?>">
                    <button type="submit" class="search-btn"><i class="bi bi-search"></i></button>
                </form>
            </div>

            <div id="panel-cart" class="sidebar-panel" aria-hidden="true">
                <div style="font-weight:600;margin-bottom:12px;color:#333">🛒 Giỏ hàng</div>
                <div id="cartPanelContent" style="margin-top:16px">Đang tải...</div>
            </div>

            <div id="panel-user" class="sidebar-panel" aria-hidden="true">
                <div>Tài khoản</div>
                <div style="margin-top:16px">
                    <?php if(auth()->guard()->check()): ?>
                        <div style="margin-bottom:12px;color:#1a202c;font-weight:500">Xin chào, <?php echo e(Auth::user()->full_name); ?>!</div>
                        
                        <?php if(Auth::user()->email === 'thaivantai17@gmail.com' || Auth::user()->hasRole('admin')): ?>
                            <a href="<?php echo e(route('admin.dashboard')); ?>" style="margin-bottom:12px;display:block;color:#e74c3c;font-weight:600">
                                <i class="bi bi-speedometer2" style="margin-right:6px"></i>Admin Dashboard
                            </a>
                        <?php endif; ?>
                        
                        <a href="<?php echo e(route('profile.show')); ?>">
                            <i class="bi bi-person-circle" style="margin-right:6px"></i>Hồ sơ của tôi
                        </a>
                    <?php else: ?>
                        <a href="#" onclick="openLoginModal(); return false;" style="margin-bottom:12px;display:block">
                            <i class="bi bi-box-arrow-in-right" style="margin-right:6px"></i>Đăng nhập
                        </a>
                        <a href="#" onclick="openRegisterModal(); return false;">
                            <i class="bi bi-person-plus" style="margin-right:6px"></i>Đăng ký tài khoản
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Page Content -->
            <main class="content-wrapper">
                <?php echo $__env->yieldContent('content'); ?>
            </main>

            <!-- Footer -->
            <?php echo $__env->make('footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
        
    </div>

    <!-- Login & Register Modal Components -->
    <?php if(auth()->guard()->guest()): ?>
        <?php echo $__env->make('components.login-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php echo $__env->make('components.register-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php echo $__env->make('components.forgot-password-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php echo $__env->make('components.reset-password-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php endif; ?>

    <!-- Login Required Modal (for guest users trying to add to cart/buy) -->
    <?php if(auth()->guard()->guest()): ?>
    <div class="login-required-modal" id="loginRequiredModal" style="display: none;">
        <div class="login-required-overlay" onclick="closeLoginRequiredModal()"></div>
        <div class="login-required-content">
            <button class="login-required-close" onclick="closeLoginRequiredModal()">&times;</button>
            
            <div class="login-required-icon">
                <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z"/>
                    <path d="M12 8v4m0 4h.01"/>
                </svg>
            </div>
            
            <h3 class="login-required-title">Vui lòng đăng nhập</h3>
            <p class="login-required-message">Bạn cần đăng nhập để thực hiện chức năng này</p>
            
            <div class="login-required-actions">
                <button class="btn-login-required-primary" onclick="openLoginFromRequired()">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
                        <polyline points="10 17 15 12 10 7"/>
                        <line x1="15" y1="12" x2="3" y2="12"/>
                    </svg>
                    Đăng nhập ngay
                </button>
                <button class="btn-login-required-secondary" onclick="closeLoginRequiredModal()">
                    Để sau
                </button>
            </div>
            
            <p class="login-required-register">
                Chưa có tài khoản? 
                <a href="#" onclick="event.preventDefault(); openRegisterFromRequired()">Đăng ký ngay</a>
            </p>
        </div>
    </div>
    
    <style>
        .login-required-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 99999;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-required-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(4px);
        }

        .login-required-content {
            position: relative;
            background: white;
            border-radius: 16px;
            padding: 40px 30px;
            max-width: 440px;
            width: 90%;
            text-align: center;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            animation: loginRequiredSlideIn 0.3s ease-out;
        }

        @keyframes loginRequiredSlideIn {
            from {
                opacity: 0;
                transform: translateY(-30px) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .login-required-close {
            position: absolute;
            top: 15px;
            right: 15px;
            background: none;
            border: none;
            font-size: 32px;
            color: #999;
            cursor: pointer;
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: all 0.2s;
        }

        .login-required-close:hover {
            background: #f5f5f5;
            color: #333;
        }

        .login-required-icon {
            margin-bottom: 20px;
        }

        .login-required-icon svg {
            stroke: #ff9800;
            animation: loginRequiredPulse 2s ease-in-out infinite;
        }

        @keyframes loginRequiredPulse {
            0%, 100% {
                opacity: 1;
                transform: scale(1);
            }
            50% {
                opacity: 0.8;
                transform: scale(1.05);
            }
        }

        .login-required-title {
            font-size: 24px;
            font-weight: 700;
            color: #1a1a1a;
            margin: 0 0 12px 0;
        }

        .login-required-message {
            font-size: 16px;
            color: #666;
            margin: 0 0 30px 0;
            line-height: 1.5;
        }

        .login-required-actions {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-bottom: 20px;
        }

        .btn-login-required-primary,
        .btn-login-required-secondary {
            padding: 14px 24px;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-login-required-primary {
            background: #1a1a1a;
            color: white;
        }

        .btn-login-required-primary:hover {
            background: #000;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        }

        .btn-login-required-secondary {
            background: #f5f5f5;
            color: #666;
        }

        .btn-login-required-secondary:hover {
            background: #e5e5e5;
            color: #333;
        }

        .login-required-register {
            font-size: 14px;
            color: #666;
            margin: 0;
        }

        .login-required-register a {
            color: #1a1a1a;
            font-weight: 600;
            text-decoration: none;
        }

        .login-required-register a:hover {
            text-decoration: underline;
        }

        @media (max-width: 576px) {
            .login-required-content {
                padding: 30px 20px;
            }

            .login-required-title {
                font-size: 20px;
            }

            .login-required-message {
                font-size: 14px;
            }

            .btn-login-required-primary,
            .btn-login-required-secondary {
                font-size: 14px;
                padding: 12px 20px;
            }
        }

        /* Cart Notification Styles */
        .cart-notification {
            position: fixed;
            top: 20px;
            right: 20px;
            background: white;
            border-radius: 12px;
            padding: 16px 24px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            z-index: 9999999;
            opacity: 0;
            transform: translateX(400px);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            min-width: 320px;
            max-width: 420px;
            display: flex;
            align-items: center;
            gap: 12px;
            pointer-events: auto;
        }

        .cart-notification.show {
            opacity: 1;
            transform: translateX(0);
        }

        .cart-notification-success {
            border-left: 4px solid #28a745;
        }

        .cart-notification-error {
            border-left: 4px solid #dc3545;
        }

        .cart-notification-warning {
            border-left: 4px solid #ffc107;
        }

        .cart-notification-info {
            border-left: 4px solid #17a2b8;
        }

        .cart-notification-icon {
            font-size: 24px;
            line-height: 1;
            flex-shrink: 0;
        }

        .cart-notification-success .cart-notification-icon {
            color: #28a745;
        }

        .cart-notification-error .cart-notification-icon {
            color: #dc3545;
        }

        .cart-notification-warning .cart-notification-icon {
            color: #ffc107;
        }

        .cart-notification-info .cart-notification-icon {
            color: #17a2b8;
        }

        .cart-notification-content {
            flex: 1;
        }

        .cart-notification-message {
            font-size: 15px;
            font-weight: 500;
            color: #1a1a1a;
            line-height: 1.4;
        }

        .cart-notification-close {
            background: transparent;
            border: none;
            font-size: 20px;
            color: #999;
            cursor: pointer;
            padding: 0;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: color 0.2s;
        }

        .cart-notification-close:hover {
            color: #333;
        }

        @media (max-width: 576px) {
            .cart-notification {
                top: 10px;
                right: 10px;
                left: 10px;
                min-width: auto;
                max-width: none;
            }
        }
    </style>
    <?php endif; ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Mobile menu toggle
        document.getElementById('mobileMenuBtn')?.addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('active');
        });

        // Global cart cache variables using localStorage for persistence across page reloads
        const CART_CACHE_KEY = 'axis_cart_cache';
        const CART_CACHE_TIME_KEY = 'axis_cart_cache_time';
        const CART_CACHE_DURATION = 30000; // 30 seconds cache

        // Helper functions to manage cart cache
        window.getCartCache = function() {
            try {
                const cached = localStorage.getItem(CART_CACHE_KEY);
                const cacheTime = parseInt(localStorage.getItem(CART_CACHE_TIME_KEY) || 0);
                const now = Date.now();
                
                if (cached && (now - cacheTime) < CART_CACHE_DURATION) {
                    console.log('📦 Using cached cart data from localStorage');
                    return cached;
                }
                return null;
            } catch(e) {
                console.error('Error reading cart cache:', e);
                return null;
            }
        };

        window.setCartCache = function(html) {
            try {
                localStorage.setItem(CART_CACHE_KEY, html);
                localStorage.setItem(CART_CACHE_TIME_KEY, Date.now().toString());
                console.log('💾 Cart cache saved to localStorage');
            } catch(e) {
                console.error('Error saving cart cache:', e);
            }
        };

        window.clearCartCache = function() {
            try {
                localStorage.removeItem(CART_CACHE_KEY);
                localStorage.removeItem(CART_CACHE_TIME_KEY);
                console.log('🧹 Cart cache cleared from localStorage');
            } catch(e) {
                console.error('Error clearing cart cache:', e);
            }
        };

        // Sidebar panel toggles (search, cart, user) with focus-trap and mobile drawer handling
        (function(){
            const toggles = document.querySelectorAll('.js-panel-toggle');
            const panels = document.querySelectorAll('.sidebar-panel');
            const overlay = document.createElement('div');
            overlay.id = 'sidebarOverlay';
            overlay.className = 'sidebar-overlay';
            document.body.appendChild(overlay);

            let currentOpen = null;
            let lastFocused = null;
            let trapHandler = null;

            function getFocusable(el) {
                return Array.from(el.querySelectorAll('a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'))
                    .filter(x => x.offsetParent !== null);
            }

            function trapFocus(panel) {
                const focusables = getFocusable(panel);
                if (!focusables.length) return;
                focusables[0].focus();

                trapHandler = function(e){
                    if (e.key === 'Tab') {
                        const idx = focusables.indexOf(document.activeElement);
                        if (e.shiftKey) {
                            if (idx === 0) { e.preventDefault(); focusables[focusables.length -1].focus(); }
                        } else {
                            if (idx === focusables.length -1) { e.preventDefault(); focusables[0].focus(); }
                        }
                    }
                };
                document.addEventListener('keydown', trapHandler);
            }

            function releaseFocus() {
                if (trapHandler) {
                    document.removeEventListener('keydown', trapHandler);
                    trapHandler = null;
                }
                if (lastFocused) {
                    try { lastFocused.focus(); } catch(e){}
                    lastFocused = null;
                }
            }

            function closeAllPanels() {
                panels.forEach(p => { p.classList.remove('open'); p.setAttribute('aria-hidden','true'); p.removeAttribute('role'); p.removeAttribute('aria-modal'); });
                overlay.classList.remove('open');
                releaseFocus();
                currentOpen = null;
                
                // Unlock sidebar when all panels are closed
                const sidebar = document.getElementById('sidebar');
                if (sidebar) {
                    sidebar.classList.remove('sidebar-locked');
                    console.log('🔓 SIDEBAR UNLOCKED! Class removed:', !sidebar.classList.contains('sidebar-locked'));
                } else {
                    console.error('❌ Sidebar element not found when unlocking!');
                }
            }

            function openPanel(panel, trigger) {
                // Ensure panel is attached to body and uses fixed positioning
                if (panel.parentElement !== document.body) {
                    document.body.appendChild(panel);
                }
                panel.style.position = 'fixed';

                const PANEL_DEBUG = window.location.search.includes('panel_debug=1');
                const rect = trigger.getBoundingClientRect();
                // Measure panel size even when it's hidden to compute precise placement
                function measurePanel(p) {
                    const prev = { visibility: p.style.visibility || '', display: p.style.display || '', position: p.style.position || '', left: p.style.left || '', top: p.style.top || '' };
                    p.style.visibility = 'hidden';
                    p.style.display = 'block';
                    p.style.position = 'fixed';
                    p.style.left = '0';
                    p.style.top = '0';
                    const w = p.offsetWidth || 360;
                    const h = p.offsetHeight || 240;
                    p.style.visibility = prev.visibility;
                    p.style.display = prev.display;
                    p.style.position = prev.position;
                    p.style.left = prev.left;
                    p.style.top = prev.top;
                    return { w, h };
                }
                const measured = measurePanel(panel);
                const panelWidth = measured.w;
                const measuredHeight = measured.h;

                if (window.innerWidth <= 768) {
                    // mobile drawer: panel full screen (CSS handles animation)
                    panel.style.left = '0';
                    panel.style.right = '0';
                    panel.style.top = '0';
                    panel.style.bottom = '0';
                    overlay.classList.add('open');
                } else {
                    overlay.classList.remove('open');

                    // Vertical: align panel top with icon top (horizontally aligned)
                    let topValue = Math.round(rect.top);
                    // Clamp to stay within viewport
                    topValue = Math.max(12, Math.min(topValue, window.innerHeight - measuredHeight - 12));
                    panel.style.top = topValue + 'px';
                    panel.style.transform = 'none';
                    if (PANEL_DEBUG) console.log('openPanel main:', {rect, measuredHeight, topValue, panelWidth});

                    // Horizontal: anchor to sidebar edge and flip if necessary
                    // Ensure panel transform doesn't introduce extra X offset during placement
                    panel.style.transform = 'translateY(-50%) translateX(0)';

                    // Horizontal: anchor to the sidebar edge so the panel is flush to the sidebar
                    const sidebar = document.getElementById('sidebar');
                    const sbRect = sidebar ? sidebar.getBoundingClientRect() : { right: 70, left: 0 };
                    const leftOfSidebar = Math.round(sbRect.right + 12);
                    const flippedLeftOfSidebar = Math.round(sbRect.left - panelWidth - 12);

                    // If not enough space to the right of the sidebar, show to the left of the sidebar
                    if (window.innerWidth - sbRect.right < panelWidth + 24) {
                        panel.style.left = Math.max(12, flippedLeftOfSidebar) + 'px';
                    } else {
                        panel.style.left = Math.min(Math.max(12, leftOfSidebar), window.innerWidth - panelWidth - 12) + 'px';
                    }

                    // Optional visual debug overlay when ?panel_debug=1
                    if (PANEL_DEBUG) {
                        const debugWrap = document.createElement('div');
                        debugWrap.id = 'panelDebugWrap';
                        debugWrap.style.position = 'fixed';
                        debugWrap.style.left = 0;
                        debugWrap.style.top = 0;
                        debugWrap.style.right = 0;
                        debugWrap.style.bottom = 0;
                        debugWrap.style.pointerEvents = 'none';
                        // trigger rect
                        const r1 = document.createElement('div');
                        r1.style.position = 'absolute';
                        r1.style.left = rect.left + 'px';
                        r1.style.top = rect.top + 'px';
                        r1.style.width = rect.width + 'px';
                        r1.style.height = rect.height + 'px';
                        r1.style.border = '2px solid rgba(255,0,0,0.9)';
                        r1.style.background = 'rgba(255,0,0,0.06)';
                        // sidebar rect
                        const r2 = document.createElement('div');
                        r2.style.position = 'absolute';
                        r2.style.left = sbRect.left + 'px';
                        r2.style.top = sbRect.top + 'px';
                        r2.style.width = sbRect.width + 'px';
                        r2.style.height = sbRect.height + 'px';
                        r2.style.border = '2px dashed rgba(0,128,255,0.9)';
                        r2.style.background = 'rgba(0,128,255,0.03)';
                        // panel rect (predicted)
                        const panelLeft = parseInt(panel.style.left || 0, 10);
                        const panelTop = parseInt(panel.style.top || 0, 10);
                        const r3 = document.createElement('div');
                        r3.style.position = 'absolute';
                        r3.style.left = panelLeft + 'px';
                        r3.style.top = panelTop + 'px';
                        r3.style.width = panelWidth + 'px';
                        r3.style.height = measuredHeight + 'px';
                        r3.style.border = '2px solid rgba(0,200,0,0.9)';
                        r3.style.background = 'rgba(0,200,0,0.03)';

                        debugWrap.appendChild(r2);
                        debugWrap.appendChild(r1);
                        debugWrap.appendChild(r3);
                        document.body.appendChild(debugWrap);
                        setTimeout(() => { debugWrap.remove(); }, 3000);
                    }
                }

                closeAllPanels();
                currentOpen = panel;
                panel.classList.add('open');
                panel.setAttribute('aria-hidden','false');
                panel.setAttribute('role','dialog');
                panel.setAttribute('aria-modal','true');
                lastFocused = trigger;
                trapFocus(panel);
                
                // Lock sidebar when panel is open
                const sidebar = document.getElementById('sidebar');
                if (sidebar) {
                    sidebar.classList.add('sidebar-locked');
                    console.log('🔒 SIDEBAR LOCKED! Class added:', sidebar.classList.contains('sidebar-locked'));
                } else {
                    console.error('❌ Sidebar element not found!');
                }
                
                // load cart if needed
                if (panel.id === 'panel-cart') loadCartPanel();
            }

            toggles.forEach(t => {
                // tooltip flip on hover/focus
                t.addEventListener('mouseenter', function(){
                    const rect = t.getBoundingClientRect();
                    if (rect.top > (window.innerHeight - 120)) {
                        t.classList.add('tooltip-top');
                    } else {
                        t.classList.remove('tooltip-top');
                    }
                });
                t.addEventListener('focus', function(){
                    const rect = t.getBoundingClientRect();
                    if (rect.top > (window.innerHeight - 120)) {
                        t.classList.add('tooltip-top');
                    } else {
                        t.classList.remove('tooltip-top');
                    }
                });

                t.addEventListener('click', function(e){
                    e.preventDefault();
                    e.stopPropagation();
                    const name = t.dataset.panel;
                    const panel = document.getElementById('panel-' + name);
                    if (!panel) return;
                    // toggle
                    if (panel.classList.contains('open')) {
                        closeAllPanels();
                    } else {
                        openPanel(panel, t);
                    }
                });
            });

            // click overlay to close
            overlay.addEventListener('click', function(){ closeAllPanels(); });

            // close panels when clicking outside
            document.addEventListener('click', function(e){
                const clickedInsideSidebar = e.target.closest('.sidebar');
                const clickedPanel = e.target.closest('.sidebar-panel');
                if (!clickedInsideSidebar && !clickedPanel) {
                    closeAllPanels();
                }
            });

            // prevent closing when interacting with panel
            panels.forEach(p => p.addEventListener('click', function(e){ e.stopPropagation(); }));

            // cart loader
            // cart loader with localStorage cache - improved version
            function loadCartPanel(){
                console.log('🔄 loadCartPanel called');
                const container = document.getElementById('cartPanelContent');
                if (!container) {
                    console.error('❌ cartPanelContent not found');
                    return;
                }

                // Try to use cached cart first (check localStorage)
                const cachedCart = window.getCartCache();
                if (cachedCart) {
                    console.log('✅ Rendering cached cart from localStorage');
                    container.innerHTML = cachedCart;
                    // Don't return - also fetch in background to update cache silently
                    fetchCartInBackground();
                    return;
                }

                // If no cache, show loading and fetch
                console.log('📡 No cache, fetching from server...');
                container.innerHTML = '<div style="padding:20px;text-align:center;color:#999">Đang tải...</div>';
                fetchCartFromServer(true);
            }

            // Fetch cart from server
            function fetchCartFromServer(showLoading = false) {
                fetch('<?php echo e(route("cart.get")); ?>')
                    .then(r => r.json())
                    .then(data => {
                        console.log('✅ Cart data loaded from server:', data);
                        const container = document.getElementById('cartPanelContent');
                        if (!container) return;

                        if (data.success && data.html) {
                            container.innerHTML = data.html;
                            window.setCartCache(data.html);
                            document.getElementById('cartCount') && (document.getElementById('cartCount').textContent = data.cartCount || '0');
                        } else {
                            const emptyHtml = data.html || '<div style="padding:20px;text-align:center;color:#999">Không có sản phẩm</div>';
                            container.innerHTML = emptyHtml;
                            window.setCartCache(emptyHtml);
                            document.getElementById('cartCount') && (document.getElementById('cartCount').textContent = data.cartCount || '0');
                        }
                    })
                    .catch(err => {
                        const container = document.getElementById('cartPanelContent');
                        if (container) {
                            container.innerHTML = '<div style="padding:20px;color:#e74c3c">Lỗi khi tải giỏ hàng</div>';
                        }
                        console.error('❌ Load cart error', err);
                    });
            }

            // Fetch cart in background without showing loading
            function fetchCartInBackground() {
                console.log('🔄 Fetching cart in background...');
                fetch('<?php echo e(route("cart.get")); ?>')
                    .then(r => r.json())
                    .then(data => {
                        if (data.success && data.html) {
                            window.setCartCache(data.html);
                            // Update display if container exists and panel is open
                            const container = document.getElementById('cartPanelContent');
                            const panel = document.getElementById('panel-cart');
                            if (container && panel && panel.classList.contains('open')) {
                                container.innerHTML = data.html;
                            }
                        }
                        document.getElementById('cartCount') && (document.getElementById('cartCount').textContent = data.cartCount || '0');
                    })
                    .catch(err => console.error('❌ Background cart fetch error', err));
            }
            
            // Make loadCartPanel globally accessible
            window.loadCartPanel = loadCartPanel;

            // Function to reload mini cart - clears cache and reloads
            window.reloadMiniCart = function() {
                console.log('🔄 reloadMiniCart called, clearing cache and fetching fresh');
                window.clearCartCache(); // Clear localStorage cache
                const container = document.getElementById('cartPanelContent');
                if (container) {
                    container.innerHTML = '<div style="padding:20px;text-align:center;color:#999">Đang cập nhật...</div>';
                    fetchCartFromServer(true);
                } else {
                    console.log('Panel not open, cache will be cleared for next open');
                }
            };

            // keyboard accessibility: Escape closes panels; arrow keys navigate icons
            document.addEventListener('keydown', function(e){
                if (e.key === 'Escape') {
                    closeAllPanels();
                    return;
                }

                // navigation inside sidebar
                const active = document.activeElement;
                const sidebarMenu = active?.closest?.('.sidebar-menu');
                if (!sidebarMenu) return;

                const items = Array.from(sidebarMenu.querySelectorAll('.sidebar-menu-item'));
                const idx = items.indexOf(active);
                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    const next = items[(idx + 1) % items.length];
                    next && next.focus();
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    const prev = items[(idx - 1 + items.length) % items.length];
                    prev && prev.focus();
                } else if ((e.key === 'Enter' || e.key === ' ') && idx !== -1) {
                    // toggle panel if focused item is a helper
                    e.preventDefault();
                    items[idx].click();
                }
            });
        })();

        // Show notification toast - MUST BE DEFINED FIRST
        function showNotification(type, message) {
            console.log('🔔 showNotification called:', type, message);
            
            // Remove existing notification
            const existingNotif = document.querySelector('.cart-notification');
            if (existingNotif) {
                console.log('Removing existing notification');
                existingNotif.remove();
            }

            // Icon based on type
            let icon = '';
            let bgColor = '';
            let borderColor = '';
            switch(type) {
                case 'success':
                    icon = '✓';
                    bgColor = '#28a745';
                    borderColor = '#28a745';
                    break;
                case 'error':
                    icon = '✗';
                    bgColor = '#dc3545';
                    borderColor = '#dc3545';
                    break;
                case 'warning':
                    icon = '⚠';
                    bgColor = '#ffc107';
                    borderColor = '#ffc107';
                    break;
                case 'info':
                    icon = 'ℹ';
                    bgColor = '#17a2b8';
                    borderColor = '#17a2b8';
                    break;
                default:
                    icon = '●';
                    bgColor = '#6c757d';
                    borderColor = '#6c757d';
            }

            // Create notification element with inline styles for guaranteed visibility
            const notification = document.createElement('div');
            notification.className = `cart-notification cart-notification-${type}`;
            notification.style.cssText = `
                position: fixed !important;
                top: 20px !important;
                right: 20px !important;
                background: white !important;
                border-radius: 12px !important;
                padding: 16px 24px !important;
                box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3) !important;
                z-index: 999999999 !important;
                min-width: 320px !important;
                max-width: 420px !important;
                display: flex !important;
                align-items: center !important;
                gap: 12px !important;
                border-left: 4px solid ${borderColor} !important;
                animation: slideIn 0.3s ease-out forwards !important;
            `;
            
            notification.innerHTML = `
                <div style="font-size: 24px; color: ${bgColor}; flex-shrink: 0;">${icon}</div>
                <div style="flex: 1;">
                    <div style="font-size: 15px; font-weight: 500; color: #1a1a1a; line-height: 1.4;">${message}</div>
                </div>
                <button onclick="this.parentElement.remove()" style="background: transparent; border: none; font-size: 20px; color: #999; cursor: pointer; padding: 0; width: 24px; height: 24px;">×</button>
            `;

            console.log('Appending notification to body');
            document.body.appendChild(notification);
            console.log('Notification element:', notification);
            console.log('Notification in DOM:', document.querySelector('.cart-notification'));

            // Auto hide and remove after 4 seconds
            setTimeout(() => {
                console.log('Auto-hiding notification');
                notification.style.animation = 'slideOut 0.3s ease-out forwards';
                setTimeout(() => {
                    if (notification.parentElement) {
                        notification.remove();
                        console.log('Notification removed');
                    }
                }, 300);
            }, 4000);
        }

        // Add keyframe animations
        const style = document.createElement('style');
        style.textContent = `
            @keyframes slideIn {
                from {
                    opacity: 0;
                    transform: translateX(400px);
                }
                to {
                    opacity: 1;
                    transform: translateX(0);
                }
            }
            @keyframes slideOut {
                from {
                    opacity: 1;
                    transform: translateX(0);
                }
                to {
                    opacity: 0;
                    transform: translateX(400px);
                }
            }
        `;
        document.head.appendChild(style);

        // Expose showNotification globally immediately
        window.showNotification = showNotification;

        // Add to Cart function
        async function addToCart(productId, quantity = 1) {
            console.log('🛒 Adding to cart:', productId, 'quantity:', quantity);
            
            // Check if user is authenticated
            if (!window.isAuthenticated) {
                console.log('❌ User not authenticated, showing login modal');
                showLoginRequiredModal();
                return false;
            }

            try {
                const response = await fetch('<?php echo e(route("cart.add")); ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        product_id: productId,
                        quantity: quantity
                    })
                });

                const data = await response.json();

                if (data.success) {
                    // Update cart count
                    updateCartCount(data.cartCount);
                    
                    // Reload mini cart
                    if (typeof window.reloadMiniCart === 'function') {
                        setTimeout(() => window.reloadMiniCart(), 100);
                    }
                    
                    // Show success notification
                    showNotification('success', 'Đã thêm vào giỏ hàng!');
                    
                    console.log('✅ Added to cart successfully');
                    return true;
                } else if (data.need_login) {
                    // Server says user needs to login
                    showLoginRequiredModal();
                    return false;
                } else {
                    showNotification('error', data.message || 'Không thể thêm vào giỏ hàng');
                    return false;
                }
            } catch (error) {
                console.error('❌ Error adding to cart:', error);
                showNotification('error', 'Có lỗi xảy ra. Vui lòng thử lại!');
                return false;
            }
        }

        // Update cart quantity
        async function updateCartQuantity(productId, quantity) {
            console.log('🔄 Updating cart quantity:', productId, 'to', quantity);

            // If quantity is 0 or less, remove item
            if (quantity <= 0) {
                return removeFromCart(productId);
            }

            try {
                const response = await fetch('<?php echo e(route("cart.update")); ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        product_id: productId,
                        quantity: quantity
                    })
                });

                const data = await response.json();

                if (data.success) {
                    // Update cart count
                    updateCartCount(data.cartCount);
                    
                    // Reload mini cart
                    if (typeof window.reloadMiniCart === 'function') {
                        setTimeout(() => window.reloadMiniCart(), 100);
                    }
                    
                    // Show success notification (no icon prefix needed)
                    showNotification('success', 'Cập nhật số lượng thành công!');
                    
                    console.log('✅ Cart updated successfully');
                    return data;
                } else {
                    showNotification('error', data.message || 'Không thể cập nhật giỏ hàng');
                    return false;
                }
            } catch (error) {
                console.error('❌ Error updating cart:', error);
                showNotification('error', 'Có lỗi xảy ra. Vui lòng thử lại!');
                return false;
            }
        }

        // Remove from cart
        async function removeFromCart(productId) {
            console.log('🗑️ Removing from cart:', productId);

            try {
                const response = await fetch('<?php echo e(route("cart.remove")); ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        product_id: productId
                    })
                });

                const data = await response.json();

                if (data.success) {
                    // Update cart count
                    updateCartCount(data.cartCount);
                    
                    // Reload mini cart
                    if (typeof window.reloadMiniCart === 'function') {
                        setTimeout(() => window.reloadMiniCart(), 100);
                    }
                    
                    // Show success notification
                    showNotification('success', 'Đã xóa sản phẩm khỏi giỏ hàng!');
                    
                    console.log('✅ Removed from cart successfully');
                    return data;
                } else {
                    showNotification('error', data.message || 'Không thể xóa sản phẩm');
                    return false;
                }
            } catch (error) {
                console.error('❌ Error removing from cart:', error);
                showNotification('error', 'Có lỗi xảy ra. Vui lòng thử lại!');
                return false;
            }
        }

        // Increase cart quantity
        async function increaseCartQuantity(productId, currentQuantity) {
            return updateCartQuantity(productId, currentQuantity + 1);
        }

        // Decrease cart quantity (auto-remove if quantity becomes 0)
        async function decreaseCartQuantity(productId, currentQuantity) {
            const newQuantity = currentQuantity - 1;
            
            // If quantity will be 0, remove directly with notification
            if (newQuantity <= 0) {
                showNotification('info', 'Đang xóa sản phẩm khỏi giỏ hàng...');
                return removeFromCart(productId);
            }
            
            return updateCartQuantity(productId, newQuantity);
        }

        // Handler for increase quantity - GLOBAL (for mini cart)
        function handleIncreaseQty(productId, currentQty) {
            console.log('📈 handleIncreaseQty called:', productId, currentQty);
            increaseCartQuantity(productId, currentQty);
        }

        // Handler for decrease quantity - GLOBAL (for mini cart)
        function handleDecreaseQty(productId, currentQty) {
            console.log('📉 handleDecreaseQty called:', productId, currentQty);
            decreaseCartQuantity(productId, currentQty);
        }

        // Handler for remove item - GLOBAL (for mini cart)
        function handleRemoveItem(productId) {
            console.log('🗑️ handleRemoveItem called:', productId);
            showNotification('info', 'Đang xóa sản phẩm...');
            setTimeout(() => {
                removeFromCart(productId);
            }, 500);
        }

        // Update cart count dynamically
        function updateCartCount(count) {
            const cartCountEl = document.getElementById('cartCount');
            if (cartCountEl) {
                if (count !== undefined) {
                    cartCountEl.textContent = count;
                } else {
                    // Fetch from server
                    fetch('<?php echo e(route("cart.get")); ?>')
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                cartCountEl.textContent = data.cartCount;
                            }
                        })
                        .catch(error => console.error('Error updating cart:', error));
                }
            }
        }

        // Login Required Modal Functions
        function showLoginRequiredModal() {
            console.log('🔔 showLoginRequiredModal called');
            console.log('🔐 window.isAuthenticated =', window.isAuthenticated);
            
            const modal = document.getElementById('loginRequiredModal');
            console.log('📋 Modal element:', modal);
            
            if (modal) {
                modal.style.display = 'flex';
                document.body.style.overflow = 'hidden';
                console.log('✅ Modal displayed');
            } else {
                console.error('❌ Modal element not found!');
            }
        }

        function closeLoginRequiredModal() {
            console.log('🔕 Closing login required modal');
            const modal = document.getElementById('loginRequiredModal');
            if (modal) {
                modal.style.display = 'none';
                document.body.style.overflow = '';
            }
        }

        function openLoginFromRequired() {
            closeLoginRequiredModal();
            setTimeout(() => {
                const loginModal = document.getElementById('loginModal');
                
                if (loginModal) {
                    // Open login modal
                    loginModal.style.display = 'flex';
                    setTimeout(() => {
                        loginModal.classList.add('show');
                    }, 10);
                    document.body.style.overflow = 'hidden';
                    
                    // Clear form if exists
                    const form = document.getElementById('loginModalForm');
                    if (form) {
                        form.reset();
                    }
                    const messageBox = document.getElementById('loginMessageBox');
                    if (messageBox) {
                        messageBox.innerHTML = '';
                    }
                    document.querySelectorAll('.login-error-message').forEach(el => el.textContent = '');
                } else {
                    // Fallback: redirect to login page
                    window.location.href = '<?php echo e(route("login")); ?>';
                }
            }, 200);
        }

        function openRegisterFromRequired() {
            closeLoginRequiredModal();
            setTimeout(() => {
                const registerModal = document.getElementById('registerModal');
                
                if (registerModal) {
                    // Open register modal
                    registerModal.style.display = 'flex';
                    setTimeout(() => {
                        registerModal.classList.add('show');
                    }, 10);
                    document.body.style.overflow = 'hidden';
                    
                    // Clear form if exists
                    const form = document.getElementById('registerModalForm');
                    if (form) {
                        form.reset();
                    }
                    const messageBox = document.getElementById('registerMessageBox');
                    if (messageBox) {
                        messageBox.innerHTML = '';
                    }
                    document.querySelectorAll('.register-error-message').forEach(el => el.textContent = '');
                } else {
                    // Fallback: redirect to register page
                    window.location.href = '<?php echo e(route("register")); ?>';
                }
            }, 200);
        }

        // Function to open login modal from sidebar
        function openLoginModal() {
            const loginModal = document.getElementById('loginModal');
            if (loginModal) {
                loginModal.style.display = 'flex';
                setTimeout(() => {
                    loginModal.classList.add('show');
                }, 10);
                document.body.style.overflow = 'hidden';
                
                // Clear form if exists
                const form = document.getElementById('loginModalForm');
                if (form) {
                    form.reset();
                }
                const messageBox = document.getElementById('loginMessageBox');
                if (messageBox) {
                    messageBox.innerHTML = '';
                }
                document.querySelectorAll('.login-error-message').forEach(el => el.textContent = '');
            } else {
                window.location.href = '<?php echo e(route("login")); ?>';
            }
        }

        // Function to open register modal from sidebar
        function openRegisterModal() {
            const registerModal = document.getElementById('registerModal');
            if (registerModal) {
                registerModal.style.display = 'flex';
                setTimeout(() => {
                    registerModal.classList.add('show');
                }, 10);
                document.body.style.overflow = 'hidden';
                
                // Clear form if exists
                const form = document.getElementById('registerModalForm');
                if (form) {
                    form.reset();
                }
                const messageBox = document.getElementById('registerMessageBox');
                if (messageBox) {
                    messageBox.innerHTML = '';
                }
                document.querySelectorAll('.register-error-message').forEach(el => el.textContent = '');
            } else {
                window.location.href = '<?php echo e(route("register")); ?>';
            }
        }

        // Expose globally
        window.showLoginRequiredModal = showLoginRequiredModal;
        window.closeLoginRequiredModal = closeLoginRequiredModal;
        window.updateCartCount = updateCartCount;
        window.addToCart = addToCart;
        window.updateCartQuantity = updateCartQuantity;
        window.removeFromCart = removeFromCart;
        window.increaseCartQuantity = increaseCartQuantity;
        window.decreaseCartQuantity = decreaseCartQuantity;
        window.handleIncreaseQty = handleIncreaseQty;
        window.handleDecreaseQty = handleDecreaseQty;
        window.handleRemoveItem = handleRemoveItem;
        window.openLoginModal = openLoginModal;
        window.openRegisterModal = openRegisterModal;

        // Set authentication status
        window.isAuthenticated = <?php echo e(auth()->check() ? 'true' : 'false'); ?>;

        // Check URL parameters and auto-open modals
        document.addEventListener('DOMContentLoaded', function() {
            updateCartCount();
            
            // Check if URL has show_modal parameter
            const urlParams = new URLSearchParams(window.location.search);
            const showModal = urlParams.get('show_modal');
            
            if (showModal === 'login') {
                // Open login modal
                setTimeout(() => {
                    openLoginModal();
                    // Remove parameter from URL without reload
                    const newUrl = window.location.pathname;
                    window.history.replaceState({}, document.title, newUrl);
                }, 100);
            } else if (showModal === 'register') {
                // Open register modal
                setTimeout(() => {
                    openRegisterModal();
                    // Remove parameter from URL without reload
                    const newUrl = window.location.pathname;
                    window.history.replaceState({}, document.title, newUrl);
                }, 100);
            }
        });
    </script>
    
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH D:\laravel-app - Copy - Copy\resources\views/layouts/main.blade.php ENDPATH**/ ?>