@extends('layouts.admin')

@section('title', 'Quản Lý Nhân Viên')
@section('page-title', 'Quản Lý Nhân Viên')

@section('content')
@section('content')

<!-- Action Bar -->
<div class="card">
    <div class="card-header">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div></div>
            <a href="{{ route('admin.staff.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Thêm nhân viên mới
            </a>
        </div>
    </div>
</div>

<!-- Alerts -->
@if(session('success'))
    <div class="alert alert-success">
        <i class="bi bi-check-circle-fill"></i>
        <div>{!! session('success') !!}</div>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        <i class="bi bi-exclamation-circle-fill"></i>
        <div>{!! session('error') !!}</div>
    </div>
@endif

<!-- Stats Cards -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-card-header">
            <div class="stat-card-title">Admin</div>
            <div class="stat-card-icon danger">
                <i class="bi bi-shield-fill-check"></i>
            </div>
        </div>
        <div class="stat-card-value">{{ $users->where('role', 'admin')->count() }}</div>
        <div class="stat-card-change">Quản trị viên</div>
    </div>

    <div class="stat-card">
        <div class="stat-card-header">
            <div class="stat-card-title">Manager</div>
            <div class="stat-card-icon info">
                <i class="bi bi-person-badge"></i>
            </div>
        </div>
        <div class="stat-card-value">{{ $users->where('role', 'manager')->count() }}</div>
        <div class="stat-card-change">Quản lý</div>
    </div>

    <div class="stat-card">
        <div class="stat-card-header">
            <div class="stat-card-title">Staff</div>
            <div class="stat-card-icon warning">
                <i class="bi bi-person"></i>
            </div>
        </div>
        <div class="stat-card-value">{{ $users->where('role', 'staff')->count() }}</div>
        <div class="stat-card-change">Nhân viên</div>
    </div>

    <div class="stat-card">
        <div class="stat-card-header">
            <div class="stat-card-title">Tổng cộng</div>
            <div class="stat-card-icon primary">
                <i class="bi bi-people"></i>
            </div>
        </div>
        <div class="stat-card-value">{{ $users->total() }}</div>
        <div class="stat-card-change">Tất cả nhân viên</div>
    </div>
</div>

