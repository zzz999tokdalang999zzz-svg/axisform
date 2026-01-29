@extends('layouts.app')

@section('title', 'Yêu Cầu Của Tôi')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-10 mx-auto">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="bi bi-list-check me-2"></i>Lịch Sử Yêu Cầu Phân Quyền</h2>
                <a href="{{ route('role-request.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i>Tạo Yêu Cầu Mới
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($requests->count() > 0)
                @foreach($requests as $request)
                    <div class="card shadow-sm mb-3">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-md-9">
                                    <div class="d-flex align-items-center mb-2">
                                        <h5 class="mb-0 me-3">
                                            <span class="badge bg-info">{{ $request->getRoleLabel() }}</span>
                                            <span class="badge {{ $request->getStatusBadgeClass() }}">{{ $request->getStatusLabel() }}</span>
                                        </h5>
                                        <small class="text-muted">
                                            <i class="bi bi-calendar3 me-1"></i>{{ $request->created_at->format('d/m/Y H:i') }}
                                        </small>
                                    </div>
                                    
                                    <p class="mb-2"><strong>Lý do:</strong> {{ Str::limit($request->reason, 150) }}</p>
                                    
                                    @if($request->business_info)
                                        <p class="mb-2 text-muted"><small><strong>Thông tin DN:</strong> {{ Str::limit($request->business_info, 80) }}</small></p>
                                    @endif
                                    
                                    @if($request->isRejected() && $request->admin_note)
                                        <div class="alert alert-danger mt-3 mb-0">
                                            <strong><i class="bi bi-x-circle-fill me-2"></i>Lý do từ chối:</strong><br>
                                            {{ $request->admin_note }}
                                        </div>
                                    @endif
                                    
                                    @if($request->isApproved())
                                        <div class="alert alert-success mt-3 mb-0">
                                            <i class="bi bi-check-circle-fill me-2"></i>
                                            <strong>Đã được duyệt</strong> lúc {{ $request->reviewed_at->format('d/m/Y H:i') }}
                                            @if($request->reviewer)
                                                bởi <strong>{{ $request->reviewer->full_name }}</strong>
                                            @endif
                                        </div>
                                    @endif
                                    
                                    @if($request->isPending())
                                        <div class="alert alert-warning mt-3 mb-0">
                                            <i class="bi bi-clock-fill me-2"></i>
                                            <strong>Đang chờ xử lý</strong> - Admin sẽ xem xét trong vòng 48h
                                        </div>
                                    @endif
                                </div>
                                
                                <div class="col-md-3 text-md-end">
                                    <p class="mb-2"><strong>ID:</strong> #{{ $request->id }}</p>
                                    <p class="mb-2"><strong>IP:</strong> <small class="text-muted">{{ $request->ip_address }}</small></p>
                                    
                                    @if($request->isPending())
                                        <span class="badge bg-warning text-dark fs-6 px-3 py-2">
                                            <i class="bi bi-hourglass-split me-1"></i>Chờ duyệt
                                        </span>
                                    @elseif($request->isApproved())
                                        <span class="badge bg-success fs-6 px-3 py-2">
                                            <i class="bi bi-check-circle-fill me-1"></i>Thành công
                                        </span>
                                    @else
                                        <span class="badge bg-danger fs-6 px-3 py-2">
                                            <i class="bi bi-x-circle-fill me-1"></i>Từ chối
                                        </span>
                                    @endif
                                </div>
                            </div>
                            
                            <!-- Request Details Collapse -->
                            <div class="mt-3">
                                <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="collapse" 
                                    data-bs-target="#details{{ $request->id }}">
                                    <i class="bi bi-chevron-down me-1"></i>Xem chi tiết
                                </button>
                            </div>
                            
                            <div class="collapse mt-3" id="details{{ $request->id }}">
                                <hr>
                                <div class="row">
                                    <div class="col-md-6">
                                        <p><strong>Số CCCD:</strong> {{ $request->id_card_number }}</p>
                                        <p><strong>SĐT xác thực:</strong> {{ $request->phone_verified }}</p>
                                    </div>
                                    <div class="col-md-6">
                                        @if($request->id_card_front)
                                            <p><strong>CCCD mặt trước:</strong></p>
                                            <img src="{{ Storage::url($request->id_card_front) }}" 
                                                alt="CCCD Front" class="img-thumbnail" style="max-width: 150px;">
                                        @endif
                                    </div>
                                </div>
                                
                                <div class="mt-3">
                                    <p><strong>Lý do đầy đủ:</strong></p>
                                    <div class="bg-light p-3 rounded">
                                        {{ $request->reason }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $requests->links() }}
                </div>
            @else
                <div class="card shadow-sm text-center py-5">
                    <div class="card-body">
                        <i class="bi bi-inbox fs-1 text-muted d-block mb-3"></i>
                        <h5 class="text-muted">Bạn chưa có yêu cầu nào</h5>
                        <p class="text-muted">Đăng ký trở thành Cộng tác viên Affiliate để kiếm hoa hồng từ mỗi đơn hàng!</p>
                        <a href="{{ route('role-request.create') }}" class="btn btn-warning mt-3">
                            <i class="bi bi-plus-circle me-2"></i>Đăng Ký Affiliate
                        </a>
                    </div>
                </div>
            @endif

            <div class="mt-4">
                <a href="{{ route('profile.show') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Quay lại Profile
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
