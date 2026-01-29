<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RoleRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RoleRequestController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    /**
     * Display all role requests
     */
    public function index(Request $request)
    {
        $status = $request->get('status', 'pending');
        
        $query = RoleRequest::with(['user', 'reviewer'])->latest();
        
        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }
        
        $requests = $query->paginate(20);
        
        // Get counts for tabs
        $statusCounts = [
            'all' => RoleRequest::count(),
            'pending' => RoleRequest::where('status', 'pending')->count(),
            'approved' => RoleRequest::where('status', 'approved')->count(),
            'rejected' => RoleRequest::where('status', 'rejected')->count(),
        ];
        
        return view('admin.role-requests.index', compact('requests', 'statusCounts', 'status'));
    }

    /**
     * Show request details
     */
    public function show($id)
    {
        $request = RoleRequest::with(['user', 'reviewer'])->findOrFail($id);
        return view('admin.role-requests.show', compact('request'));
    }

    /**
     * Approve role request
     */
    public function approve($id)
    {
        $roleRequest = RoleRequest::findOrFail($id);
        
        if ($roleRequest->status !== 'pending') {
            return redirect()->back()->with('error', 'Yêu cầu này đã được xử lý rồi.');
        }
        
        DB::transaction(function () use ($roleRequest) {
            // Update request status
            $roleRequest->update([
                'status' => 'approved',
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
            ]);
            
            // Update user role
            $roleRequest->user->update([
                'role' => $roleRequest->requested_role
            ]);
            
            // TODO: Send email notification
            // $roleRequest->user->notify(new RoleRequestApprovedNotification($roleRequest));
        });
        
        return redirect()->back()->with('success', '✅ Đã phê duyệt yêu cầu! User đã được cấp quyền ' . $roleRequest->getRoleLabel());
    }

    /**
     * Reject role request
     */
    public function reject(Request $request, $id)
    {
        $request->validate([
            'admin_note' => 'required|string|min:20|max:500',
        ], [
            'admin_note.required' => 'Vui lòng nhập lý do từ chối',
            'admin_note.min' => 'Lý do phải có ít nhất 20 ký tự',
        ]);
        
        $roleRequest = RoleRequest::findOrFail($id);
        
        if ($roleRequest->status !== 'pending') {
            return redirect()->back()->with('error', 'Yêu cầu này đã được xử lý rồi.');
        }
        
        DB::transaction(function () use ($roleRequest, $request) {
            // Update request status
            $roleRequest->update([
                'status' => 'rejected',
                'admin_note' => $request->admin_note,
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
            ]);
            
            // Increment rejected count
            $roleRequest->user->increment('rejected_requests_count');
            
            // TODO: Send email notification
            // $roleRequest->user->notify(new RoleRequestRejectedNotification($roleRequest));
        });
        
        return redirect()->back()->with('success', '❌ Đã từ chối yêu cầu.');
    }
}

