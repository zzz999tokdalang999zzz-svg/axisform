<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    // Hiển thị trang danh sách yêu thích
    public function index()
    {
        $wishlists = Wishlist::where('user_id', Auth::id())
            ->with('product')
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('wishlist.index', compact('wishlists'));
    }

    // API: Thêm/xóa sản phẩm khỏi wishlist (toggle)
    public function toggle(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id'
        ]);

        $userId = Auth::id();
        $productId = $request->product_id;

        // Kiểm tra xem sản phẩm đã có trong wishlist chưa
        $wishlist = Wishlist::where('user_id', $userId)
            ->where('product_id', $productId)
            ->first();

        if ($wishlist) {
            // Nếu đã có thì xóa
            $wishlist->delete();
            $count = Wishlist::where('user_id', $userId)->count();
            return response()->json([
                'success' => true,
                'action' => 'removed',
                'message' => 'Đã xóa khỏi danh sách yêu thích',
                'count' => $count
            ]);
        } else {
            // Nếu chưa có thì thêm
            Wishlist::create([
                'user_id' => $userId,
                'product_id' => $productId
            ]);
            $count = Wishlist::where('user_id', $userId)->count();
            return response()->json([
                'success' => true,
                'action' => 'added',
                'message' => 'Đã thêm vào danh sách yêu thích',
                'count' => $count
            ]);
        }
    }

    // API: Lấy danh sách product_id trong wishlist của user
    public function getWishlistIds()
    {
        $userId = Auth::id();
        $productIds = Wishlist::where('user_id', $userId)
            ->pluck('product_id')
            ->toArray();
        
        $count = count($productIds);
        
        return response()->json([
            'success' => true,
            'product_ids' => $productIds,
            'count' => $count
        ]);
    }

    // API: Xóa sản phẩm khỏi wishlist
    public function remove($id)
    {
        $wishlist = Wishlist::where('user_id', Auth::id())
            ->where('id', $id)
            ->first();

        if ($wishlist) {
            $wishlist->delete();
            return response()->json([
                'success' => true,
                'message' => 'Đã xóa khỏi danh sách yêu thích'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Không tìm thấy sản phẩm trong danh sách yêu thích'
        ], 404);
    }
}
