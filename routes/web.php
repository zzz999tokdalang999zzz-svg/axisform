<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\RoleRequestController;
use App\Http\Controllers\Admin\RoleRequestController as AdminRoleRequestController;
use App\Services\ShippingService;
use App\Models\Product;
use App\Models\Review;
use App\Models\Order;
use Illuminate\Support\Facades\Route;

// ==================== ADMIN ROUTES ====================

Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    // 📊 Admin Dashboard
    Route::get('/', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
    
    // Admin: Quản lý sản phẩm (ADMIN LIST VIEW) - Optimized
    Route::get('/products', function () {
        $filter = request('stock_filter');
        $query = Product::select(['id', 'ten_sanpham', 'anh_sanpham', 'loai_sanpham', 'thuong_hieu', 'gia', 'so_luong', 'loai_hien_thi']);
        
        // Apply stock filters
        if ($filter === 'out_of_stock') {
            $query->where('so_luong', 0);
        } elseif ($filter === 'low_stock') {
            $query->whereBetween('so_luong', [1, 5]);
        } elseif ($filter === 'in_stock') {
            $query->where('so_luong', '>', 5);
        }
        
        // Sort: Out of stock first, then by latest
        $products = $query->orderByRaw('CASE WHEN so_luong = 0 THEN 0 ELSE 1 END')
            ->latest()
            ->paginate(20);
            
        return view('admin.products', compact('products'));
    })->name('admin.products');
    
    // Admin: Sản phẩm đã xóa / Ngừng kinh doanh (ARCHIVED PRODUCTS)
    Route::get('/products/archived', function () {
        $products = Product::onlyTrashed() // Chỉ lấy sản phẩm đã xóa
            ->withCount('orderItems') // Đếm số đơn hàng
            ->withSum('orderItems', 'quantity') // Tổng số lượng đã bán
            ->latest('deleted_at')
            ->paginate(20);
        
        // Thống kê
        $stats = [
            'total' => Product::onlyTrashed()->count(),
            'this_month' => Product::onlyTrashed()
                ->whereYear('deleted_at', date('Y'))
                ->whereMonth('deleted_at', date('m'))
                ->count(),
            'total_revenue' => \DB::table('order_items')
                ->join('products', 'order_items.product_id', '=', 'products.id')
                ->whereNotNull('products.deleted_at')
                ->sum('order_items.subtotal') ?: 0,
        ];
        
        return view('admin.products-archived', compact('products', 'stats'));
    })->name('admin.products.archived');
    
    // Admin: Khôi phục sản phẩm đã xóa → Chuyển đến trang edit
    Route::post('/products/{id}/restore', function ($id) {
        $product = Product::onlyTrashed()->findOrFail($id);
        $product->restore(); // Khôi phục trước
        return redirect()->route('products.edit', $product->id)
            ->with('success', "Đã khôi phục sản phẩm: {$product->ten_sanpham}. Vui lòng kiểm tra và cập nhật thông tin.");
    })->name('admin.products.restore');
    
    // Admin: Xóa vĩnh viễn sản phẩm
    Route::delete('/products/{id}/force-delete', function ($id) {
        $product = Product::onlyTrashed()->findOrFail($id);
        $productName = $product->ten_sanpham;
        $product->forceDelete(); // Xóa vĩnh viễn khỏi database
        return redirect()->back()->with('success', "Đã xóa vĩnh viễn sản phẩm: {$productName}");
    })->name('admin.products.forceDelete');
    
    // Admin: Quản lý tồn kho (QUICK UPDATE)
    Route::get('/inventory', function () {
        $filter = request('filter');
        $query = Product::select('id', 'ten_sanpham', 'anh_sanpham', 'loai_sanpham', 'thuong_hieu', 'gia', 'so_luong');
        
        // Apply filters
        if ($filter === 'out_of_stock') {
            $query->where('so_luong', 0);
        } elseif ($filter === 'low_stock') {
            $query->whereBetween('so_luong', [1, 5]);
        } elseif ($filter === 'in_stock') {
            $query->where('so_luong', '>', 5);
        }
        
        // Sắp xếp: hết hàng lên đầu, sau đó sắp xếp theo tồn kho thấp nhất
        $products = $query->orderByRaw('CASE WHEN so_luong = 0 THEN 0 ELSE 1 END')
            ->orderBy('so_luong', 'asc')
            ->paginate(20);
        
        return view('admin.inventory', compact('products'));
    })->name('admin.inventory');
    
    // Admin: Cập nhật nhanh số lượng tồn kho
    Route::post('/inventory/update/{id}', function ($id) {
        $product = Product::findOrFail($id);
        $quantity = max(0, (int) request('quantity', 0)); // Đảm bảo >= 0
        
        $oldQuantity = $product->so_luong;
        $product->so_luong = $quantity;
        $product->save();
        
        $change = $quantity - $oldQuantity;
        $changeText = $change > 0 ? "+$change" : "$change";
        
        return redirect()->back()->with('success', "Cập nhật tồn kho: {$product->ten_sanpham} → {$quantity} sản phẩm ($changeText)");
    })->name('admin.inventory.update');
    
    // Admin: Quản lý hình ảnh (Banner, Popup, Flash Sale)
    Route::resource('images', \App\Http\Controllers\Admin\ImageManagementController::class)->parameters([
        'images' => 'id'
    ])->names([
        'index' => 'admin.images.index',
        'create' => 'admin.images.create',
        'store' => 'admin.images.store',
        'edit' => 'admin.images.edit',
        'update' => 'admin.images.update',
        'destroy' => 'admin.images.destroy',
    ]);
    Route::patch('/images/{id}/toggle', [\App\Http\Controllers\Admin\ImageManagementController::class, 'toggleActive'])
        ->name('admin.images.toggle');
    
    // Admin: Quản lý Flash Sale
    Route::resource('flash-sales', \App\Http\Controllers\Admin\FlashSaleController::class)->names([
        'index' => 'admin.flash-sales.index',
        'create' => 'admin.flash-sales.create',
        'store' => 'admin.flash-sales.store',
        'edit' => 'admin.flash-sales.edit',
        'update' => 'admin.flash-sales.update',
        'destroy' => 'admin.flash-sales.destroy',
    ]);
    Route::patch('/flash-sales/{id}/toggle', [\App\Http\Controllers\Admin\FlashSaleController::class, 'toggle'])
        ->name('admin.flash-sales.toggle');
    
    // Admin: Quản lý đơn hàng - Optimized
    Route::get('/orders', function () {
        $statusFilter = request('status');
        
        $query = Order::with(['user:id,full_name,email'])
            ->select(['id', 'user_id', 'order_number', 'customer_name', 'customer_email', 'customer_phone', 
                      'shipping_method', 'shipping_fee', 'province', 'district', 'total', 'status', 
                      'payment_method', 'payment_status', 'customer_note', 'created_at'])
            ->latest();
        
        // Filter by status if provided
        if ($statusFilter) {
            $query->where('status', $statusFilter);
        }
        
        $orders = $query->paginate(20);
        
        // Get counts for each status
        $statusCounts = [
            'all' => Order::count(),
            'pending' => Order::where('status', 'pending')->count(),
            'confirmed' => Order::where('status', 'confirmed')->count(),
            'shipping' => Order::where('status', 'shipping')->count(),
            'delivered' => Order::where('status', 'delivered')->count(),
            'cancelled' => Order::where('status', 'cancelled')->count(),
        ];
        
        return view('admin.orders', compact('orders', 'statusCounts'));
    })->name('admin.orders');

    // Admin: Cập nhật trạng thái đơn hàng
    Route::post('/orders/{id}/update-status', function ($id) {
        $order = Order::findOrFail($id);
        $newStatus = request('status');
        
        // Validate status
        $allowedStatuses = ['pending', 'confirmed', 'processing', 'shipping', 'delivered', 'completed', 'cancelled', 'refunded'];
        if (!in_array($newStatus, $allowedStatuses)) {
            return redirect()->back()->with('error', 'Trạng thái không hợp lệ');
        }
        
        // Update order status
        $order->status = $newStatus;
        
        // Update timestamps
        if ($newStatus == 'confirmed' && !$order->confirmed_at) {
            $order->confirmed_at = now();
        } elseif ($newStatus == 'shipping' && !$order->shipped_at) {
            $order->shipped_at = now();
        } elseif ($newStatus == 'delivered' && !$order->delivered_at) {
            $order->delivered_at = now();
        } elseif ($newStatus == 'cancelled' && !$order->cancelled_at) {
            $order->cancelled_at = now();
        }
        
        $order->save();
        
        $statusLabels = [
            'pending' => 'Chờ xác nhận',
            'confirmed' => 'Đã xác nhận',
            'processing' => 'Đang xử lý',
            'shipping' => 'Đang giao hàng',
            'delivered' => 'Đã giao hàng',
            'completed' => 'Hoàn thành',
            'cancelled' => 'Đã hủy',
            'refunded' => 'Hoàn tiền'
        ];
        
        return redirect()->back()->with('success', 'Đã cập nhật trạng thái đơn hàng sang: ' . $statusLabels[$newStatus]);
    })->name('admin.orders.updateStatus');

    // Admin: Xem reviews - Optimized
    Route::get('/reviews', function () {
        $reviews = Review::with(['user:id,full_name,email', 'product:id,ten_sanpham,anh_sanpham'])
            ->select(['id', 'user_id', 'product_id', 'so_sao', 'noi_dung', 'created_at'])
            ->latest()
            ->paginate(20);
        return view('admin.reviews', compact('reviews'));
    })->name('admin.reviews');

    // Admin: Duyệt review
    Route::post('/reviews/{id}/approve', function ($id) {
        $review = Review::findOrFail($id);
        $review->update(['status' => 'approved']);
        return redirect()->back()->with('success', 'Đã duyệt review');
    })->name('admin.reviews.approve');

    // Admin: Từ chối review
    Route::post('/reviews/{id}/reject', function ($id) {
        $review = Review::findOrFail($id);
        $review->update(['status' => 'rejected']);
        return redirect()->back()->with('success', 'Đã từ chối review');
    })->name('admin.reviews.reject');

    // Admin: Đổi trạng thái đơn hàng để test (deprecated - dùng admin.orders.updateStatus thay thế)
    Route::get('/orders/{id}/deliver', function ($id) {
        $order = Order::findOrFail($id);
        $order->update(['status' => 'delivered', 'delivered_at' => now()]);
        return redirect()->back()->with('success', 'Đã đổi trạng thái sang Delivered');
    });

    // Admin: Quản lý mã giảm giá
    Route::get('/coupons', [CouponController::class, 'index'])->name('admin.coupons.index');
    Route::get('/coupons/create', [CouponController::class, 'create'])->name('admin.coupons.create');
    Route::post('/coupons', [CouponController::class, 'store'])->name('admin.coupons.store');
    Route::get('/coupons/{id}/edit', [CouponController::class, 'edit'])->name('admin.coupons.edit');
    Route::put('/coupons/{id}', [CouponController::class, 'update'])->name('admin.coupons.update');
    Route::delete('/coupons/{id}', [CouponController::class, 'destroy'])->name('admin.coupons.destroy');
});

