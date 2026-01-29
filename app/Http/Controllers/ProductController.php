<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\CloudinaryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    protected $cloudinaryService;

    public function __construct(CloudinaryService $cloudinaryService)
    {
        $this->cloudinaryService = $cloudinaryService;
    }

    /**
     * Display a listing of the resource with advanced filters
     */
    public function index(Request $request)
    {
        // ⚡ TỐI ƯU: Chỉ select columns cần thiết
        $query = Product::select([
            'id', 
            'ten_sanpham', 
            'anh_sanpham', 
            'loai_sanpham', 
            'thuong_hieu', 
            'gia', 
            'so_luong',
            'loai_hien_thi',
            'rating_avg',
            'sold_count',
            'created_at'
        ]);
        
        // 1. TÌM KIẾM theo tên sản phẩm
        if ($request->filled('search')) {
            $query->where('ten_sanpham', 'LIKE', '%' . $request->search . '%');
        }
        
        // 2. LỌC theo DANH MỤC
        if ($request->filled('category')) {
            $query->where('loai_sanpham', $request->category);
        }
        
        // 3. LỌC theo THƯƠNG HIỆU
        if ($request->filled('brand')) {
            $brands = is_array($request->brand) ? $request->brand : [$request->brand];
            $query->whereIn('thuong_hieu', $brands);
        }
        
        // 4. LỌC theo GIÁ
        if ($request->filled('min_price')) {
            $query->where('gia', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('gia', '<=', $request->max_price);
        }
        
        // 5. LỌC theo RATING
        if ($request->filled('rating')) {
            $rating = $request->rating;
            $query->where('rating_avg', '>=', $rating);
        }
        
        // 6. SẮP XẾP
        $sortBy = $request->get('sort', 'latest');
        switch ($sortBy) {
            case 'best_seller':
                $query->orderBy('sold_count', 'desc');
                break;
            case 'highest_rating':
                $query->orderBy('rating_avg', 'desc');
                break;
            case 'price_asc':
                $query->orderBy('gia', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('gia', 'desc');
                break;
            case 'name_asc':
                $query->orderBy('ten_sanpham', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('ten_sanpham', 'desc');
                break;
            case 'oldest':
                $query->oldest();
                break;
            case 'latest':
            default:
                $query->latest();
                break;
        }
        
        // ⚡ Pagination: 12 sản phẩm/trang (tối ưu loading)
        $products = $query->paginate(12)->appends($request->except('page'));
        
        // ⚡ TỐI ƯU: Lấy categories và brands từ cache (nếu có)
        $categories = \Cache::remember('product_categories', 3600, function () {
            return Product::select('loai_sanpham')->distinct()->pluck('loai_sanpham');
        });
        
        $brands = \Cache::remember('product_brands', 3600, function () {
            return Product::select('thuong_hieu')->distinct()->pluck('thuong_hieu');
        });
        
        // ⚡ TỐI ƯU: Lấy giá min/max từ cache
        $priceRange = \Cache::remember('product_price_range', 3600, function () {
            return [
                'min' => Product::min('gia') ?? 0,
                'max' => Product::max('gia') ?? 10000000
            ];
        });
        
        $minPrice = $priceRange['min'];
        $maxPrice = $priceRange['max'];
        
        return view('products.index', compact('products', 'categories', 'brands', 'minPrice', 'maxPrice', 'sortBy'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * Search autocomplete API endpoint
     */
    public function searchAutocomplete(Request $request)
    {
        $query = $request->get('q', '');
        
        if (strlen($query) < 2) {
            return response()->json([]);
        }
        
        $products = Product::where('ten_sanpham', 'LIKE', '%' . $query . '%')
            ->orWhere('loai_sanpham', 'LIKE', '%' . $query . '%')
            ->orWhere('thuong_hieu', 'LIKE', '%' . $query . '%')
            ->select('id', 'ten_sanpham', 'anh_sanpham', 'gia', 'loai_sanpham', 'thuong_hieu')
            ->limit(8)
            ->get();
        
        return response()->json($products);
    }

    /**
     * Quick View API endpoint
     */
    public function quickView($id)
    {
        $product = Product::find($id);
        
        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Sản phẩm không tồn tại'
            ], 404);
        }
        
        return response()->json([
            'success' => true,
            'product' => $product
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'anh_sanpham' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'loai_sanpham' => 'required|string|max:255',
            'thuong_hieu' => 'required|string|max:255',
            'ten_sanpham' => 'required|string|max:255',
            'kich_thuoc' => 'required|string|max:255',
            'chat_lieu' => 'required|string|max:255',
            'gia' => 'required|numeric|min:0',
            'mo_ta' => 'nullable|string',
            'so_luong' => 'required|integer|min:0',
            'loai_hien_thi' => 'required|in:ban_chay,goi_y,ca_hai,san_pham_thuong'
        ]);

        // Upload image to Cloudinary
        if ($request->hasFile('anh_sanpham')) {
            try {
                $uploadResult = $this->cloudinaryService->uploadImage($request->file('anh_sanpham'), 'products');
                $validated['anh_sanpham'] = $uploadResult['url'];
                $validated['cloudinary_public_id'] = $uploadResult['public_id'];
            } catch (\Exception $e) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Không thể tải hình ảnh lên Cloudinary: ' . $e->getMessage());
            }
        }

        $product = Product::create($validated);
        
        // ⚡ XÓA CACHE khi tạo sản phẩm mới
        \Cache::forget('homepage_bestsellers');
        \Cache::forget('homepage_suggestions');
        \Cache::forget('search_bestsellers');
        \Cache::forget('search_suggestions');
        \Cache::forget('product_categories');
        \Cache::forget('product_brands');
        \Cache::forget('product_price_range');

        return redirect()->route('products.edit', $product->id)
            ->with('success', 'Sản phẩm đã được thêm thành công!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        // Update rating stats from approved reviews
        $approvedReviews = $product->reviews()->where('status', 'approved');
        $product->rating_avg = $approvedReviews->avg('rating') ?? 0;
        $product->rating_count = $approvedReviews->count();
        
        // Lấy sort option từ request (default: latest)
        $sortBy = request('sort', 'latest');
        
        // Load approved reviews với user info
        $reviewsQuery = $product->reviews()
            ->where('status', 'approved')
            ->with('user');
            
        // Apply sorting
        switch ($sortBy) {
            case 'oldest':
                $reviewsQuery->oldest();
                break;
            case 'highest_rating':
                $reviewsQuery->orderBy('rating', 'desc');
                break;
            case 'lowest_rating':
                $reviewsQuery->orderBy('rating', 'asc');
                break;
            case 'most_helpful':
                $reviewsQuery->orderBy('likes_count', 'desc');
                break;
            case 'latest':
            default:
                $reviewsQuery->latest();
                break;
        }
        
        $reviews = $reviewsQuery->paginate(10)->appends(['sort' => $sortBy]);
            
        // Check user đã like/dislike/report chưa (nếu đã đăng nhập)
        $userInteractions = [];
        if (auth()->check()) {
            $userInteractions = \DB::table('review_interactions')
                ->where('user_id', auth()->id())
                ->whereIn('review_id', $reviews->pluck('id'))
                ->get()
                ->groupBy('review_id')
                ->map(function ($interactions) {
                    return $interactions->pluck('type')->toArray();
                })
                ->toArray();
        }
        
        return view('products.detail', compact('product', 'reviews', 'userInteractions', 'sortBy'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'anh_sanpham' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'loai_sanpham' => 'required|string|max:255',
            'thuong_hieu' => 'required|string|max:255',
            'ten_sanpham' => 'required|string|max:255',
            'kich_thuoc' => 'required|string|max:255',
            'chat_lieu' => 'required|string|max:255',
            'gia' => 'required|numeric|min:0',
            'mo_ta' => 'nullable|string',
            'so_luong' => 'required|integer|min:0',
            'loai_hien_thi' => 'required|in:ban_chay,goi_y,ca_hai,san_pham_thuong'
        ]);

        // Upload new image to Cloudinary if provided
        if ($request->hasFile('anh_sanpham')) {
            try {
                // Delete old image from Cloudinary if exists
                if ($product->cloudinary_public_id) {
                    $this->cloudinaryService->deleteImage($product->cloudinary_public_id);
                }
                
                // Upload new image
                $uploadResult = $this->cloudinaryService->uploadImage($request->file('anh_sanpham'), 'products');
                $validated['anh_sanpham'] = $uploadResult['url'];
                $validated['cloudinary_public_id'] = $uploadResult['public_id'];
            } catch (\Exception $e) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Không thể tải hình ảnh lên Cloudinary: ' . $e->getMessage());
            }
        } else {
            // QUAN TRỌNG: Nếu không upload ảnh mới, XÓA key 'anh_sanpham' khỏi $validated
            // để không ghi đè ảnh cũ
            unset($validated['anh_sanpham']);
        }

        $product->update($validated);
        
        // ⚡ XÓA CACHE khi cập nhật sản phẩm
        \Cache::forget('homepage_bestsellers');
        \Cache::forget('homepage_suggestions');
        \Cache::forget('search_bestsellers');
        \Cache::forget('search_suggestions');
        \Cache::forget('product_categories');
        \Cache::forget('product_brands');
        \Cache::forget('product_price_range');

        return redirect()->back()
            ->with('success', 'Sản phẩm đã được cập nhật thành công!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        // Delete image from Cloudinary
        if ($product->cloudinary_public_id) {
            $this->cloudinaryService->deleteImage($product->cloudinary_public_id);
        }

        $product->delete();
        
        // ⚡ XÓA CACHE khi xóa sản phẩm
        \Cache::forget('homepage_bestsellers');
        \Cache::forget('homepage_suggestions');
        \Cache::forget('search_bestsellers');
        \Cache::forget('search_suggestions');
        \Cache::forget('product_categories');
        \Cache::forget('product_brands');
        \Cache::forget('product_price_range');

        return redirect()->back()
            ->with('success', 'Sản phẩm đã được xóa thành công!');
    }
}
