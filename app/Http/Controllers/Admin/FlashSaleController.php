<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FlashSale;
use App\Models\Product;
use Illuminate\Http\Request;
use Carbon\Carbon;

class FlashSaleController extends Controller
{
    public function index()
    {
        $flashSales = FlashSale::with('product')
            ->orderBy('start_time', 'desc')
            ->paginate(20);

        $ongoingCount = FlashSale::ongoing()->count();
        $upcomingCount = FlashSale::active()
            ->where('start_time', '>', Carbon::now())
            ->count();

        return view('admin.flash-sales.index', compact('flashSales', 'ongoingCount', 'upcomingCount'));
    }

    public function create()
    {
        // Lấy products chưa có flash sale hoặc flash sale đã hết hạn
        $products = Product::whereDoesntHave('flashSale', function($query) {
            $query->ongoing();
        })->orderBy('ten_sanpham')->get();

        return view('admin.flash-sales.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_ids' => 'required|array|min:1',
            'product_ids.*' => 'exists:products,id',
            'discount_percentage' => 'required|numeric|min:1|max:99',
            'start_time' => 'required|date|after_or_equal:now',
            'end_time' => 'required|date|after:start_time',
        ], [
            'product_ids.required' => 'Vui lòng chọn ít nhất một sản phẩm',
            'discount_percentage.required' => 'Vui lòng nhập % giảm giá',
            'discount_percentage.min' => '% giảm giá phải từ 1% trở lên',
            'discount_percentage.max' => '% giảm giá không được vượt quá 99%',
            'start_time.required' => 'Vui lòng chọn thời gian bắt đầu',
            'start_time.after_or_equal' => 'Thời gian bắt đầu phải từ hiện tại trở đi',
            'end_time.required' => 'Vui lòng chọn thời gian kết thúc',
            'end_time.after' => 'Thời gian kết thúc phải sau thời gian bắt đầu',
        ]);

        try {
            foreach ($validated['product_ids'] as $productId) {
                FlashSale::create([
                    'product_id' => $productId,
                    'discount_percentage' => $validated['discount_percentage'],
                    'start_time' => $validated['start_time'],
                    'end_time' => $validated['end_time'],
                    'is_active' => true
                ]);
            }

            return redirect()->route('admin.flash-sales.index')
                ->with('success', 'Đã tạo Flash Sale cho ' . count($validated['product_ids']) . ' sản phẩm!');
        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'Lỗi: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $flashSale = FlashSale::with('product')->findOrFail($id);
        return view('admin.flash-sales.edit', compact('flashSale'));
    }

    public function update(Request $request, $id)
    {
        $flashSale = FlashSale::findOrFail($id);

        $validated = $request->validate([
            'discount_percentage' => 'required|numeric|min:1|max:99',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'is_active' => 'boolean'
        ]);

        try {
            $flashSale->update([
                'discount_percentage' => $validated['discount_percentage'],
                'start_time' => $validated['start_time'],
                'end_time' => $validated['end_time'],
                'is_active' => $request->has('is_active')
            ]);

            return redirect()->route('admin.flash-sales.index')
                ->with('success', 'Đã cập nhật Flash Sale!');
        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'Lỗi: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $flashSale = FlashSale::findOrFail($id);
            $productName = $flashSale->product->ten_sanpham;
            $flashSale->delete();

            return redirect()->route('admin.flash-sales.index')
                ->with('success', "Đã xóa Flash Sale của sản phẩm: $productName");
        } catch (\Exception $e) {
            return back()->with('error', 'Lỗi: ' . $e->getMessage());
        }
    }

    public function toggle($id)
    {
        try {
            $flashSale = FlashSale::findOrFail($id);
            $flashSale->update(['is_active' => !$flashSale->is_active]);

            $status = $flashSale->is_active ? 'kích hoạt' : 'vô hiệu hóa';
            return back()->with('success', "Đã $status Flash Sale!");
        } catch (\Exception $e) {
            return back()->with('error', 'Lỗi: ' . $e->getMessage());
        }
    }
}