Route::get('/', function () {
    // Lấy hình ảnh từ database
    $heroBanners = \App\Models\SiteImage::getBanners();
    $promoPopup = \App\Models\SiteImage::getPopup();
    
    // Lấy sản phẩm bán chạy
    $sanphamBanChay = \App\Models\Product::select(['id', 'ten_sanpham', 'anh_sanpham', 'loai_sanpham', 'thuong_hieu', 'gia', 'so_luong', 'kich_thuoc', 'chat_lieu'])
        ->whereIn('loai_hien_thi', ['ban_chay', 'ca_hai'])
        ->where('so_luong', '>', 0)
        ->latest()
        ->limit(12)
        ->get();
    
    // Lấy sản phẩm gợi ý
    $sanphamGoiY = \App\Models\Product::select(['id', 'ten_sanpham', 'anh_sanpham', 'loai_sanpham', 'thuong_hieu', 'gia', 'so_luong', 'kich_thuoc', 'chat_lieu'])
        ->whereIn('loai_hien_thi', ['goi_y', 'ca_hai'])
        ->where('so_luong', '>', 0)
        ->latest()
        ->limit(16)
        ->get();
    
    // Lấy sản phẩm Flash Sale (có giảm giá >= 20%)
    $flashSaleProducts = \App\Models\Product::select(['id', 'ten_sanpham', 'anh_sanpham', 'loai_sanpham', 'thuong_hieu', 'gia', 'gia_goc', 'so_luong', 'kich_thuoc', 'chat_lieu'])
        ->whereNotNull('gia_goc')
        ->whereRaw('((gia_goc - gia) / gia_goc * 100) >= 20')
        ->where('so_luong', '>', 0)
        ->latest()
        ->limit(8)
        ->get();
    
    return view('home', compact('sanphamBanChay', 'sanphamGoiY', 'flashSaleProducts', 'heroBanners', 'promoPopup'));
})->name('home');

