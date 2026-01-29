@extends('layouts.admin')

@section('title', 'Chi Tiết Yêu Cầu #' . $request->id)

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col">
            <a href="{{ route('admin.role-requests.index') }}" class="btn btn-outline-secondary mb-3">
                <i class="bi bi-arrow-left me-2"></i>Quay lại
            </a>
            <h2><i class="bi bi-file-earmark-text me-2"></i>Chi Tiết Yêu Cầu #{{ $request->id }}</h2>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-x-circle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <!-- Left: User Info -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-person-circle me-2"></i>Thông Tin Người Dùng</h5>
                </div>
                <div class="card-body">
                    <p><strong>Họ tên:</strong> {{ $request->user->full_name }}</p>
                    <p><strong>Email:</strong> <a href="mailto:{{ $request->user->email }}">{{ $request->user->email }}</a></p>
                    <p><strong>SĐT:</strong> {{ $request->phone_verified }}</p>
                    <p><strong>Tài khoản từ:</strong> {{ $request->user->created_at->format('d/m/Y') }}</p>
                    <p><strong>Số ngày:</strong> {{ $request->user->created_at->diffInDays(now()) }} ngày</p>
                    <hr>
                    <p><strong>Đã từ chối:</strong> 
                        <span class="badge bg-{{ $request->user->rejected_requests_count >= 3 ? 'danger' : 'secondary' }}">
                            {{ $request->user->rejected_requests_count }} lần
                        </span>
                    </p>
                    @if($request->user->last_role_request_at)
                        <p><strong>Lần gửi trước:</strong> {{ $request->user->last_role_request_at->format('d/m/Y') }}</p>
                    @endif
                </div>
            </div>

            <!-- Status Card -->
            <div class="card shadow-sm mt-4">
                <div class="card-header bg-{{ $request->isPending() ? 'warning' : ($request->isApproved() ? 'success' : 'danger') }} text-{{ $request->isPending() ? 'dark' : 'white' }}">
                    <h5 class="mb-0"><i class="bi bi-flag-fill me-2"></i>Trạng Thái</h5>
                </div>
                <div class="card-body">
                    <h4>
                        <span class="badge {{ $request->getStatusBadgeClass() }} fs-6">
                            {{ $request->getStatusLabel() }}
                        </span>
                    </h4>
                    <p class="text-muted mb-0"><small>Gửi lúc: {{ $request->created_at->format('d/m/Y H:i') }}</small></p>
                    
                    @if($request->reviewed_at)
                        <hr>
                        <p><strong>Người duyệt:</strong> {{ $request->reviewer->full_name ?? 'N/A' }}</p>
                        <p><strong>Ngày duyệt:</strong> {{ $request->reviewed_at->format('d/m/Y H:i') }}</p>
                        
                        @if($request->isRejected() && $request->admin_note)
                            <div class="alert alert-danger mt-3">
                                <strong>Lý do từ chối:</strong><br>
                                {{ $request->admin_note }}
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>

        <!-- Right: Request Details -->
        <div class="col-lg-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="bi bi-info-circle-fill me-2"></i>Thông Tin Yêu Cầu</h5>
                </div>
                <div class="card-body">
                    <p><strong>Quyền yêu cầu:</strong> <span class="badge bg-primary fs-6">{{ $request->getRoleLabel() }}</span></p>
                    
                    <hr>
                    
                    <p><strong>Lý do đăng ký:</strong></p>
                    <div class="bg-light p-3 rounded">
                        {{ $request->reason }}
                    </div>
                    
                    @if($request->business_info)
                        <hr>
                        <p><strong>Thông tin doanh nghiệp/cửa hàng:</strong></p>
                        <div class="bg-light p-3 rounded">
                            {{ $request->business_info }}
                        </div>
                    @endif
                </div>
            </div>

            <!-- Identity Verification -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="bi bi-shield-check me-2"></i>Xác Thực Danh Tính</h5>
                </div>
                <div class="card-body">
                    <p><strong>Số CCCD:</strong> {{ $request->id_card_number }}</p>
                    
                    <div class="row mt-3">
                        <div class="col-md-6 text-center">
                            <p><strong>Mặt trước CCCD:</strong></p>
                            @if($request->id_card_front)
                                <img src="{{ Storage::url($request->id_card_front) }}" 
                                    alt="CCCD Front" class="img-fluid img-thumbnail" style="max-height: 300px; cursor: pointer;"
                                    onclick="window.open('{{ Storage::url($request->id_card_front) }}', '_blank')">
                            @else
                                <p class="text-muted">Chưa có</p>
                            @endif
                        </div>
                        <div class="col-md-6 text-center">
                            <p><strong>Mặt sau CCCD:</strong></p>
                            @if($request->id_card_back)
                                <img src="{{ Storage::url($request->id_card_back) }}" 
                                    alt="CCCD Back" class="img-fluid img-thumbnail" style="max-height: 300px; cursor: pointer;"
                                    onclick="window.open('{{ Storage::url($request->id_card_back) }}', '_blank')">
                            @else
                                <p class="text-muted">Chưa có</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Business Verification (if seller/partner) -->
            @if($request->requiresBusinessVerification())
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0"><i class="bi bi-building me-2"></i>Xác Thực Doanh Nghiệp</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Mã số thuế:</strong> {{ $request->tax_code ?? 'Chưa có' }}</p>
                        <p><strong>Địa chỉ kinh doanh:</strong> {{ $request->business_address ?? 'Chưa có' }}</p>
                        <p><strong>SĐT doanh nghiệp:</strong> {{ $request->business_phone ?? 'Chưa có' }}</p>
                        
                        @if($request->business_license)
                            <hr>
                            <p><strong>Giấy phép kinh doanh:</strong></p>
                            <a href="{{ Storage::url($request->business_license) }}" target="_blank" class="btn btn-outline-primary">
                                <i class="bi bi-file-earmark-pdf me-2"></i>Xem tài liệu
                            </a>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Admin Actions -->
            @if($request->isPending())
                <div class="card shadow-sm">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0"><i class="bi bi-gear-fill me-2"></i>Thao Tác Admin</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <form action="{{ route('admin.role-requests.approve', $request->id) }}" method="POST" 
                                    onsubmit="return confirm('Xác nhận DUYỆT yêu cầu này?\n\nUser sẽ được cấp quyền: {{ $request->getRoleLabel() }}')">
                                    @csrf
                                    <button type="submit" class="btn btn-success w-100 btn-lg">
                                        <i class="bi bi-check-circle-fill me-2"></i>Duyệt Yêu Cầu
                                    </button>
                                </form>
                            </div>
                            <div class="col-md-6">
                                <button type="button" class="btn btn-danger w-100 btn-lg" 
                                    data-bs-toggle="modal" data-bs-target="#rejectModal">
                                    <i class="bi bi-x-circle-fill me-2"></i>Từ Chối
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Reject Modal -->
@if($request->isPending())
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Từ Chối Yêu Cầu #{{ $request->id }}</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.role-requests.reject', $request->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="admin_note" class="form-label fw-bold">
                            Lý do từ chối <span class="text-danger">*</span>
                        </label>
                        <textarea class="form-control" id="admin_note" name="admin_note" rows="5" 
                            required minlength="20" 
                            placeholder="Vui lòng nêu rõ lý do từ chối (tối thiểu 20 ký tự)..."></textarea>
                        <small class="form-text text-muted">Người dùng sẽ thấy lý do này</small>
                    </div>
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <strong>Lưu ý:</strong> Sau khi từ chối, user sẽ phải đợi 7 ngày mới có thể gửi yêu cầu mới.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-x-circle-fill me-1"></i>Xác Nhận Từ Chối
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection
