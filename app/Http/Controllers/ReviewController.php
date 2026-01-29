<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\ReviewImage;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\CloudinaryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ReviewController extends Controller
{
    protected $cloudinaryService;

    public function __construct(CloudinaryService $cloudinaryService)
    {
        $this->cloudinaryService = $cloudinaryService;
    }

    // Hiển thị form review cho 1 sản phẩm trong đơn hàng
    public function create($orderId, $productId)
    {
        $order = Order::where('user_id', auth()->id())
            ->where('id', $orderId)
            ->with('items')
            ->firstOrFail();
            
        // Kiểm tra đơn hàng đã hoàn thành chưa
        if (!in_array($order->status, ['delivered', 'completed'])) {
            return back()->with('error', 'Bạn chỉ có thể đánh giá sau khi đơn hàng được giao');
        }
        
        // Kiểm tra sản phẩm có trong đơn hàng không
        $orderItem = $order->items()->where('product_id', $productId)->first();
        if (!$orderItem) {
            return back()->with('error', 'Sản phẩm không có trong đơn hàng này');
        }
        
        // Kiểm tra đã review chưa
        $existingReview = Review::where([
            'user_id' => auth()->id(),
            'product_id' => $productId,
            'order_id' => $orderId,
        ])->first();
        
        if ($existingReview) {
            return back()->with('error', 'Bạn đã đánh giá sản phẩm này rồi');
        }
        
        return view('reviews.create', compact('order', 'orderItem'));
    }
    
    // Lưu review
    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'product_id' => 'required|exists:products,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
            'images' => 'nullable|array|max:5', // Tối đa 5 ảnh
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048', // Mỗi ảnh max 2MB
        ]);
        
        // Kiểm tra quyền
        $order = Order::where('user_id', auth()->id())
            ->where('id', $validated['order_id'])
            ->firstOrFail();
            
        if (!in_array($order->status, ['delivered', 'completed'])) {
            return back()->with('error', 'Bạn chỉ có thể đánh giá sau khi đơn hàng được giao');
        }
        
        // Kiểm tra đã review chưa
        $existingReview = Review::where([
            'user_id' => auth()->id(),
            'product_id' => $validated['product_id'],
            'order_id' => $validated['order_id'],
        ])->first();
        
        if ($existingReview) {
            return back()->with('error', 'Bạn đã đánh giá sản phẩm này rồi');
        }
        
        // Tạo review
        $review = Review::create([
            'user_id' => auth()->id(),
            'product_id' => $validated['product_id'],
            'order_id' => $validated['order_id'],
            'rating' => $validated['rating'],
            'comment' => $validated['comment'],
            'status' => 'pending', // Chờ admin duyệt
        ]);
        
        // Upload và lưu ảnh lên Cloudinary
        if ($request->hasFile('images')) {
            $displayOrder = 0;
            foreach ($request->file('images') as $image) {
                try {
                    // Save to local storage
                    $imageName = time() . '_' . uniqid() . '_' . $image->getClientOriginalName();
                    
                    // Ensure directory exists
                    if (!is_dir(public_path('img/reviews'))) {
                        mkdir(public_path('img/reviews'), 0755, true);
                    }
                    
                    $image->move(public_path('img/reviews'), $imageName);
                    
                    // Tạo record trong review_images
                    ReviewImage::create([
                        'review_id' => $review->id,
                        'image_path' => $imageName,
                        'cloudinary_public_id' => null,
                        'display_order' => $displayOrder++,
                    ]);
                } catch (\Exception $e) {
                    // Log error nhưng tiếp tục với ảnh khác
                    \Log::error('Error uploading review image: ' . $e->getMessage());
                }
            }
        }
        
        return redirect()->route('orders.show', $validated['order_id'])
            ->with('success', 'Cảm ơn bạn đã đánh giá!');
    }
    
    // Danh sách reviews của user
    public function index()
    {
        $reviews = Review::where('user_id', auth()->id())
            ->with(['product', 'order'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
            
        return view('reviews.index', compact('reviews'));
    }
    
    // Like review
    public function like($id)
    {
        $review = Review::findOrFail($id);
        $userId = auth()->id();
        $ipAddress = request()->ip();
        
        // Check if already liked
        $existing = \DB::table('review_interactions')
            ->where('review_id', $id)
            ->where(function($query) use ($userId, $ipAddress) {
                $query->where('user_id', $userId)
                      ->orWhere('ip_address', $ipAddress);
            })
            ->where('type', 'like')
            ->first();
            
        if ($existing) {
            // Unlike
            \DB::table('review_interactions')->where('id', $existing->id)->delete();
            $review->decrement('likes_count');
            return response()->json(['status' => 'unliked', 'likes_count' => $review->likes_count]);
        }
        
        // Remove dislike if exists
        \DB::table('review_interactions')
            ->where('review_id', $id)
            ->where(function($query) use ($userId, $ipAddress) {
                $query->where('user_id', $userId)
                      ->orWhere('ip_address', $ipAddress);
            })
            ->where('type', 'dislike')
            ->delete();
        $review->decrement('dislikes_count');
        
        // Add like
        \DB::table('review_interactions')->insert([
            'user_id' => $userId,
            'review_id' => $id,
            'ip_address' => $ipAddress,
            'type' => 'like',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $review->increment('likes_count');
        
        return response()->json(['status' => 'liked', 'likes_count' => $review->likes_count, 'dislikes_count' => $review->dislikes_count]);
    }
    
    // Dislike review
    public function dislike($id)
    {
        $review = Review::findOrFail($id);
        $userId = auth()->id();
        $ipAddress = request()->ip();
        
        // Check if already disliked
        $existing = \DB::table('review_interactions')
            ->where('review_id', $id)
            ->where(function($query) use ($userId, $ipAddress) {
                $query->where('user_id', $userId)
                      ->orWhere('ip_address', $ipAddress);
            })
            ->where('type', 'dislike')
            ->first();
            
        if ($existing) {
            // Un-dislike
            \DB::table('review_interactions')->where('id', $existing->id)->delete();
            $review->decrement('dislikes_count');
            return response()->json(['status' => 'undisliked', 'dislikes_count' => $review->dislikes_count]);
        }
        
        // Remove like if exists
        \DB::table('review_interactions')
            ->where('review_id', $id)
            ->where(function($query) use ($userId, $ipAddress) {
                $query->where('user_id', $userId)
                      ->orWhere('ip_address', $ipAddress);
            })
            ->where('type', 'like')
            ->delete();
        $review->decrement('likes_count');
        
        // Add dislike
        \DB::table('review_interactions')->insert([
            'user_id' => $userId,
            'review_id' => $id,
            'ip_address' => $ipAddress,
            'type' => 'dislike',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $review->increment('dislikes_count');
        
        return response()->json(['status' => 'disliked', 'likes_count' => $review->likes_count, 'dislikes_count' => $review->dislikes_count]);
    }
    
    // Report review
    public function report(Request $request, $id)
    {
        $review = Review::findOrFail($id);
        $userId = auth()->id();
        $ipAddress = request()->ip();
        
        $validated = $request->validate([
            'reason' => 'required|string|max:500',
        ]);
        
        // Check if already reported
        $existing = \DB::table('review_interactions')
            ->where('review_id', $id)
            ->where(function($query) use ($userId, $ipAddress) {
                $query->where('user_id', $userId)
                      ->orWhere('ip_address', $ipAddress);
            })
            ->where('type', 'report')
            ->first();
            
        if ($existing) {
            return response()->json(['status' => 'already_reported', 'message' => 'Bạn đã báo cáo đánh giá này rồi']);
        }
        
        // Add report
        \DB::table('review_interactions')->insert([
            'user_id' => $userId,
            'review_id' => $id,
            'ip_address' => $ipAddress,
            'type' => 'report',
            'report_reason' => $validated['reason'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        $review->increment('reports_count');
        
        // Update report reasons
        $reasons = json_decode($review->report_reasons, true) ?? [];
        $reasons[] = [
            'user' => auth()->user()->full_name,
            'reason' => $validated['reason'],
            'date' => now()->format('d/m/Y H:i'),
        ];
        $review->update(['report_reasons' => json_encode($reasons)]);
        
        return response()->json(['status' => 'reported', 'message' => 'Đã gửi báo cáo. Admin sẽ xem xét!']);
    }
}