Route::get('/search', function () {
    $query = request('q');
    
    // ⚡ TỐI ƯU: Dùng cache cho trang search
    $sanphamBanChay = \Cache::remember('search_bestsellers', 600, function () {
        return Product::select(['id', 'ten_sanpham', 'anh_sanpham', 'loai_sanpham', 'thuong_hieu', 'gia', 'so_luong'])
            ->whereIn('loai_hien_thi', ['ban_chay', 'ca_hai'])
            ->latest()
            ->limit(12)
            ->get();
    });
    
    $sanphamGoiY = \Cache::remember('search_suggestions', 600, function () {
        return Product::select(['id', 'ten_sanpham', 'anh_sanpham', 'loai_sanpham', 'thuong_hieu', 'gia', 'so_luong'])
            ->whereIn('loai_hien_thi', ['goi_y', 'ca_hai'])
            ->latest()
            ->limit(16)
            ->get();
    });
    // Tạm thời trả về trang body, sau này sẽ tạo trang search riêng
    return view('body', ['searchQuery' => $query, 'sanphamBanChay' => $sanphamBanChay, 'sanphamGoiY' => $sanphamGoiY]);
})->name('search');

Route::get('/ping', function () {
    return 'pong - server OK';
});

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Google OAuth Routes
Route::get('/auth/google', [App\Http\Controllers\GoogleAuthController::class, 'redirectToGoogle'])->name('google.login');
Route::get('/auth/google/callback', [App\Http\Controllers\GoogleAuthController::class, 'handleGoogleCallback'])->name('google.callback');

