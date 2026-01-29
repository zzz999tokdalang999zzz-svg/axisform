@extends('layouts.app')

@section('title', 'Đăng Ký Trở Thành Đối Tác')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <!-- Header -->
            <div class="card shadow-sm mb-4">
                <div class="card-body text-center py-4">
                    <h2 class="mb-3">🚀 Đăng Ký Trở Thành Đối Tác</h2>
                    <p class="text-muted mb-0">Điền thông tin bên dưới để gửi yêu cầu phân quyền. Admin sẽ xem xét trong vòng 48h.</p>
                </div>
            </div>

            <!-- Eligibility Check -->
            @if(!auth()->user()->canRequestRole())
                <div class="alert alert-warning border-warning" role="alert">
                    <h5 class="alert-heading"><i class="bi bi-exclamation-triangle-fill me-2"></i>Lưu ý</h5>
                    <p class="mb-0">{{ auth()->user()->getRoleRequestBlockReason() }}</p>
                    <small class="text-muted d-block mt-2">Bạn vẫn có thể xem form bên dưới nhưng không thể gửi yêu cầu.</small>
                </div>
            @endif
            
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

            <!-- Requirements Box -->
            <div class="card shadow-sm mb-4 border-info">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="bi bi-info-circle-fill me-2"></i>Yêu Cầu Hệ Thống</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <ul class="list-unstyled mb-0">
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Tài khoản từ 3 ngày trở lên</li>
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Đã xác thực email</li>
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Chưa bị từ chối quá 3 lần</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <ul class="list-unstyled mb-0">
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Không có yêu cầu đang chờ duyệt</li>
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Đã qua 7 ngày kể từ lần gửi trước</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Form -->
            <form action="{{ route('role-request.store') }}" method="POST" enctype="multipart/form-data" id="roleRequestForm">
                    @csrf

                    <!-- Role Selection -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-warning text-dark">
                            <h5 class="mb-0">💼 Đăng Ký Trở Thành Cộng Tác Viên (Affiliate)</h5>
                        </div>
                        <div class="card-body">
                            <input type="hidden" name="requested_role" value="affiliate">
                            
                            <div class="alert alert-info">
                                <h6 class="alert-heading"><i class="bi bi-info-circle-fill me-2"></i>Quyền lợi Affiliate:</h6>
                                <ul class="mb-0">
                                    <li>✅ Nhận link giới thiệu riêng</li>
                                    <li>✅ Hoa hồng <strong>5-10%</strong> cho mỗi đơn hàng thành công</li>
                                    <li>✅ Theo dõi thống kê click & doanh số</li>
                                    <li>✅ Rút tiền hàng tháng</li>
                                    <li>✅ Không cần vốn, không cần kho hàng</li>
                                </ul>
                            </div>
                            
                            <p class="text-muted mb-0">
                                <i class="bi bi-lightbulb-fill text-warning me-2"></i>
                                <strong>Phù hợp với:</strong> Influencer, Blogger, Youtuber, hoặc bất kỳ ai có khả năng giới thiệu khách hàng
                            </p>
                        </div>
                    </div>

                    <!-- Personal Info -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">2. Thông Tin Cá Nhân</h5>
                        </div>
                        <div class="card-body">
                            <!-- Reason -->
                            <div class="mb-3">
                                <label for="reason" class="form-label fw-bold">Lý do đăng ký <span class="text-danger">*</span></label>
                                <textarea class="form-control @error('reason') is-invalid @enderror" id="reason" name="reason" rows="5" 
                                    placeholder="Vui lòng mô tả chi tiết lý do, kinh nghiệm, mục tiêu kinh doanh... (Tối thiểu 100 ký tự)" 
                                    required minlength="100" maxlength="1000">{{ old('reason') }}</textarea>
                                <div class="form-text">
                                    <span id="charCount">0</span>/1000 ký tự (tối thiểu 100)
                                </div>
                                @error('reason')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Business Info (Optional) -->
                            <div class="mb-3">
                                <label for="business_info" class="form-label fw-bold">Thông tin doanh nghiệp/cửa hàng <small class="text-muted">(Tùy chọn)</small></label>
                                <textarea class="form-control" id="business_info" name="business_info" rows="3" 
                                    placeholder="Tên shop, lĩnh vực, website, fanpage...">{{ old('business_info') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Identity Verification -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">3. Xác Thực Danh Tính</h5>
                        </div>
                        <div class="card-body">
                            <!-- ID Card Number -->
                            <div class="mb-3">
                                <label for="id_card_number" class="form-label fw-bold">Số CMND/CCCD <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('id_card_number') is-invalid @enderror" 
                                    id="id_card_number" name="id_card_number" value="{{ old('id_card_number') }}" 
                                    placeholder="012345678901" required maxlength="20">
                                @error('id_card_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- ID Card Photos -->
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="id_card_front" class="form-label fw-bold">Ảnh mặt trước CCCD <span class="text-danger">*</span></label>
                                    <input type="file" class="form-control @error('id_card_front') is-invalid @enderror" 
                                        id="id_card_front" name="id_card_front" accept="image/*" required>
                                    <small class="form-text text-muted">Tối đa 5MB, định dạng: JPG, PNG</small>
                                    <div id="preview_front" class="mt-2"></div>
                                    @error('id_card_front')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="id_card_back" class="form-label fw-bold">Ảnh mặt sau CCCD <span class="text-danger">*</span></label>
                                    <input type="file" class="form-control @error('id_card_back') is-invalid @enderror" 
                                        id="id_card_back" name="id_card_back" accept="image/*" required>
                                    <small class="form-text text-muted">Tối đa 5MB, định dạng: JPG, PNG</small>
                                    <div id="preview_back" class="mt-2"></div>
                                    @error('id_card_back')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Phone Verification -->
                            <div class="mb-3">
                                <label for="phone_verified" class="form-label fw-bold">Số điện thoại xác thực <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="tel" class="form-control @error('phone_verified') is-invalid @enderror" 
                                        id="phone_verified" name="phone_verified" value="{{ old('phone_verified') }}" 
                                        placeholder="0912345678" required pattern="[0-9]{10,11}">
                                    <button type="button" class="btn btn-outline-primary" id="sendOtpBtn">
                                        <i class="bi bi-send me-1"></i>Gửi OTP
                                    </button>
                                </div>
                                <small class="form-text text-muted">Chúng tôi sẽ gửi mã OTP để xác thực số điện thoại</small>
                                @error('phone_verified')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Terms -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-body">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="agree_terms" name="agree_terms" required>
                                <label class="form-check-label" for="agree_terms">
                                    Tôi đồng ý với <a href="#" target="_blank">Điều khoản Affiliate</a> và <a href="#" target="_blank">Chính sách hoa hồng</a> <span class="text-danger">*</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Submit -->
                    <div class="d-grid gap-2 mb-5">
                        <button type="submit" class="btn btn-primary btn-lg" id="submitBtn"
                            @if(!auth()->user()->canRequestRole()) disabled @endif>
                            <i class="bi bi-send-fill me-2"></i>Gửi Yêu Cầu
                        </button>
                        @if(!auth()->user()->canRequestRole())
                            <small class="text-danger text-center">
                                <i class="bi bi-exclamation-circle me-1"></i>
                                Nút gửi yêu cầu bị khóa. Vui lòng đọc lý do ở phía trên.
                            </small>
                        @endif
                        <a href="{{ route('profile.show') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-2"></i>Quay lại
                        </a>
                    </div>
                </form>
        </div>
    </div>
</div>

<!-- JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('roleRequestForm');
    const reasonTextarea = document.getElementById('reason');
    const charCountSpan = document.getElementById('charCount');
    
    // Character counter
    if (reasonTextarea) {
        // Initialize counter with old value
        charCountSpan.textContent = reasonTextarea.value.length;
        
        reasonTextarea.addEventListener('input', function() {
            charCountSpan.textContent = this.value.length;
            if (this.value.length < 100) {
                charCountSpan.classList.add('text-danger');
            } else {
                charCountSpan.classList.remove('text-danger');
            }
        });
    }
    
    // Image preview
    function previewImage(input, previewId) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById(previewId);
                preview.innerHTML = `<img src="${e.target.result}" class="img-thumbnail mt-2" style="max-width: 200px;">`;
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
    
    document.getElementById('id_card_front')?.addEventListener('change', function() {
        previewImage(this, 'preview_front');
    });
    
    document.getElementById('id_card_back')?.addEventListener('change', function() {
        previewImage(this, 'preview_back');
    });
    
    // OTP button (placeholder - implement real OTP later)
    document.getElementById('sendOtpBtn')?.addEventListener('click', function() {
        const phone = document.getElementById('phone_verified').value;
        if (phone.length < 10) {
            alert('Vui lòng nhập số điện thoại hợp lệ');
            return;
        }
        alert('Chức năng OTP đang được phát triển. Tạm thời bỏ qua bước này.');
    });
    
    // Form submission
    form?.addEventListener('submit', function(e) {
        const agreeCheckbox = document.getElementById('agree_terms');
        if (!agreeCheckbox.checked) {
            e.preventDefault();
            alert('Vui lòng đồng ý với điều khoản dịch vụ');
            return false;
        }
    });
});
</script>
@endsection
