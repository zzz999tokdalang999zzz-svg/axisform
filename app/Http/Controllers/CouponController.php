<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\CouponUsage;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    // Admin: List tất cả coupons
    public function index()
    {
        $coupons = Coupon::withCount('usages')
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        return view('admin.coupons.index', compact('coupons'));
    }

    // Admin: Form tạo coupon mới
    public function create()
    {
        return view('admin.coupons.create');
    }

    // Admin: Lưu coupon mới
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:coupons,code',
            'description' => 'nullable|string|max:255',
            'type' => 'required|in:percent,fixed',
            'value' => 'required|numeric|min:0',
            'min_order_amount' => 'nullable|numeric|min:0',
            'max_discount_amount' => 'nullable|numeric|min:0',
            'max_uses' => 'nullable|integer|min:1',
            'max_uses_per_user' => 'required|integer|min:1',
            'is_active' => 'boolean',
            'starts_at' => 'nullable|date',
            'expires_at' => 'nullable|date|after_or_equal:starts_at',
        ]);

        // Convert code to uppercase
        $validated['code'] = strtoupper($validated['code']);
        $validated['is_active'] = $request->has('is_active');

        Coupon::create($validated);

        return redirect()->route('admin.coupons.index')
            ->with('success', 'Đã tạo mã giảm giá: ' . $validated['code']);
    }

    // Admin: Form chỉnh sửa coupon
    public function edit($id)
    {
        $coupon = Coupon::findOrFail($id);
        return view('admin.coupons.edit', compact('coupon'));
    }

    // Admin: Cập nhật coupon
    public function update(Request $request, $id)
    {
        $coupon = Coupon::findOrFail($id);

        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:coupons,code,' . $id,
            'description' => 'nullable|string|max:255',
            'type' => 'required|in:percent,fixed',
            'value' => 'required|numeric|min:0',
            'min_order_amount' => 'nullable|numeric|min:0',
            'max_discount_amount' => 'nullable|numeric|min:0',
            'max_uses' => 'nullable|integer|min:1',
            'max_uses_per_user' => 'required|integer|min:1',
            'is_active' => 'boolean',
            'starts_at' => 'nullable|date',
            'expires_at' => 'nullable|date|after_or_equal:starts_at',
        ]);

        $validated['code'] = strtoupper($validated['code']);
        $validated['is_active'] = $request->has('is_active');

        $coupon->update($validated);

        return redirect()->route('admin.coupons.index')
            ->with('success', 'Đã cập nhật mã: ' . $validated['code']);
    }

    // Admin: Xóa coupon
    public function destroy($id)
    {
        $coupon = Coupon::findOrFail($id);
        $code = $coupon->code;
        $coupon->delete();

    return redirect()->route('admin.coupons.index')
        ->with('success', 'Đã xóa mã: ' . $code);
}

// API: Validate coupon (for customer)
public function validateCoupon(Request $request)
{
    $code = strtoupper($request->input('code'));
    $orderAmount = (float) $request->input('order_amount', 0);
    $userId = auth()->id();        if (!$code) {
            return response()->json([
                'valid' => false,
                'message' => 'Vui lòng nhập mã giảm giá'
            ]);
        }

        $coupon = Coupon::where('code', $code)->first();

        if (!$coupon) {
            return response()->json([
                'valid' => false,
                'message' => 'Mã giảm giá không tồn tại'
            ]);
        }

        // Check if coupon is valid
        $validCheck = $coupon->isValid();
        if (!$validCheck['valid']) {
            return response()->json($validCheck);
        }

        // Check if user can use
        if ($userId) {
            $userCheck = $coupon->canBeUsedBy($userId);
            if (!$userCheck['valid']) {
                return response()->json($userCheck);
            }
        }

        // Check order amount
        $orderCheck = $coupon->canApplyToOrder($orderAmount);
        if (!$orderCheck['valid']) {
            return response()->json($orderCheck);
        }

        // Calculate discount
        $discountAmount = $coupon->calculateDiscount($orderAmount);

        return response()->json([
            'valid' => true,
            'coupon_id' => $coupon->id,
            'code' => $coupon->code,
            'discount_amount' => $discountAmount,
            'discount_formatted' => number_format($discountAmount, 0, ',', '.') . 'đ',
            'message' => 'Áp dụng thành công! Giảm ' . number_format($discountAmount, 0, ',', '.') . 'đ'
        ]);
    }
}
