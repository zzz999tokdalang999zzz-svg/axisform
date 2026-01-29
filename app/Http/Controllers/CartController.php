<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CartController extends Controller
{
    // Hiển thị trang giỏ hàng
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        
        foreach ($cart as $item) {
            $total += $item['gia'] * $item['quantity'];
        }
        
        return view('cart.cart', compact('cart', 'total'));
    }
    
    // Hiển thị trang checkout (thanh toán)
    public function checkout()
    {
        // Chỉ cho phép user đã đăng nhập vào trang checkout
        if (!auth()->check()) {
            return redirect('/login');
        }

        $cart = session()->get('cart', []);
        $total = 0;
        
        foreach ($cart as $item) {
            $total += $item['gia'] * $item['quantity'];
        }
        
        // Nếu giỏ hàng trống, redirect về trang chủ
        if (empty($cart)) {
            return redirect('/')->with('error', 'Giỏ hàng của bạn đang trống');
        }
        
        return view('checkout.index', compact('cart', 'total'));
    }
    
    // Thêm sản phẩm vào giỏ hàng
    public function add(Request $request)
    {
        // Nếu chưa đăng nhập, trả về JSON báo cần login (AJAX clients sẽ xử lý)
        if (!auth()->check()) {
            return response()->json([
                'success' => false,
                'need_login' => true,
                'message' => 'Vui lòng đăng nhập để thêm sản phẩm vào giỏ hàng.'
            ]);
        }

        $productId = $request->input('product_id');
        $quantity = $request->input('quantity', 1);
        
        $product = Product::findOrFail($productId);
        
        $cart = session()->get('cart', []);
        
        // Nếu sản phẩm đã có trong giỏ hàng, tăng số lượng
        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] += $quantity;
        } else {
            // Thêm sản phẩm mới vào giỏ hàng
            $cart[$productId] = [
                'id' => $product->id,
                'ten_sanpham' => $product->ten_sanpham,
                'gia' => $product->gia,
                'anh_sanpham' => $product->anh_sanpham,
                'quantity' => $quantity,
            ];
        }
        
        session()->put('cart', $cart);
        
        // Tính tổng số lượng và tổng tiền
        $cartCount = array_sum(array_column($cart, 'quantity'));
        $cartTotal = 0;
        foreach ($cart as $item) {
            $cartTotal += $item['gia'] * $item['quantity'];
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Đã thêm sản phẩm vào giỏ hàng',
            'cart' => $cart,
            'cartCount' => $cartCount,
            'cartTotal' => $cartTotal
        ]);
    }
    
    // Cập nhật số lượng sản phẩm trong giỏ hàng
    public function update(Request $request)
    {
        $productId = $request->input('product_id');
        $quantity = $request->input('quantity');
        
        $cart = session()->get('cart', []);
        
        if (isset($cart[$productId])) {
            if ($quantity <= 0) {
                unset($cart[$productId]);
            } else {
                $cart[$productId]['quantity'] = $quantity;
            }
            session()->put('cart', $cart);
        }
        
        // Tính tổng số lượng và tổng tiền
        $cartCount = array_sum(array_column($cart, 'quantity'));
        $cartTotal = 0;
        foreach ($cart as $item) {
            $cartTotal += $item['gia'] * $item['quantity'];
        }
        
        return response()->json([
            'success' => true,
            'cart' => $cart,
            'cartCount' => $cartCount,
            'cartTotal' => $cartTotal
        ]);
    }
    
    // Xóa sản phẩm khỏi giỏ hàng
    public function remove(Request $request)
    {
        $productId = $request->input('product_id');
        
        $cart = session()->get('cart', []);
        
        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            session()->put('cart', $cart);
        }
        
        // Tính tổng số lượng và tổng tiền
        $cartCount = array_sum(array_column($cart, 'quantity'));
        $cartTotal = 0;
        foreach ($cart as $item) {
            $cartTotal += $item['gia'] * $item['quantity'];
        }
        
        return response()->json([
            'success' => true,
            'cart' => $cart,
            'cartCount' => $cartCount,
            'cartTotal' => $cartTotal
        ]);
    }
    
    // Lấy thông tin giỏ hàng (cho mini cart popup)
    public function getCart()
    {
        $cart = session()->get('cart', []);
        $cartCount = array_sum(array_column($cart, 'quantity'));
        $cartTotal = 0;
        
        foreach ($cart as $item) {
            $cartTotal += $item['gia'] * $item['quantity'];
        }
        
        // Render mini cart HTML partial so frontend can inject it into the panel
        $html = view('cart._mini', compact('cart', 'cartTotal', 'cartCount'))->render();

        return response()->json([
            'success' => true,
            'cart' => $cart,
            'cartCount' => $cartCount,
            'cartTotal' => $cartTotal,
            'html' => $html
        ]);
    }
    
    // Xóa toàn bộ giỏ hàng
    public function clear()
    {
        session()->forget('cart');
        
        return response()->json([
            'success' => true,
            'message' => 'Đã xóa toàn bộ giỏ hàng'
        ]);
    }
    
    // Xử lý đơn hàng
    public function processCheckout(Request $request)
    {
        // Bảo vệ: chỉ cho phép user đã đăng nhập thực hiện thanh toán
        if (!auth()->check()) {
            return redirect('/login');
        }

        $validated = $request->validate([
            'fullname' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string',
            'address' => 'required|string',
            'province' => 'required|string',
            'district' => 'required|string',
            'ward' => 'nullable|string',
            'shipping_method' => 'required|string|in:free,contact,pickup,standard',
            'shipping_fee' => 'required|numeric|min:0',
            'payment_method' => 'required|string|in:cod,bank_transfer,pos,vnpay,momo,zalopay',
            'notes' => 'nullable|string|max:500'
        ]);
        
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect('/cart')->with('error', 'Giỏ hàng trống');
        }
        
        // Tính tổng tiền
        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['gia'] * $item['quantity'];
        }
        
        // Lấy phí vận chuyển từ form
        $shippingFee = $validated['shipping_fee'];
        $total = $subtotal + $shippingFee;
        
        // Tạo địa chỉ đầy đủ
        $fullAddress = $validated['address'];
        if (!empty($validated['ward'])) {
            $fullAddress .= ', ' . $validated['ward'];
        }
        $fullAddress .= ', ' . $validated['district'] . ', ' . $validated['province'];
        
        // Tạo đơn hàng
        $order = Order::create([
            'user_id' => auth()->id(),
            'order_number' => 'ORD-' . strtoupper(Str::random(10)),
            'customer_name' => $validated['fullname'],
            'customer_email' => $validated['email'],
            'customer_phone' => $validated['phone'],
            'shipping_address' => $fullAddress,
            'province' => $validated['province'],
            'district' => $validated['district'],
            'shipping_method' => $validated['shipping_method'],
            'shipping_fee' => $shippingFee,
            'subtotal' => $subtotal,
            'discount' => 0,
            'total' => $total,
            'payment_method' => $validated['payment_method'],
            'payment_status' => 'pending',
            'status' => 'pending',
            'customer_note' => $request->input('notes', ''),
        ]);
        
        // Tạo order items
        foreach ($cart as $productId => $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $productId,
                'product_name' => $item['ten_sanpham'],
                'product_image' => $item['anh_sanpham'] ?? null,
                'quantity' => $item['quantity'],
                'unit_price' => $item['gia'],
                'subtotal' => $item['gia'] * $item['quantity'],
                'discount_amount' => 0,
            ]);
        }
        
        // Xóa giỏ hàng
        session()->forget('cart');
        
        // Redirect to order confirmation page
        return redirect()->route('orders.confirmation', $order->id);
    }
}
