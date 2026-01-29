@extends('layouts.admin')

@section('title', 'Quản Lý Yêu Cầu Phân Quyền')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col">
            <h2><i class="bi bi-person-badge me-2"></i>Quản Lý Yêu Cầu Phân Quyền</h2>
        </div>
    </div>

    <!-- Success/Error Messages -->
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

    <!-- Status Tabs -->
    <ul class="nav nav-tabs mb-4" role="tablist">
        <li class="nav-item">
            <a class="nav-link {{ !request('status') ? 'active' : '' }}" href="{{ route('admin.role-requests.index') }}">
                Tất cả <span class="badge bg-secondary">{{ $statusCounts['total'] }}</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request('status') == 'pending' ? 'active' : '' }}" href="{{ route('admin.role-requests.index', ['status' => 'pending']) }}">
                <i class="bi bi-clock-fill text-warning me-1"></i>Chờ duyệt 
                <span class="badge bg-warning text-dark">{{ $statusCounts['pending'] }}</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request('status') == 'approved' ? 'active' : '' }}" href="{{ route('admin.role-requests.index', ['status' => 'approved']) }}">
                <i class="bi bi-check-circle-fill text-success me-1"></i>Đã duyệt 
                <span class="badge bg-success">{{ $statusCounts['approved'] }}</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request('status') == 'rejected' ? 'active' : '' }}" href="{{ route('admin.role-requests.index', ['status' => 'rejected']) }}">
                <i class="bi bi-x-circle-fill text-danger me-1"></i>Đã từ chối 
                <span class="badge bg-danger">{{ $statusCounts['rejected'] }}</span>
            </a>
        </li>
    </ul>

    <!-- Requests Table -->
    <div class="card shadow-sm">
        <div class="card-body">
            @if($requests->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Người dùng</th>
                                <th>Quyền yêu cầu</th>
                                <th>Lý do</th>
                                <th>CCCD</th>
                                <th>Trạng thái</th>
                                <th>Ngày gửi</th>
                                <th>Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($requests as $request)
                                <tr>
                                    <td><strong>#{{ $request->id }}</strong></td>
                                    <td>
                                        <div>
                                            <strong>{{ $request->user->full_name }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $request->user->email }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ $request->getRoleLabel() }}</span>
                                    </td>
                                    <td>
                                        <small>{{ Str::limit($request->reason, 60) }}</small>
                                    </td>
                                    <td>
                                        @if($request->id_card_front)
                                            <img src="{{ Storage::url($request->id_card_front) }}" 
                                                alt="CCCD" class="img-thumbnail" style="width: 60px; cursor: pointer;" 
                                                onclick="showImageModal('{{ Storage::url($request->id_card_front) }}')">
                                        @else
                                            <small class="text-muted">Chưa có</small>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge {{ $request->getStatusBadgeClass() }}">
                                            {{ $request->getStatusLabel() }}
                                        </span>
                                    </td>
                                    <td>
                                        <small>{{ $request->created_at->format('d/m/Y H:i') }}</small>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('admin.role-requests.show', $request->id) }}" 
                                                class="btn btn-outline-primary" title="Xem chi tiết">
                                                <i class="bi bi-eye-fill"></i>
                                            </a>
                                            
                                            @if($request->isPending())
                                                <form action="{{ route('admin.role-requests.approve', $request->id) }}" 
                                                    method="POST" class="d-inline" 
                                                    onsubmit="return confirm('Xác nhận DUYỆT yêu cầu này?')">
                                                    @csrf
                                                    <button type="submit" class="btn btn-outline-success" title="Duyệt">
                                                        <i class="bi bi-check-lg"></i>
                                                    </button>
                                                </form>
                                                
                                                <button type="button" class="btn btn-outline-danger" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#rejectModal{{ $request->id }}" 
                                                    title="Từ chối">
                                                    <i class="bi bi-x-lg"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>

                                <!-- Reject Modal -->
                                <div class="modal fade" id="rejectModal{{ $request->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header bg-danger text-white">
                                                <h5 class="modal-title">Từ Chối Yêu Cầu #{{ $request->id }}</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <form action="{{ route('admin.role-requests.reject', $request->id) }}" method="POST">
                                                @csrf
                                                <div class="modal-body">
                                                    <p><strong>Người dùng:</strong> {{ $request->user->full_name }}</p>
                                                    <p><strong>Quyền yêu cầu:</strong> {{ $request->getRoleLabel() }}</p>
                                                    <hr>
                                                    <div class="mb-3">
                                                        <label for="admin_note_{{ $request->id }}" class="form-label fw-bold">
                                                            Lý do từ chối <span class="text-danger">*</span>
                                                        </label>
                                                        <textarea class="form-control" id="admin_note_{{ $request->id }}" 
                                                            name="admin_note" rows="4" required minlength="20" 
                                                            placeholder="Vui lòng nêu rõ lý do từ chối (tối thiểu 20 ký tự)..."></textarea>
                                                        <small class="form-text text-muted">Người dùng sẽ thấy lý do này</small>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                                                    <button type="submit" class="btn btn-danger">
                                                        <i class="bi bi-x-circle-fill me-1"></i>Từ Chối
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $requests->appends(request()->query())->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-inbox fs-1 text-muted"></i>
                    <p class="text-muted mt-3">Không có yêu cầu nào</p>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Image Modal -->
<div class="modal fade" id="imageModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ảnh CCCD</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img id="modalImage" src="" class="img-fluid" alt="CCCD">
            </div>
        </div>
    </div>
</div>

<script>
function showImageModal(imageUrl) {
    document.getElementById('modalImage').src = imageUrl;
    const imageModal = new bootstrap.Modal(document.getElementById('imageModal'));
    imageModal.show();
}
</script>
@endsection
