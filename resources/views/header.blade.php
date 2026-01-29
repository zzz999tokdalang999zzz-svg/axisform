@php
    $publicPath = public_path();
    $viteHot = file_exists($publicPath . DIRECTORY_SEPARATOR . 'hot');
    // We don't use Vite for images: always serve from public/img/
@endphp

    <header class="header">
        <div class="header-container">
            <!-- Mobile Menu Button -->
            <button class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Menu">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <!-- Column 1: Logo -->
            <div class="header-col header-col--left">
                <div class="logo">
                    <a href="{{ url('/') }}">
                        <img src="{{ asset('img/logoweb011.png') }}" alt="Logo">
                    </a>
                </div>
            </div>

            <!-- Column 2: Nav links -->
            <div class="header-col header-col--center">
                <nav class="main-nav" aria-label="Điều hướng chính">
                    @auth
                        @if(Auth::user()->isAdmin())
                            {{-- Menu cho Admin --}}
                            <a href="{{ route('admin.orders') }}" class="main-nav__item">Quản lý đơn hàng</a>
                            <a href="{{ route('admin.inventory') }}" class="main-nav__item">Tồn kho</a>
                            <a href="{{ route('admin.products') }}" class="main-nav__item">Quản lý sản phẩm</a>
                            <a href="{{ route('admin.reviews') }}" class="main-nav__item">Quản lý đánh giá</a>
                            <a href="{{ url('/') }}" class="main-nav__item">Trang khách hàng</a>
                        @else
                            {{-- Menu cho khách hàng --}}
                            <a href="{{ url('/') }}" class="main-nav__item">Trang chủ</a>
                            <a href="{{ url('/about') }}" class="main-nav__item">Giới thiệu</a>
                            <a href="{{ route('products.index') }}" class="main-nav__item">Sản phẩm</a>
                            <a href="{{ url('/design') }}" class="main-nav__item">Thiết kế - Thi công</a>
                        @endif
                    @else
                        {{-- Menu cho người chưa đăng nhập --}}
                        <a href="{{ url('/') }}" class="main-nav__item">Trang chủ</a>
                        <a href="{{ url('/about') }}" class="main-nav__item">Giới thiệu</a>
                        <a href="{{ route('products.index') }}" class="main-nav__item">Sản phẩm</a>
                        <a href="{{ url('/design') }}" class="main-nav__item">Thiết kế - Thi công</a>
                    @endauth
                </nav>
            </div>

            <!-- Column 3: Search, Cart, User -->
            <div class="header-col header-col--right">
                <div class="controls">
                    <!-- Search Form with Autocomplete -->
                    <div class="search-wrapper" style="position: relative;">
                        <form action="{{ route('products.index') }}" method="GET" class="search-form" role="search" id="searchForm">
                            <input type="text" 
                                   name="search" 
                                   id="searchInput"
                                   class="search-box" 
                                   placeholder="Tìm kiếm sản phẩm..." 
                                   aria-label="Tìm kiếm sản phẩm"
                                   autocomplete="off"
                                   value="{{ request('search') }}">
                            <button class="search-btn" type="submit" aria-label="Tìm kiếm">
                                @include('components.icons', ['icon' => 'search', 'width' => 20, 'height' => 20])
                            </button>
                        </form>
                        
                        <!-- Autocomplete Dropdown -->
                        <div id="autocompleteResults" class="autocomplete-dropdown" style="display: none;">
                            <!-- Results will be injected here via JavaScript -->
                        </div>
                    </div>

                    <!-- Wishlist Icon with Badge -->
                    @auth
                    <div class="wishlist-icon-wrapper">
                        <a href="{{ route('wishlist.index') }}" class="wishlist-header-link" aria-label="Danh sách yêu thích">
                            @include('components.icons', ['icon' => 'heart', 'width' => 24, 'height' => 24])
                            <span class="wishlist-count" id="headerWishlistCount" style="display: none;">0</span>
                        </a>
                    </div>
                    @endauth

                    <!-- Mini Cart with Dropdown -->
                    <div class="mini-cart-wrapper">
                        <a href="#" class="cart" aria-label="Giỏ hàng" id="cartBtn">
                            <span class="cart-icon-wrap" aria-hidden="true">
                                @include('components.icons', ['icon' => 'cart', 'width' => 24, 'height' => 24])
                            </span>
                            <span class="cart-count" id="headerCartCount">{{ array_sum(array_column(session()->get('cart', []), 'quantity')) }}</span>
                        </a>

                        <!-- Mini Cart Dropdown -->
                        <div class="mini-cart-dropdown" id="miniCartDropdown" style="display: none;">
                            <div class="mini-cart-header">
                                <h3 style="margin: 0; font-size: 16px; color: #0F1111;">Giỏ hàng của bạn</h3>
                                <button onclick="closeMiniCart()" style="background: none; border: none; font-size: 20px; cursor: pointer; color: #666;">×</button>
                            </div>
                            
                            <div class="mini-cart-items" id="miniCartItems">
                                <!-- Items will be loaded via AJAX -->
                                <div style="text-align: center; padding: 40px 20px; color: #999;">
                                    <p>Giỏ hàng trống</p>
                                </div>
                            </div>
                            
                            <div class="mini-cart-footer">
                                <div class="mini-cart-total">
                                    <span style="font-size: 14px; color: #666;">Tổng cộng:</span>
                                    <span style="font-size: 18px; font-weight: 700; color: #B12704;" id="miniCartTotal">0 ₫</span>
                                </div>
                                <div style="display: flex; gap: 10px; margin-top: 15px;">
                                    <a href="{{ route('cart.index') }}" class="mini-cart-btn mini-cart-btn-secondary" onclick="closeMiniCart()">
                                        Xem giỏ hàng
                                    </a>
                                    <a href="{{ url('/checkout') }}" class="mini-cart-btn mini-cart-btn-primary">
                                        Thanh toán
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="user-account-wrapper">
                        <a href="#" class="user-account" id="userAccountBtn">
                            <span class="user-icon-wrap" aria-hidden="true">
                                @include('components.icons', ['icon' => 'user', 'width' => 28, 'height' => 28])
                            </span>
                            {{-- only icon visible; username hidden in dropdown --}}
                        </a>

                        <!-- User Dropdown Menu -->
                        <div class="user-dropdown" id="userDropdown">
                        @auth
                            <div class="user-dropdown-header">
                                @include('components.icons', ['icon' => 'user', 'width' => 48, 'height' => 48])
                                <div class="dropdown-user-info">
                                    <div class="dropdown-user-name">
                                        {{ Auth::user()->full_name }}
                                        @if(Auth::user()->role === 'admin')
                                            <span style="background: #ff5722; color: white; padding: 2px 8px; border-radius: 12px; font-size: 11px; margin-left: 5px;">ADMIN</span>
                                        @elseif(Auth::user()->role === 'manager')
                                            <span style="background: #9c27b0; color: white; padding: 2px 8px; border-radius: 12px; font-size: 11px; margin-left: 5px;">MANAGER</span>
                                        @elseif(Auth::user()->role === 'staff')
                                            <span style="background: #2196f3; color: white; padding: 2px 8px; border-radius: 12px; font-size: 11px; margin-left: 5px;">STAFF</span>
                                        @elseif(Auth::user()->role === 'affiliate')
                                            <span style="background: #ff9800; color: white; padding: 2px 8px; border-radius: 12px; font-size: 11px; margin-left: 5px;">AFFILIATE</span>
                                        @endif
                                    </div>
                                    <div class="dropdown-user-email">{{ Auth::user()->email }}</div>
                                </div>
                            </div>
                            <div class="user-dropdown-divider"></div>
                            
                            @if(Auth::user()->isAdmin())
                                {{-- Menu dropdown cho Admin --}}
                                <a href="{{ route('admin.dashboard') }}" class="user-dropdown-item">
                                    @include('components.icons', ['icon' => 'dashboard', 'width' => 18, 'height' => 18])
                                    Admin Dashboard
                                </a>
                                <a href="{{ route('admin.orders') }}" class="user-dropdown-item">
                                    @include('components.icons', ['icon' => 'package', 'width' => 18, 'height' => 18])
                                    Quản lý đơn hàng
                                </a>
                                <a href="{{ route('admin.products') }}" class="user-dropdown-item">
                                    @include('components.icons', ['icon' => 'boxes', 'width' => 18, 'height' => 18])
                                    Quản lý sản phẩm
                                </a>
                                <a href="{{ route('admin.staff.index') }}" class="user-dropdown-item">
                                    @include('components.icons', ['icon' => 'people', 'width' => 18, 'height' => 18])
                                    Quản lý nhân viên
                                </a>
                            @elseif(in_array(Auth::user()->role, ['manager', 'staff']))
                                {{-- Menu dropdown cho Manager/Staff --}}
                                <a href="{{ route('profile.show') }}" class="user-dropdown-item">
                                    @include('components.icons', ['icon' => 'user', 'width' => 18, 'height' => 18])
                                    Tài khoản của tôi
                                </a>
                                <a href="{{ route('admin.orders') }}" class="user-dropdown-item">
                                    @include('components.icons', ['icon' => 'package', 'width' => 18, 'height' => 18])
                                    Quản lý đơn hàng
                                </a>
                                @if(Auth::user()->role === 'manager')
                                <a href="{{ route('admin.products') }}" class="user-dropdown-item">
                                    @include('components.icons', ['icon' => 'boxes', 'width' => 18, 'height' => 18])
                                    Quản lý sản phẩm
                                </a>
                                <a href="{{ route('admin.inventory') }}" class="user-dropdown-item">
                                    @include('components.icons', ['icon' => 'boxes', 'width' => 18, 'height' => 18])
                                    Quản lý tồn kho
                                </a>
                                @endif
                            @else
                                {{-- Menu dropdown cho Customer/Staff/Manager --}}
                                <a href="{{ route('profile.show') }}" class="user-dropdown-item">
                                    @include('components.icons', ['icon' => 'user', 'width' => 18, 'height' => 18])
                                    Tài khoản của tôi
                                </a>
                                <a href="{{ route('orders.index') }}" class="user-dropdown-item">
                                    @include('components.icons', ['icon' => 'package', 'width' => 18, 'height' => 18])
                                    Đơn hàng của tôi
                                </a>
                                
                                {{-- CHỈ CUSTOMER MỚI THẤY MENU NÂNG CẤP --}}
                                @if(Auth::user()->role === 'customer')
                                <a href="{{ route('role-request.create') }}" class="user-dropdown-item" style="color: #f57c00; font-weight: 600;">
                                    @include('components.icons', ['icon' => 'upgrade', 'width' => 18, 'height' => 18])
                                    Nâng cấp tài khoản
                                </a>
                                <a href="{{ route('role-request.my-requests') }}" class="user-dropdown-item">
                                    @include('components.icons', ['icon' => 'file-check', 'width' => 18, 'height' => 18])
                                    Yêu cầu của tôi
                                </a>
                                @endif
                            @endif
                            
                            {{-- WISHLIST CHO TẤT CẢ USER --}}
                            <a href="{{ route('wishlist.index') }}" class="user-dropdown-item">
                                @include('components.icons', ['icon' => 'wishlist', 'width' => 18, 'height' => 18])
                                Danh sách yêu thích
                            </a>
                            <div class="user-dropdown-divider"></div>
                            <form action="{{ route('logout') }}" method="POST" class="logout-form">
                                @csrf
                                <button type="submit" class="user-dropdown-item logout-btn">
                                    @include('components.icons', ['icon' => 'logout', 'width' => 18, 'height' => 18])
                                    Đăng xuất
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="user-dropdown-item">
                                @include('components.icons', ['icon' => 'login', 'width' => 18, 'height' => 18])
                                Đăng nhập
                            </a>
                            <a href="{{ route('register') }}" class="user-dropdown-item">
                                @include('components.icons', ['icon' => 'register', 'width' => 18, 'height' => 18])
                                Đăng ký
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Login Required Modal -->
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
    </style>

    <!-- Mobile Navigation -->
    <div class="mobile-nav-overlay" id="mobileNavOverlay"></div>
    <nav class="mobile-nav" id="mobileNav">
        @auth
            @if(Auth::user()->isAdmin())
                <a href="{{ route('admin.orders') }}" class="mobile-nav__item">Quản lý đơn hàng</a>
                <a href="{{ route('admin.inventory') }}" class="mobile-nav__item">Tồn kho</a>
                <a href="{{ route('admin.products') }}" class="mobile-nav__item">Quản lý sản phẩm</a>
                <a href="{{ route('admin.reviews') }}" class="mobile-nav__item">Quản lý đánh giá</a>
                <a href="{{ url('/') }}" class="mobile-nav__item">Trang khách hàng</a>
            @else
                <a href="{{ url('/') }}" class="mobile-nav__item">Trang chủ</a>
                <a href="{{ url('/about') }}" class="mobile-nav__item">Giới thiệu</a>
                <a href="{{ route('products.index') }}" class="mobile-nav__item">Sản phẩm</a>
                <a href="{{ url('/design') }}" class="mobile-nav__item">Thiết kế - Thi công</a>
                @if(Auth::user()->role === 'customer')
                <a href="{{ route('role-request.create') }}" class="mobile-nav__item" style="color: #f57c00; font-weight: 600;">⭐ Nâng cấp tài khoản</a>
                @endif
            @endif
        @else
            <a href="{{ url('/') }}" class="mobile-nav__item">Trang chủ</a>
            <a href="{{ url('/about') }}" class="mobile-nav__item">Giới thiệu</a>
            <a href="{{ route('products.index') }}" class="mobile-nav__item">Sản phẩm</a>
            <a href="{{ url('/design') }}" class="mobile-nav__item">Thiết kế - Thi công</a>
            <a href="{{ url('/news') }}" class="mobile-nav__item">Tin tức</a>
        @endauth
    </nav>

    <!-- Auth Modal - Đăng nhập hoặc Đăng ký -->
    <div class="auth-modal-overlay" id="authModalOverlay"></div>
    <div class="auth-modal" id="authModal">
        <div class="auth-modal-content">
            <button class="btn-close-auth-modal" id="closeAuthModal">&times;</button>
            <div class="auth-modal-icon">
                <svg width="80" height="80" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="12" cy="12" r="10" stroke="#667eea" stroke-width="2"/>
                    <path d="M12 8v4m0 4h.01" stroke="#667eea" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </div>
            <h2 class="auth-modal-title">Bạn cần đăng nhập</h2>
            <p class="auth-modal-message">Để tiếp tục mua hàng, vui lòng đăng nhập hoặc tạo tài khoản mới</p>
            <div class="auth-modal-buttons">
                <a href="{{ route('login') }}" class="btn-auth-login" id="btnAuthLogin">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                        <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4M10 17l5-5-5-5M15 12H3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Đăng nhập
                </a>
                <a href="{{ route('register') }}" class="btn-auth-register" id="btnAuthRegister">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2M8.5 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM20 8v6M23 11h-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Đăng ký
                </a>
            </div>
        </div>
    </div>

    <!-- Toast Notifications Container -->
    <div class="toast-container" id="toastContainer"></div>

    <link rel="stylesheet" href="{{ asset('css/header.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ asset('css/cart.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ asset('css/toast.css') }}?v={{ time() }}">
    <style>
        /* Auth Modal Styles */
        .auth-modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(4px);
            z-index: 99998;
            display: none;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .auth-modal-overlay.show {
            display: block;
            opacity: 1;
        }

        .auth-modal {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) scale(0.7);
            background: white;
            border-radius: 20px;
            padding: 0;
            z-index: 99999;
            max-width: 500px;
            width: 90%;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            display: none;
            opacity: 0;
            transition: all 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }

        .auth-modal.show {
            display: block;
            opacity: 1;
            transform: translate(-50%, -50%) scale(1);
        }

        .auth-modal-content {
            padding: 50px 40px 40px;
            text-align: center;
            position: relative;
        }

        .btn-close-auth-modal {
            position: absolute;
            top: 15px;
            right: 15px;
            background: #f5f5f5;
            border: none;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            font-size: 24px;
            color: #666;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            line-height: 1;
        }

        .btn-close-auth-modal:hover {
            background: #e0e0e0;
            color: #333;
            transform: rotate(90deg);
        }

        .auth-modal-icon {
            margin-bottom: 25px;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        .auth-modal-title {
            font-size: 28px;
            font-weight: 700;
            color: #2E2E2E;
            margin-bottom: 15px;
        }

        .auth-modal-message {
            font-size: 16px;
            color: #666;
            margin-bottom: 35px;
            line-height: 1.6;
        }

        .auth-modal-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
        }

        .btn-auth-login,
        .btn-auth-register {
            flex: 1;
            padding: 16px 24px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 700;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.3s ease;
            border: 2px solid transparent;
            cursor: pointer;
        }

        .btn-auth-login {
            background: linear-gradient(135deg, #81c784 0%, #66bb6a 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(129, 199, 132, 0.4);
        }

        .btn-auth-login:hover {
            background: linear-gradient(135deg, #66bb6a 0%, #4caf50 100%);
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(129, 199, 132, 0.6);
        }

        .btn-auth-register {
            background: linear-gradient(135deg, #bcaaa4 0%, #a1887f 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(188, 170, 164, 0.4);
        }

        .btn-auth-register:hover {
            background: linear-gradient(135deg, #a1887f 0%, #8d6e63 100%);
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(188, 170, 164, 0.6);
        }

        @media (max-width: 600px) {
            .auth-modal-content {
                padding: 40px 25px 30px;
            }

            .auth-modal-buttons {
                flex-direction: column;
            }

            .btn-auth-login,
            .btn-auth-register {
                width: 100%;
            }
        }
    </style>
    <script>
        // Expose authentication status to JS and CSRF token
        window.isAuthenticated = @json(Auth::check());
        console.log('🔐 Auth Status:', window.isAuthenticated, '| User:', @json(Auth::check() ? Auth::user()->full_name : 'Guest'));
        // CSRF token
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
        
        // User dropdown toggle
        document.addEventListener('DOMContentLoaded', function() {
            const userAccountBtn = document.getElementById('userAccountBtn');
            const userDropdown = document.getElementById('userDropdown');

            if (userAccountBtn && userDropdown) {
                userAccountBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    userDropdown.classList.toggle('show');
                });

                // Close when clicking outside
                document.addEventListener('click', function(e) {
                    if (!userDropdown.contains(e.target) && !userAccountBtn.contains(e.target)) {
                        userDropdown.classList.remove('show');
                    }
                });
            }

            // ========================================
            // MOBILE MENU
            // ========================================
            const mobileMenuBtn = document.getElementById('mobileMenuBtn');
            const mobileNav = document.getElementById('mobileNav');
            const mobileNavOverlay = document.getElementById('mobileNavOverlay');

            if (mobileMenuBtn && mobileNav && mobileNavOverlay) {
                // Toggle mobile menu
                mobileMenuBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    mobileMenuBtn.classList.toggle('active');
                    mobileNav.classList.toggle('active');
                    mobileNavOverlay.classList.toggle('active');
                    document.body.style.overflow = mobileNav.classList.contains('active') ? 'hidden' : '';
                });

                // Close when clicking overlay
                mobileNavOverlay.addEventListener('click', function() {
                    mobileMenuBtn.classList.remove('active');
                    mobileNav.classList.remove('active');
                    mobileNavOverlay.classList.remove('active');
                    document.body.style.overflow = '';
                });

                // Close when clicking a link
                document.querySelectorAll('.mobile-nav__item').forEach(item => {
                    item.addEventListener('click', function() {
                        mobileMenuBtn.classList.remove('active');
                        mobileNav.classList.remove('active');
                        mobileNavOverlay.classList.remove('active');
                        document.body.style.overflow = '';
                    });
                });
            }
            
            // Mini cart functionality
            initMiniCart();

            // Load wishlist count
            loadWishlistCount();
        });
        
        // Initialize mini cart
        function initMiniCart() {
            const cartBtn = document.getElementById('cartBtn');
            const miniCart = document.getElementById('miniCart');
            const miniCartOverlay = document.getElementById('miniCartOverlay');
            const closeMiniCart = document.getElementById('closeMiniCart');
            
            // Open mini cart
            if (cartBtn) {
                cartBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    loadMiniCart();
                    miniCart.classList.add('show');
                    miniCartOverlay.classList.add('show');
                    document.body.style.overflow = 'hidden';
                });
            }
            
            // Close mini cart
            function closeMiniCartFunc() {
                miniCart.classList.remove('show');
                miniCartOverlay.classList.remove('show');
                document.body.style.overflow = '';
            }
            
            if (closeMiniCart) {
                closeMiniCart.addEventListener('click', closeMiniCartFunc);
            }
            
            if (miniCartOverlay) {
                miniCartOverlay.addEventListener('click', closeMiniCartFunc);
            }
        }
        
        /* OLD MINI CART CODE - REMOVED
        // Load mini cart content
        function loadMiniCart() {
            fetch('{{ url("/cart/get") }}')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        renderMiniCart(data.cart, data.cartTotal);
                        updateCartCount(data.cartCount);
                    }
                })
                .catch(error => console.error('Error:', error));
        }
        
        // Render mini cart items
        function renderMiniCart(cart, total) {
            const miniCartItems = document.getElementById('miniCartItems');
            const miniCartTotal = document.getElementById('miniCartTotal');
            
            if (Object.keys(cart).length === 0) {
                miniCartItems.innerHTML = `
                    <div class="mini-cart-empty">
                        <p class="mini-cart-empty-text">Giỏ hàng của bạn đang trống</p>
                    </div>
                `;
            } else {
                let html = '';
                for (let productId in cart) {
                    const item = cart[productId];
                    html += `
                        <div class="mini-cart-item" data-product-id="${productId}">
                            <div class="mini-cart-item-image">
                                <img src="{{ asset('img/products/') }}/${item.anh_sanpham}" alt="${item.ten_sanpham}">
                            </div>
                            <div class="mini-cart-item-details">
                                <h4 class="mini-cart-item-name">${item.ten_sanpham}</h4>
                                <p class="mini-cart-item-color">MÀU TRẮNG</p>
                                <div class="mini-cart-item-bottom">
                                    <div class="mini-cart-qty-control">
                                        <button class="mini-cart-qty-btn mini-qty-decrease" data-product-id="${productId}">-</button>
                                        <input type="number" class="mini-cart-qty-input" value="${item.quantity}" readonly>
                                        <button class="mini-cart-qty-btn mini-qty-increase" data-product-id="${productId}">+</button>
                                    </div>
                                    <span class="mini-cart-item-price">${formatPrice(item.gia * item.quantity)}₫</span>
                                    <button class="btn-remove-mini-item" data-product-id="${productId}">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                            <path d="M18 6L6 18M6 6l12 12" stroke-width="2" stroke-linecap="round"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    `;
                }
                miniCartItems.innerHTML = html;
                
                // Add event listeners for quantity buttons
                document.querySelectorAll('.mini-qty-decrease, .mini-qty-increase').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const productId = this.dataset.productId;
                        const item = document.querySelector(`.mini-cart-item[data-product-id="${productId}"]`);
                        const qtyInput = item.querySelector('.mini-cart-qty-input');
                        let quantity = parseInt(qtyInput.value);
                        
                        if (this.classList.contains('mini-qty-decrease')) {
                            quantity = Math.max(1, quantity - 1);
                        } else {
                            quantity += 1;
                        }
                        
                        updateCartQuantity(productId, quantity);
                    });
                });
                
                // Add event listeners for remove buttons
                document.querySelectorAll('.btn-remove-mini-item').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const productId = this.dataset.productId;
                        removeFromMiniCart(productId);
                    });
                });
            }
            
            miniCartTotal.textContent = formatPrice(total) + '₫';
        }
        
        // Update cart quantity
        function updateCartQuantity(productId, quantity) {
            fetch('{{ url("/cart/update") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    product_id: productId,
                    quantity: quantity
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    renderMiniCart(data.cart, data.cartTotal);
                    updateCartCount(data.cartCount);
                }
            })
            .catch(error => console.error('Error:', error));
        }
        
        // Remove from cart
        function removeFromMiniCart(productId) {
            fetch('{{ url("/cart/remove") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    product_id: productId
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    renderMiniCart(data.cart, data.cartTotal);
                    updateCartCount(data.cartCount);
                }
            })
            .catch(error => console.error('Error:', error));
        }
        END OLD MINI CART CODE */
        
        // Update cart count in header
        function updateCartCount(count) {
            const cartCount = document.querySelector('.cart-count');
            if (cartCount) {
                cartCount.textContent = count;
            }
        }
        
        // Format price
        function formatPrice(price) {
            return new Intl.NumberFormat('vi-VN').format(price);
        }
        
        // Add to cart function (to be called from product pages)
        function addToCart(productId, quantity = 1) {
            // If user is not authenticated, show login required modal
            if (!window.isAuthenticated) {
                showLoginRequiredModal();
                return;
            }

            fetch('{{ url("/cart/add") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    product_id: productId,
                    quantity: quantity
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.need_login) {
                    // Server indicates login required (session expired, etc.)
                    showLoginRequiredModal();
                    return;
                }

                if (data.success) {
                    updateCartCount(data.cartCount);
                    // Show new mini cart dropdown
                    loadMiniCart();
                    toggleMiniCart();

                    // Show success toast notification
                    showSuccessToast('✓ Đã thêm sản phẩm vào giỏ hàng!');
                } else if (data.message) {
                    // Generic error message from server
                    showSuccessToast(data.message);
                }
            })
            .catch(error => console.error('Error:', error));
        }

        // ========================================
        // WISHLIST COUNTER
        // ========================================
        function loadWishlistCount() {
            @auth
            fetch('{{ route("wishlist.ids") }}')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        updateWishlistCount(data.count);
                    }
                })
                .catch(error => console.error('Wishlist count error:', error));
            @endauth
        }

        function updateWishlistCount(count) {
            const wishlistCountEl = document.getElementById('headerWishlistCount');
            if (wishlistCountEl) {
                wishlistCountEl.textContent = count;
                wishlistCountEl.style.display = count > 0 ? 'flex' : 'none';
            }
        }

        // Expose to global scope for body.blade.php toggleWishlist
        window.updateWishlistCount = updateWishlistCount;
        
        // ========================================
        // TOAST NOTIFICATIONS SYSTEM
        // ========================================
        const ToastManager = {
            container: null,
            toasts: [],
            
            init() {
                this.container = document.getElementById('toastContainer');
                if (!this.container) {
                    this.container = document.createElement('div');
                    this.container.id = 'toastContainer';
                    this.container.className = 'toast-container';
                    document.body.appendChild(this.container);
                }
            },
            
            show(message, type = 'success', duration = 4000, title = null) {
                if (!this.container) this.init();
                
                const toast = this.createToast(message, type, duration, title);
                this.container.appendChild(toast);
                this.toasts.push(toast);
                
                // Trigger animation
                setTimeout(() => toast.style.opacity = '1', 10);
                
                // Auto dismiss
                if (duration > 0) {
                    setTimeout(() => this.dismiss(toast), duration);
                }
                
                return toast;
            },
            
            createToast(message, type, duration, title) {
                const toast = document.createElement('div');
                toast.className = `toast ${type}`;
                
                const icons = {
                    success: '<svg width="24" height="24" fill="currentColor" viewBox="0 0 16 16"><path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/></svg>',
                    error: '<svg width="24" height="24" fill="currentColor" viewBox="0 0 16 16"><path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM5.354 4.646a.5.5 0 1 0-.708.708L7.293 8l-2.647 2.646a.5.5 0 0 0 .708.708L8 8.707l2.646 2.647a.5.5 0 0 0 .708-.708L8.707 8l2.647-2.646a.5.5 0 0 0-.708-.708L8 7.293 5.354 4.646z"/></svg>',
                    warning: '<svg width="24" height="24" fill="currentColor" viewBox="0 0 16 16"><path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/></svg>',
                    info: '<svg width="24" height="24" fill="currentColor" viewBox="0 0 16 16"><path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm.93-9.412-1 4.705c-.07.34.029.533.304.533.194 0 .487-.07.686-.246l-.088.416c-.287.346-.92.598-1.465.598-.703 0-1.002-.422-.808-1.319l.738-3.468c.064-.293.006-.399-.287-.47l-.451-.081.082-.381 2.29-.287zM8 5.5a1 1 0 1 1 0-2 1 1 0 0 1 0 2z"/></svg>'
                };
                
                const titles = {
                    success: title || 'Thành công',
                    error: title || 'Lỗi',
                    warning: title || 'Cảnh báo',
                    info: title || 'Thông tin'
                };
                
                toast.innerHTML = `
                    <div class="toast-icon">${icons[type]}</div>
                    <div class="toast-content">
                        <div class="toast-title">${titles[type]}</div>
                        <div class="toast-message">${message}</div>
                    </div>
                    <button class="toast-close" onclick="ToastManager.dismiss(this.parentElement)">×</button>
                    ${duration > 0 ? `<div class="toast-progress" style="animation-duration: ${duration}ms"></div>` : ''}
                `;
                
                return toast;
            },
            
            dismiss(toast) {
                toast.classList.add('hiding');
                setTimeout(() => {
                    if (toast.parentElement) {
                        toast.remove();
                    }
                    this.toasts = this.toasts.filter(t => t !== toast);
                }, 300);
            },
            
            // Convenience methods
            success(message, duration) {
                return this.show(message, 'success', duration);
            },
            
            error(message, duration) {
                return this.show(message, 'error', duration);
            },
            
            warning(message, duration) {
                return this.show(message, 'warning', duration);
            },
            
            info(message, duration) {
                return this.show(message, 'info', duration);
            },
            
            clear() {
                this.toasts.forEach(toast => this.dismiss(toast));
            }
        };

        // Initialize on load
        document.addEventListener('DOMContentLoaded', () => ToastManager.init());

        // Legacy support - replace old showSuccessToast
        function showSuccessToast(message) {
            ToastManager.success(message);
        }

        // Expose globally
        window.toast = ToastManager;
        window.showToast = (msg, type) => ToastManager.show(msg, type || 'success');

        // Guard checkout links: require login to proceed
        document.addEventListener('DOMContentLoaded', function() {
            // Attach to any checkout buttons/links
            const checkoutSelectors = document.querySelectorAll('.btn-mini-checkout, .btn-checkout, a[href="{{ url('/checkout') }}"]');
            checkoutSelectors.forEach(el => {
                el.addEventListener('click', function(e) {
                    if (!window.isAuthenticated) {
                        e.preventDefault();
                        showAuthModal();
                    }
                });
            });

            // If server flashed a success message in session, show toast on load
            @if(session('success'))
                showSuccessToast(@json(session('success')));
                // Clear session after showing (prevent showing again on F5)
                @php session()->forget('success'); @endphp
            @endif

            // Init auth modal close handlers
            initAuthModal();
        });

        // Initialize auth modal
        function initAuthModal() {
            const authModal = document.getElementById('authModal');
            const authModalOverlay = document.getElementById('authModalOverlay');
            const closeAuthModal = document.getElementById('closeAuthModal');
            const btnAuthLogin = document.getElementById('btnAuthLogin');
            const btnAuthRegister = document.getElementById('btnAuthRegister');

            // Close modal handlers
            function closeAuthModalFunc() {
                authModal.classList.remove('show');
                authModalOverlay.classList.remove('show');
                document.body.style.overflow = '';
                // Remember that user closed the modal (don't show again this session)
                sessionStorage.setItem('authModalClosed', 'true');
            }

            if (closeAuthModal) {
                closeAuthModal.addEventListener('click', closeAuthModalFunc);
            }

            if (authModalOverlay) {
                authModalOverlay.addEventListener('click', closeAuthModalFunc);
            }

            // Add return URL to login/register links
            if (btnAuthLogin) {
                btnAuthLogin.addEventListener('click', function(e) {
                    e.preventDefault();
                    const returnUrl = window.location.pathname + window.location.search;
                    window.location.href = '{{ route("login") }}?redirect=' + encodeURIComponent(returnUrl);
                });
            }

            if (btnAuthRegister) {
                btnAuthRegister.addEventListener('click', function(e) {
                    e.preventDefault();
                    const returnUrl = window.location.pathname + window.location.search;
                    window.location.href = '{{ route("register") }}?redirect=' + encodeURIComponent(returnUrl);
                });
            }
        }

        // Show auth modal
        function showAuthModal() {
            // ADD STACK TRACE TO DEBUG
            console.log('🚨 showAuthModal called from:');
            console.trace();
            console.log('🔐 window.isAuthenticated =', window.isAuthenticated);
            
            // CRITICAL FIX: If user is already authenticated, DON'T show modal!
            if (window.isAuthenticated === true) {
                console.warn('⚠️ User is already authenticated! Not showing auth modal.');
                return;
            }
            
            // Check if user already closed modal in this session
            if (sessionStorage.getItem('authModalClosed') === 'true') {
                console.log('Modal already dismissed, redirecting to login');
                // User already dismissed, just redirect to login instead
                window.location.href = '{{ route("login") }}?redirect=' + encodeURIComponent(window.location.pathname);
                return;
            }

            const authModal = document.getElementById('authModal');
            const authModalOverlay = document.getElementById('authModalOverlay');
            
            if (!authModal || !authModalOverlay) {
                console.error('Auth modal elements not found!');
                return;
            }
            
            console.log('Showing auth modal');
            authModal.classList.add('show');
            authModalOverlay.classList.add('show');
            document.body.style.overflow = 'hidden';
        }

        // ========================================
        // LOGIN REQUIRED MODAL
        // ========================================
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
                if (typeof showAuthModal === 'function') {
                    showAuthModal();
                } else {
                    window.location.href = '{{ route("login") }}';
                }
            }, 200);
        }

        function openRegisterFromRequired() {
            closeLoginRequiredModal();
            setTimeout(() => {
                if (typeof showAuthModal === 'function') {
                    showAuthModal();
                    setTimeout(() => {
                        const registerTab = document.querySelector('.auth-tab[data-tab="register"]');
                        if (registerTab) {
                            registerTab.click();
                        }
                    }, 100);
                } else {
                    window.location.href = '{{ route("register") }}';
                }
            }, 200);
        }

        // Expose globally
        window.showLoginRequiredModal = showLoginRequiredModal;
        window.closeLoginRequiredModal = closeLoginRequiredModal;

        // Buy now function (add to cart and go to checkout)
        function buyNow(productId, quantity = 1) {
            // If user is not authenticated, show login required modal
            if (!window.isAuthenticated) {
                showLoginRequiredModal();
                return;
            }

            // Add to cart first
            fetch('{{ url("/cart/add") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    product_id: productId,
                    quantity: quantity
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.need_login) {
                    showAuthModal();
                    return;
                }

                if (data.success) {
                    // Redirect to checkout immediately
                    window.location.href = '{{ url("/checkout") }}';
                } else if (data.message) {
                    showSuccessToast(data.message);
                }
            })
            .catch(error => console.error('Error:', error));
        }

        // ========================================
        // SEARCH AUTOCOMPLETE
        // ========================================
        const searchInput = document.getElementById('searchInput');
        const autocompleteResults = document.getElementById('autocompleteResults');
        let searchTimeout = null;

        if (searchInput) {
            // Search on input
            searchInput.addEventListener('input', function() {
                const query = this.value.trim();
                
                // Clear previous timeout
                clearTimeout(searchTimeout);
                
                // Hide results if query too short
                if (query.length < 2) {
                    autocompleteResults.style.display = 'none';
                    return;
                }
                
                // Debounce search (wait 300ms after user stops typing)
                searchTimeout = setTimeout(() => {
                    fetchSearchResults(query);
                }, 300);
            });

            // Hide results when clicking outside
            document.addEventListener('click', function(e) {
                if (!e.target.closest('.search-wrapper')) {
                    autocompleteResults.style.display = 'none';
                }
            });

            // Show results when focusing input (if has results)
            searchInput.addEventListener('focus', function() {
                if (autocompleteResults.children.length > 0) {
                    autocompleteResults.style.display = 'block';
                }
            });
        }

        function fetchSearchResults(query) {
            fetch(`{{ route('products.search.autocomplete') }}?q=${encodeURIComponent(query)}`)
                .then(response => response.json())
                .then(products => {
                    if (products.length === 0) {
                        autocompleteResults.innerHTML = '<div style="padding: 15px; text-align: center; color: #999;">Không tìm thấy sản phẩm</div>';
                        autocompleteResults.style.display = 'block';
                        return;
                    }

                    // Build results HTML
                    let html = '';
                    products.forEach(product => {
                        // Handle both Cloudinary URLs and local paths
                        let imageUrl = product.anh_sanpham;
                        if (!imageUrl.startsWith('http')) {
                            imageUrl = `{{ asset('img/products/') }}/${imageUrl}`;
                        }
                        const productUrl = `{{ url('products') }}/${product.id}`;
                        const price = new Intl.NumberFormat('vi-VN').format(product.gia);
                        
                        html += `
                            <a href="${productUrl}" class="autocomplete-item">
                                <img src="${imageUrl}" alt="${product.ten_sanpham}" class="autocomplete-item-image">
                                <div class="autocomplete-item-info">
                                    <div class="autocomplete-item-name">${product.ten_sanpham}</div>
                                    <div class="autocomplete-item-meta">
                                        <span class="autocomplete-item-category">${product.loai_sanpham}</span>
                                        <span class="autocomplete-item-price">${price} ₫</span>
                                    </div>
                                </div>
                            </a>
                        `;
                    });

                    autocompleteResults.innerHTML = html;
                    autocompleteResults.style.display = 'block';
                })
                .catch(error => {
                    console.error('Search error:', error);
                });
        }

        // ========================================
        // MINI CART DROPDOWN
        // ========================================
        const cartBtn = document.getElementById('cartBtn');
        const miniCartDropdown = document.getElementById('miniCartDropdown');
        let cartDropdownTimeout = null;

        if (cartBtn) {
            // Toggle mini cart on click
            cartBtn.addEventListener('click', function(e) {
                e.preventDefault();
                toggleMiniCart();
            });

            // Keep dropdown open when hovering over it
            miniCartDropdown.addEventListener('mouseenter', function() {
                clearTimeout(cartDropdownTimeout);
            });

            miniCartDropdown.addEventListener('mouseleave', function() {
                cartDropdownTimeout = setTimeout(() => {
                    miniCartDropdown.style.display = 'none';
                }, 300);
            });

            // Close when clicking outside
            document.addEventListener('click', function(e) {
                if (!e.target.closest('.mini-cart-wrapper')) {
                    miniCartDropdown.style.display = 'none';
                }
            });
        }

        function toggleMiniCart() {
            if (miniCartDropdown.style.display === 'none') {
                loadMiniCart();
                miniCartDropdown.style.display = 'block';
            } else {
                miniCartDropdown.style.display = 'none';
            }
        }

        function closeMiniCart() {
            miniCartDropdown.style.display = 'none';
        }

        function loadMiniCart() {
            fetch('{{ route("cart.get") }}')
                .then(response => response.json())
                .then(data => {
                    updateMiniCartUI(data);
                })
                .catch(error => console.error('Error loading cart:', error));
        }

        function updateMiniCartUI(data) {
            const miniCartItems = document.getElementById('miniCartItems');
            const miniCartTotal = document.getElementById('miniCartTotal');
            const headerCartCount = document.getElementById('headerCartCount');

            // Update header cart count
            if (headerCartCount) {
                headerCartCount.textContent = data.cartCount || 0;
            }

            // Update total
            if (miniCartTotal) {
                const total = new Intl.NumberFormat('vi-VN').format(data.cartTotal || 0);
                miniCartTotal.textContent = total + ' ₫';
            }

            // Check if cart is empty
            if (!data.cart || Object.keys(data.cart).length === 0) {
                miniCartItems.innerHTML = `
                    <div style="text-align: center; padding: 40px 20px; color: #999;">
                        <svg width="64" height="64" fill="currentColor" viewBox="0 0 16 16" style="opacity: 0.3; margin-bottom: 10px;">
                            <path d="M0 2.5A.5.5 0 0 1 .5 2H2a.5.5 0 0 1 .485.379L2.89 4H14.5a.5.5 0 0 1 .485.621l-1.5 6A.5.5 0 0 1 13 11H4a.5.5 0 0 1-.485-.379L1.61 3H.5a.5.5 0 0 1-.5-.5zM3.14 5l1.25 5h8.22l1.25-5H3.14zM5 13a1 1 0 1 0 0 2 1 1 0 0 0 0-2zm-2 1a2 2 0 1 1 4 0 2 2 0 0 1-4 0zm9-1a1 1 0 1 0 0 2 1 1 0 0 0 0-2zm-2 1a2 2 0 1 1 4 0 2 2 0 0 1-4 0z"/>
                        </svg>
                        <p>Giỏ hàng trống</p>
                    </div>
                `;
                return;
            }

            // Build items HTML from cart object
            let html = '';
            for (let productId in data.cart) {
                const item = data.cart[productId];
                // Handle both Cloudinary URLs and local paths
                let imageUrl = item.anh_sanpham;
                if (!imageUrl.startsWith('http')) {
                    imageUrl = `{{ asset('img/products/') }}/${imageUrl}`;
                }
                const price = new Intl.NumberFormat('vi-VN').format(item.gia);
                const subtotal = new Intl.NumberFormat('vi-VN').format(item.gia * item.quantity);
                
                html += `
                    <div class="mini-cart-item" data-product-id="${productId}">
                        <img src="${imageUrl}" alt="${item.ten_sanpham}" class="mini-cart-item-image" onerror="this.src='{{ asset('img/placeholder.png') }}'">
                        <div class="mini-cart-item-info">
                            <div class="mini-cart-item-name">${item.ten_sanpham}</div>
                            <div class="mini-cart-item-price">${subtotal} ₫</div>
                            <div class="mini-cart-item-qty">
                                <button onclick="updateCartQuantity(${productId}, ${item.quantity - 1})" class="mini-cart-qty-btn">−</button>
                                <input type="number" value="${item.quantity}" min="1" max="99" 
                                       onchange="updateCartQuantity(${productId}, this.value)" 
                                       class="mini-cart-qty-input">
                                <button onclick="updateCartQuantity(${productId}, ${item.quantity + 1})" class="mini-cart-qty-btn">+</button>
                            </div>
                        </div>
                        <button onclick="removeFromCart(${productId})" class="mini-cart-item-remove" title="Xóa">×</button>
                    </div>
                `;
            }

            miniCartItems.innerHTML = html;
        }

        // Update cart quantity via AJAX
        function updateCartQuantity(productId, newQuantity) {
            if (newQuantity < 1) {
                removeFromCart(productId);
                return;
            }

            fetch('{{ route("cart.update") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    product_id: productId,
                    quantity: newQuantity
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    updateMiniCartUI(data);
                    // Update cart page if user is on it
                    if (window.location.pathname.includes('/cart')) {
                        location.reload();
                    }
                }
            })
            .catch(error => console.error('Error updating cart:', error));
        }

        // Remove from cart via AJAX
        function removeFromCart(productId) {
            if (!confirm('Bạn có chắc muốn xóa sản phẩm này?')) {
                return;
            }

            fetch('{{ route("cart.remove") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    product_id: productId
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    updateMiniCartUI(data);
                    
                    // Animate removal
                    const item = document.querySelector(`[data-product-id="${productId}"]`);
                    if (item) {
                        item.style.animation = 'slideOutRight 0.3s ease';
                        setTimeout(() => item.remove(), 300);
                    }

                    // Update cart page if user is on it
                    if (window.location.pathname.includes('/cart')) {
                        location.reload();
                    }
                }
            })
            .catch(error => console.error('Error removing from cart:', error));
        }

        // Add animation CSS
        const style = document.createElement('style');
        style.textContent = `
            @keyframes slideOutRight {
                from {
                    opacity: 1;
                    transform: translateX(0);
                }
                to {
                    opacity: 0;
                    transform: translateX(100%);
                }
            }
        `;
        document.head.appendChild(style);

        // Force sticky header
        window.addEventListener('DOMContentLoaded', function() {
            const header = document.querySelector('.header');
            if (header) {
                header.style.position = 'sticky';
                header.style.top = '0';
                header.style.zIndex = '9999';
                console.log('Sticky header applied!');
            }
            
            // Auto-open auth modal from query parameter or session
            const urlParams = new URLSearchParams(window.location.search);
            const showModal = urlParams.get('show_modal');
            
            @if(session('show_auth_modal'))
                const authModalType = '{{ session("show_auth_modal") }}';
            @else
                const authModalType = showModal;
            @endif
            
            if (authModalType) {
                console.log('Detected auth modal request:', authModalType);
                
                setTimeout(function() {
                    if (typeof showAuthModal === 'function') {
                        console.log('Opening auth modal...');
                        showAuthModal();
                        
                        // If register, switch to register tab
                        if (authModalType === 'register') {
                            setTimeout(function() {
                                const registerTab = document.querySelector('.auth-tab[data-tab="register"]');
                                if (registerTab) {
                                    console.log('Switching to register tab');
                                    registerTab.click();
                                }
                            }, 200);
                        }
                        
                        // Clean URL (remove query parameter)
                        if (showModal) {
                            const newUrl = window.location.pathname;
                            window.history.replaceState({}, '', newUrl);
                        }
                    } else {
                        console.error('showAuthModal function not found');
                    }
                }, 500);
            }
        });
    </script>