<!-- Filters -->
<div class="card">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.staff.index') }}" style="display: flex; gap: 12px; align-items: end; flex-wrap: wrap;">
            <!-- Search -->
            <div class="form-group" style="flex: 1; min-width: 300px; margin-bottom: 0;">
                <label>Tìm kiếm</label>
                <input type="text" name="search" class="form-control" 
                    placeholder="🔍 Tìm kiếm theo tên, email, SĐT..." 
                    value="{{ request('search') }}">
            </div>

            <!-- Role Filter -->
            <div class="form-group" style="min-width: 200px; margin-bottom: 0;">
                <label>Chức vụ</label>
                <select name="role" class="form-control">
                    <option value="all" {{ request('role') == 'all' ? 'selected' : '' }}>Tất cả</option>
                    <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="manager" {{ request('role') == 'manager' ? 'selected' : '' }}>Manager</option>
                    <option value="staff" {{ request('role') == 'staff' ? 'selected' : '' }}>Staff</option>
                </select>
            </div>

            <!-- Buttons -->
            <div style="display: flex; gap: 8px;">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search"></i> Tìm kiếm
                </button>
                <a href="{{ route('admin.staff.index') }}" class="btn btn-outline">
                    <i class="bi bi-arrow-clockwise"></i> Reset
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Table -->
<div class="card">
    <div class="card-body p-0">
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th width="5%">ID</th>
                        <th width="20%">Họ Tên</th>
                        <th width="20%">Email / SĐT</th>
                        <th width="15%">Chức vụ</th>
                        <th width="15%">Ngày tạo</th>
                        <th width="25%" style="text-align: center;">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr>
                        <!-- ID -->
                        <td>
                            <strong>#{{ $user->id }}</strong>
                        </td>

                        <!-- Name -->
                        <td>
                            <div>
                                <strong>{{ $user->full_name }}</strong>
                                @if($user->id === auth()->id())
                                    <span class="badge badge-info" style="margin-left: 8px;">Bạn</span>
                                @endif
                            </div>
                        </td>

                        <!-- Email/Phone -->
                        <td>
                            <div>
                                <i class="bi bi-envelope"></i> {{ $user->email }}
                            </div>
                            <div style="color: var(--text-secondary); font-size: 13px;">
                                <i class="bi bi-phone"></i> {{ $user->phone_number }}
                            </div>
                        </td>

                        <!-- Role Dropdown -->
                        <td>
                            <form action="{{ route('admin.staff.update-role', $user->id) }}" 
                                  method="POST" 
                                  class="role-form"
                                  onchange="if(confirm('Xác nhận thay đổi quyền?')) this.submit()">
                                @csrf
                                @method('PATCH')
                                <select name="role" 
                                        class="form-control role-select"
                                        {{ $user->id === auth()->id() ? 'disabled' : '' }}
                                        style="padding: 6px 10px; font-size: 13px; font-weight: 600; border-radius: 6px; border: none; background-color: {{ 
                                            $user->role === 'admin' ? 'var(--danger)' : 
                                            ($user->role === 'manager' ? 'var(--info)' : 
                                            ($user->role === 'staff' ? 'var(--warning)' : 'var(--text-secondary)')) 
                                        }}; color: white;">
                                    <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>🔐 Admin</option>
                                    <option value="manager" {{ $user->role === 'manager' ? 'selected' : '' }}>🎯 Manager</option>
                                    <option value="staff" {{ $user->role === 'staff' ? 'selected' : '' }}>👔 Staff</option>
                                    <option value="affiliate" {{ $user->role === 'affiliate' ? 'selected' : '' }}>💼 Affiliate</option>
                                    <option value="customer" {{ $user->role === 'customer' ? 'selected' : '' }}>👥 Customer</option>
                                </select>
                            </form>
                        </td>

                        <!-- Created At -->
                        <td>
                            <div>{{ $user->created_at->format('d/m/Y') }}</div>
                            <div style="color: var(--text-secondary); font-size: 12px;">
                                {{ $user->created_at->diffForHumans() }}
                            </div>
                        </td>

                        <!-- Actions -->
                        <td style="text-align: center;">
                            @if($user->id !== auth()->id())
                                <div style="display: flex; gap: 6px; justify-content: center;">
                                    <!-- Reset Password -->
                                    <button type="button" 
                                            class="btn btn-warning" 
                                            style="padding: 8px 12px; font-size: 13px;"
                                            onclick="document.getElementById('resetPasswordModal{{ $user->id }}').style.display='flex'"
                                            title="Đổi mật khẩu">
                                        <i class="bi bi-key-fill"></i>
                                    </button>

                                    <!-- Demote to Customer -->
                                    <form action="{{ route('admin.staff.fire', $user->id) }}" 
                                          method="POST" 
                                          style="display: inline;"
                                          onsubmit="return confirm('Chuyển {{ $user->full_name }} về Khách hàng?')">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="action" value="demote">
                                        <button type="submit" class="btn btn-outline" style="padding: 8px 12px; font-size: 13px;" title="Giáng về Customer">
                                            <i class="bi bi-arrow-down-circle"></i>
                                        </button>
                                    </form>

                                    <!-- Delete -->
                                    <form action="{{ route('admin.staff.fire', $user->id) }}" 
                                          method="POST" 
                                          style="display: inline;"
                                          onsubmit="return confirm('XÓA VĨNH VIỄN tài khoản {{ $user->full_name }}? Hành động này không thể hoàn tác!')">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="action" value="delete">
                                        <button type="submit" class="btn btn-danger" style="padding: 8px 12px; font-size: 13px;" title="Xóa tài khoản">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </form>
                                </div>
                            @else
                                <span class="badge badge-secondary">Không thể tự xóa</span>
                            @endif
                        </td>
                    </tr>

                    <!-- Reset Password Modal -->
                    <div id="resetPasswordModal{{ $user->id }}" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); align-items: center; justify-content: center; z-index: 9999;">
                        <div style="background: white; border-radius: 12px; width: 90%; max-width: 500px; box-shadow: var(--shadow-lg);">
                            <form action="{{ route('admin.staff.reset-password', $user->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <div style="padding: 24px; border-bottom: 1px solid var(--border);">
                                    <h5 style="margin: 0; font-size: 20px; font-weight: 700;">Đổi mật khẩu: {{ $user->full_name }}</h5>
                                </div>
                                <div style="padding: 24px;">
                                    <div class="form-group">
                                        <label>Mật khẩu mới</label>
                                        <input type="password" name="new_password" class="form-control" required minlength="6">
                                    </div>
                                    <div class="form-group">
                                        <label>Xác nhận mật khẩu</label>
                                        <input type="password" name="new_password_confirmation" class="form-control" required minlength="6">
                                    </div>
                                </div>
                                <div style="padding: 16px 24px; border-top: 1px solid var(--border); display: flex; gap: 12px; justify-content: flex-end;">
                                    <button type="button" class="btn btn-outline" onclick="document.getElementById('resetPasswordModal{{ $user->id }}').style.display='none'">Hủy</button>
                                    <button type="submit" class="btn btn-primary">Đổi mật khẩu</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 60px;">
                            <i class="bi bi-inbox" style="font-size: 48px; color: var(--text-secondary); display: block; margin-bottom: 16px;"></i>
                            <p style="color: var(--text-secondary); margin: 0;">Không có nhân viên nào</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if($users->hasPages())
        <div style="padding: 20px; border-top: 1px solid var(--border);">
            {{ $users->links() }}
        </div>
    @endif
</div>

<style>
.role-select {
    cursor: pointer;
}
.role-select option {
    background-color: white !important;
    color: black !important;
}
</style>

@endsection