// Password Reset Routes
Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->name('password.email');
Route::post('/verify-otp', [AuthController::class, 'verifyOTP'])->name('password.verify.otp');
// Redirect to home page with token and email params (modal will handle it)
Route::get('/reset-password', function(Illuminate\Http\Request $request) {
    return redirect('/?token=' . $request->token . '&email=' . $request->email);
})->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

// Profile Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// Product Routes - Quản lý sản phẩm
Route::resource('products', ProductController::class);

// Product Search Autocomplete API
Route::get('/api/products/search', [ProductController::class, 'searchAutocomplete'])->name('products.search.autocomplete');

// Product Quick View API
Route::get('/api/products/{id}/quick-view', [ProductController::class, 'quickView'])->name('products.quick-view');

// 🚚 Shipping Calculator API
Route::post('/api/calculate-shipping', function (Illuminate\Http\Request $request) {
    $shippingService = new ShippingService();
    
    $validated = $request->validate([
        'province' => 'required|string',
        'district' => 'nullable|string',
        'method' => 'required|in:standard,express,economy'
    ]);
    
    $result = $shippingService->calculateShippingFee(
        $validated['province'],
        $validated['district'] ?? null,
        $validated['method']
    );
    
    return response()->json([
        'success' => true,
        'data' => $result
    ]);
})->name('api.calculate-shipping');

