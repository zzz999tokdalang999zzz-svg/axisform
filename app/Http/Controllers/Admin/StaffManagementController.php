<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class StaffManagementController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('admin'); // Chỉ admin
    }

    /**
     * Danh sách tất cả staff/manager
     */
    public function index(Request $request)
    {
        $query = User::query();

        // Filter by role
        if ($request->has('role') && $request->role !== 'all') {
            $query->where('role', $request->role);
        } else {
            // Chỉ hiển thị staff, manager, admin (không hiển thị customer/affiliate)
            $query->whereIn('role', ['staff', 'manager', 'admin']);
        }

        // Search
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('full_name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('phone_number', 'LIKE', "%{$search}%");
            });
        }

        $users = $query->orderBy('role', 'desc')
                       ->orderBy('created_at', 'desc')
                       ->paginate(20);

        return view('admin.staff.index', compact('users'));
    }

    /**
     * Form tạo staff/manager mới
     */
    public function create()
    {
        return view('admin.staff.create');
    }

    /**
     * Store staff/manager mới
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone_number' => 'required|string|max:20',
            'password' => 'required|string|min:6|confirmed',
            'role' => ['required', Rule::in(['staff', 'manager', 'admin'])],
        ], [
            'full_name.required' => 'Vui lòng nhập họ tên',
            'email.required' => 'Vui lòng nhập email',
            'email.unique' => 'Email đã tồn tại',
            'phone_number.required' => 'Vui lòng nhập số điện thoại',
            'password.required' => 'Vui lòng nhập mật khẩu',
            'password.min' => 'Mật khẩu phải có ít nhất 6 ký tự',
            'password.confirmed' => 'Xác nhận mật khẩu không khớp',
        ]);

        $user = User::create([
            'full_name' => $validated['full_name'],
            'email' => $validated['email'],
            'phone_number' => $validated['phone_number'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'is_verified' => true,
            // ✅ REMOVED: created_at override gây 500 error
        ]);

        $roleLabel = match($user->role) {
            'staff' => 'Nhân viên',
            'manager' => 'Quản lý',
            'admin' => 'Admin',
        };

        return redirect()->route('admin.staff.index')
            ->with('success', "✅ Đã tạo {$roleLabel}: {$user->full_name}");
    }

    /**
     * Update role (đề bạt/giáng chức)
     */
    public function updateRole(Request $request, $id)
    {
        $user = User::findOrFail($id);

        // Không cho đổi role của chính mình
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', '❌ Không thể thay đổi quyền của chính mình!');
        }

        $validated = $request->validate([
            'role' => ['required', Rule::in(['customer', 'staff', 'manager', 'admin', 'affiliate'])],
        ]);

        $oldRole = $user->role;
        $user->update(['role' => $validated['role']]);

        $roleLabels = [
            'customer' => 'Khách hàng',
            'staff' => 'Nhân viên',
            'manager' => 'Quản lý',
            'admin' => 'Admin',
            'affiliate' => 'Affiliate',
        ];

        return redirect()->back()->with('success', 
            "✅ Đã chuyển {$user->full_name} từ {$roleLabels[$oldRole]} → {$roleLabels[$validated['role']]}"
        );
    }

    /**
     * Sa thải (chuyển về customer hoặc xóa)
     */
    public function fire(Request $request, $id)
    {
        $user = User::findOrFail($id);

        // Không cho xóa chính mình
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', '❌ Không thể sa thải chính mình!');
        }

        $action = $request->input('action', 'demote'); // demote hoặc delete

        if ($action === 'delete') {
            // Xóa hoàn toàn
            $name = $user->full_name;
            $user->delete();
            return redirect()->back()->with('success', "✅ Đã xóa tài khoản: {$name}");
        } else {
            // Giáng về Customer
            $user->update(['role' => 'customer']);
            return redirect()->back()->with('success', "✅ Đã chuyển {$user->full_name} về Khách hàng");
        }
    }

    /**
     * Reset password
     */
    public function resetPassword(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'new_password' => 'required|string|min:6|confirmed',
        ], [
            'new_password.required' => 'Vui lòng nhập mật khẩu mới',
            'new_password.min' => 'Mật khẩu phải có ít nhất 6 ký tự',
            'new_password.confirmed' => 'Xác nhận mật khẩu không khớp',
        ]);

        $user->update([
            'password' => Hash::make($validated['new_password'])
        ]);

        return redirect()->back()->with('success', "✅ Đã đổi mật khẩu cho {$user->full_name}");
    }
}
