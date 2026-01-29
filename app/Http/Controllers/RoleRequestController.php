<?php

namespace App\Http\Controllers;

use App\Models\RoleRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class RoleRequestController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show form to create role request
     */
    public function create()
    {
        $user = auth()->user();

        // Check if user can request
        if (!$user->canRequestRole()) {
            return redirect()->back()->with('error', $user->getRoleRequestBlockReason());
        }

        return view('role-request.create');
    }

    /**
     * Store role request
     */
    public function store(Request $request)
    {
        $user = auth()->user();

        // Double check eligibility
        if (!$user->canRequestRole()) {
            return redirect()->back()->with('error', $user->getRoleRequestBlockReason());
        }

        // Validate basic fields - Only Affiliate
        $validated = $request->validate([
            'requested_role' => 'required|in:affiliate',
            'reason' => 'required|string|min:100|max:1000',
            'business_info' => 'nullable|string|max:1000',
            'id_card_number' => 'required|string|max:20',
            'id_card_front' => 'required|image|max:5120', // 5MB
            'id_card_back' => 'required|image|max:5120',
            'phone_verified' => 'required|string|max:20',
            'agree_terms' => 'required|accepted',
        ], [
            'requested_role.in' => 'Chỉ chấp nhận đăng ký Affiliate',
            'reason.min' => 'Lý do phải có ít nhất 100 ký tự',
            'reason.max' => 'Lý do không được quá 1000 ký tự',
            'id_card_front.required' => 'Vui lòng upload ảnh CCCD mặt trước',
            'id_card_back.required' => 'Vui lòng upload ảnh CCCD mặt sau',
            'id_card_front.image' => 'File phải là ảnh',
            'id_card_front.max' => 'Ảnh không được lớn hơn 5MB',
        ]);

        // Check IP rate limit (max 3 requests per 7 days from same IP)
        $recentRequestsFromIP = RoleRequest::where('ip_address', $request->ip())
            ->where('created_at', '>', now()->subDays(7))
            ->count();

        if ($recentRequestsFromIP >= 3) {
            return redirect()->back()->with('error', '🚫 IP của bạn đã gửi quá nhiều yêu cầu. Vui lòng thử lại sau 7 ngày.');
        }

        DB::beginTransaction();
        try {
            // Upload ID card images
            $idCardFrontPath = $request->file('id_card_front')->store('id-cards', 'public');
            $idCardBackPath = $request->file('id_card_back')->store('id-cards', 'public');

            $data = [
                'user_id' => $user->id,
                'requested_role' => 'affiliate', // Only affiliate now
                'reason' => $request->reason,
                'business_info' => $request->business_info,
                'id_card_number' => $request->id_card_number,
                'id_card_front' => $idCardFrontPath,
                'id_card_back' => $idCardBackPath,
                'phone_verified' => $request->phone_verified,
                'ip_address' => $request->ip(),
            ];

            // Create request
            RoleRequest::create($data);

            // Update user tracking
            $user->update([
                'last_role_request_at' => now()
            ]);

            DB::commit();

            return redirect()->route('profile.show')->with('success', '✅ Yêu cầu đã được gửi thành công! Chúng tôi sẽ xem xét trong 24-48 giờ.');

        } catch (\Exception $e) {
            DB::rollBack();

            // Delete uploaded files if exists
            if (isset($idCardFrontPath)) Storage::disk('public')->delete($idCardFrontPath);
            if (isset($idCardBackPath)) Storage::disk('public')->delete($idCardBackPath);
            if (isset($data['business_license'])) Storage::disk('public')->delete($data['business_license']);

            return redirect()->back()->with('error', 'Có lỗi xảy ra. Vui lòng thử lại: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Show user's role requests
     */
    public function myRequests()
    {
        $requests = auth()->user()->roleRequests()->latest()->paginate(10);
        return view('role-request.my-requests', compact('requests'));
    }
}