// 📍 Get Districts API
Route::get('/api/districts/{province}', function (string $province) {
    $shippingService = new ShippingService();
    $districts = $shippingService->getDistricts(urldecode($province));
    
    return response()->json([
        'success' => true,
        'districts' => $districts
    ]);
})->name('api.get-districts');

// Cart Routes
use App\Http\Controllers\CartController;

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/cart/get', [CartController::class, 'getCart'])->name('cart.get');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

// Checkout Routes - Require authentication
Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CartController::class, 'checkout'])->name('checkout.index');
    Route::post('/checkout/process', [CartController::class, 'processCheckout'])->name('checkout.process');
});

// Order Routes
Route::middleware('auth')->group(function () {
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/{id}/confirmation', [OrderController::class, 'confirmation'])->name('orders.confirmation');
    Route::post('/orders/{id}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
});

// Review Routes
use App\Http\Controllers\ReviewController;

Route::middleware('auth')->group(function () {
    Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');
    Route::get('/orders/{orderId}/products/{productId}/review', [ReviewController::class, 'create'])->name('reviews.create');
    Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    
    // Like/Dislike/Report review
    Route::post('/reviews/{id}/like', [ReviewController::class, 'like'])->name('reviews.like');
    Route::post('/reviews/{id}/dislike', [ReviewController::class, 'dislike'])->name('reviews.dislike');
    Route::post('/reviews/{id}/report', [ReviewController::class, 'report'])->name('reviews.report');
});

// Wishlist Routes - Yêu cầu đăng nhập
use App\Http\Controllers\WishlistController;

Route::middleware('auth')->group(function () {
    // Hiển thị trang wishlist
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    
    // API: Toggle (thêm/xóa) sản phẩm vào wishlist
    Route::post('/wishlist/toggle', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
    
    // API: Lấy danh sách product_id trong wishlist
    Route::get('/wishlist/ids', [WishlistController::class, 'getWishlistIds'])->name('wishlist.ids');
    
    // API: Xóa sản phẩm khỏi wishlist
    Route::delete('/wishlist/{id}', [WishlistController::class, 'remove'])->name('wishlist.remove');
});

// API: Validate coupon (public - không cần login để validate)
Route::post('/api/coupons/validate', [CouponController::class, 'validateCoupon'])->name('coupons.validate');

// ==================== ROLE REQUEST ROUTES ====================

// User role requests (auth middleware)
Route::middleware('auth')->group(function() {
    Route::get('/role-request/create', [RoleRequestController::class, 'create'])->name('role-request.create');
    Route::post('/role-request', [RoleRequestController::class, 'store'])->name('role-request.store');
    Route::get('/my-requests', [RoleRequestController::class, 'myRequests'])->name('role-request.my-requests');
});

// Admin role request management (auth + admin middleware)
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function() {
    Route::get('/role-requests', [AdminRoleRequestController::class, 'index'])->name('admin.role-requests.index');
    Route::get('/role-requests/{id}', [AdminRoleRequestController::class, 'show'])->name('admin.role-requests.show');
    Route::post('/role-requests/{id}/approve', [AdminRoleRequestController::class, 'approve'])->name('admin.role-requests.approve');
    Route::post('/role-requests/{id}/reject', [AdminRoleRequestController::class, 'reject'])->name('admin.role-requests.reject');
});

// ==================== STAFF MANAGEMENT ROUTES (ADMIN ONLY) ====================

use App\Http\Controllers\Admin\StaffManagementController;

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function() {
    Route::get('/staff', [StaffManagementController::class, 'index'])->name('staff.index');
    Route::get('/staff/create', [StaffManagementController::class, 'create'])->name('staff.create');
    Route::post('/staff', [StaffManagementController::class, 'store'])->name('staff.store');
    Route::patch('/staff/{id}/role', [StaffManagementController::class, 'updateRole'])->name('staff.update-role');
    Route::delete('/staff/{id}', [StaffManagementController::class, 'fire'])->name('staff.fire');
    Route::patch('/staff/{id}/password', [StaffManagementController::class, 'resetPassword'])->name('staff.reset-password');
});

