<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // Danh sách đơn hàng của user
    public function index()
    {
        $orders = Order::where('user_id', auth()->id())
            ->with('items')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
            
        return view('orders.index', compact('orders'));
    }
    
    // Chi tiết đơn hàng
    public function show($id)
    {
        $order = Order::where('user_id', auth()->id())
            ->where('id', $id)
            ->with('items.product')
            ->firstOrFail();
            
        return view('orders.show', compact('order'));
    }
    
    // Trang xác nhận đơn hàng (Order Confirmation)
    public function confirmation($id)
    {
        $order = Order::where('user_id', auth()->id())
            ->where('id', $id)
            ->firstOrFail();
            
        return view('orders.confirmation', compact('order'));
    }
    
    // Hủy đơn hàng (chỉ khi đơn hàng chưa xác nhận)
    public function cancel($id)
    {
        $order = Order::where('user_id', auth()->id())
            ->where('id', $id)
            ->firstOrFail();
            
        if ($order->status !== 'pending') {
            if (request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không thể hủy đơn hàng này'
                ]);
            }
            return back()->with('error', 'Không thể hủy đơn hàng này');
        }
        
        $order->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
        ]);
        
        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Đã hủy đơn hàng thành công'
            ]);
        }
        
        return back();
    }
}
