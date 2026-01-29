@extends('layouts.app')

@section('title', 'Thêm Nhân Viên Mới')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Quick Navigation -->
            <div class="mb-3">
                <a href="{{ route('admin.staff.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>Quay lại danh sách
                </a>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm ms-2">
                    <i class="bi bi-house-fill me-1"></i>Dashboard
                </a>
            </div>

            <!-- Header -->
            <div class="card shadow-sm mb-4" style="border-left: 5px solid #667eea;">
                <div class="card-body">
                    <h3 class="mb-0"><i class="bi bi-person-plus-fill me-2 text-primary"></i>Thêm Nhân Viên Mới</h3>
                    <small class="text-muted">Tạo tài khoản Admin, Manager hoặc Staff để quản lý cửa hàng</small>
                </div>
            </div>

            <!-- Errors - STYLED BETTER -->
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" style="border-left: 5px solid #dc3545;">
                    <h5 class="alert-heading"><i class="bi bi-exclamation-triangle-fill me-2"></i>Có lỗi xảy ra!</h5>
                    <p class="mb-2">Vui lòng kiểm tra lại các trường sau:</p>
                    <hr>
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li><strong>{{ $error }}</strong></li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" style="border-left: 5px solid #dc3545;">
                    <h5 class="alert-heading"><i class="bi bi-x-circle-fill me-2"></i>Lỗi!</h5>
                    <p class="mb-0">{{ session('error') }}</p>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Form -->
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('admin.staff.store') }}" method="POST" id="staffCreateForm">
                        @csrf

                        <!-- Role Selection -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">
                                <i class="bi bi-shield-fill-check me-2"></i>Chọn quyền<span class="text-danger">*</span>
                            </label>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <div class="form-check form-check-inline p-3 border rounded w-100" style="background: #dc3545; color: white;">
                                        <input class="form-check-input" type="radio" name="role" id="roleAdmin" value="admin" required>
                                        <label class="form-check-label w-100" for="roleAdmin">
                                            <strong>🔐 ADMIN</strong>
                                            <small class="d-block">Toàn quyền</small>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-check form-check-inline p-3 border rounded w-100" style="background: #0dcaf0; color: white;">
                                        <input class="form-check-input" type="radio" name="role" id="roleManager" value="manager" required>
                                        <label class="form-check-label w-100" for="roleManager">
                                            <strong>🎯 MANAGER</strong>
                                            <small class="d-block">Quản lý sản phẩm, đơn hàng</small>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-check form-check-inline p-3 border rounded w-100" style="background: #ffc107; color: black;">
                                        <input class="form-check-input" type="radio" name="role" id="roleStaff" value="staff" required checked>
                                        <label class="form-check-label w-100" for="roleStaff">
                                            <strong>👔 STAFF</strong>
                                            <small class="d-block">Xử lý đơn hàng</small>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            @error('role')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr class="my-4">

                        <!-- Personal Information -->
                        <h5 class="mb-3"><i class="bi bi-person-vcard me-2"></i>Thông tin cá nhân</h5>

                        <!-- Full Name -->
                        <div class="mb-3">
                            <label for="full_name" class="form-label">Họ và Tên<span class="text-danger">*</span></label>
                            <input type="text" 
                                   class="form-control @error('full_name') is-invalid @enderror" 
                                   id="full_name" 
                                   name="full_name" 
                                   value="{{ old('full_name') }}" 
                                   required>
                            @error('full_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                            <label for="email" class="form-label">Email<span class="text-danger">*</span></label>
                            <input type="email" 
                                   class="form-control @error('email') is-invalid @enderror" 
                                   id="email" 
                                   name="email" 
                                   value="{{ old('email') }}" 
                                   required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Phone -->
                        <div class="mb-3">
                            <label for="phone_number" class="form-label">Số Điện Thoại<span class="text-danger">*</span></label>
                            <input type="tel" 
                                   class="form-control @error('phone_number') is-invalid @enderror" 
                                   id="phone_number" 
                                   name="phone_number" 
                                   value="{{ old('phone_number') }}" 
                                   placeholder="0912345678"
                                   required>
                            @error('phone_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr class="my-4">

                        <!-- Security -->
                        <h5 class="mb-3"><i class="bi bi-lock-fill me-2"></i>Bảo mật</h5>

                        <!-- Password -->
                        <div class="mb-3">
                            <label for="password" class="form-label">Mật khẩu<span class="text-danger">*</span></label>
                            <input type="password" 
                                   class="form-control @error('password') is-invalid @enderror" 
                                   id="password" 
                                   name="password" 
                                   required 
                                   minlength="6">
                            <small class="form-text text-muted">Tối thiểu 6 ký tự</small>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Confirm Password -->
                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label">Xác nhận mật khẩu<span class="text-danger">*</span></label>
                            <input type="password" 
                                   class="form-control" 
                                   id="password_confirmation" 
                                   name="password_confirmation" 
                                   required 
                                   minlength="6">
                        </div>

                        <!-- Buttons -->
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('admin.staff.index') }}" class="btn btn-secondary me-md-2">
                                <i class="bi bi-x-circle me-1"></i>Hủy
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-1"></i>Tạo Tài Khoản
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Info Box -->
            <div class="card bg-light mt-4">
                <div class="card-body">
                    <h6 class="fw-bold"><i class="bi bi-info-circle me-2"></i>Lưu ý:</h6>
                    <ul class="mb-0 small">
                        <li><strong>Admin:</strong> Toàn quyền hệ thống - tạo/sửa/xóa nhân viên, quản lý toàn bộ</li>
                        <li><strong>Manager:</strong> Quản lý sản phẩm, đơn hàng, xem báo cáo</li>
                        <li><strong>Staff:</strong> Chỉ xử lý đơn hàng, không thay đổi sản phẩm</li>
                        <li>Email và số điện thoại phải duy nhất trong hệ thống</li>
                        <li>Mật khẩu tối thiểu 6 ký tự</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.form-check-input:checked {
    background-color: #198754;
    border-color: #198754;
}
.form-check-input {
    margin-right: 10px;
}
</style>

<script>
// Client-side validation để feedback ngay lập tức
document.getElementById('staffCreateForm').addEventListener('submit', function(e) {
    let isValid = true;
    const errors = [];
    
    // Check Full Name
    const fullName = document.getElementById('full_name').value.trim();
    if (fullName.length < 3) {
        errors.push('Họ tên phải có ít nhất 3 ký tự');
        isValid = false;
    }
    
    // Check Email
    const email = document.getElementById('email').value.trim();
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        errors.push('Email không hợp lệ');
        isValid = false;
    }
    
    // Check Phone
    const phone = document.getElementById('phone_number').value.trim();
    if (phone.length < 10 || phone.length > 11) {
        errors.push('Số điện thoại phải có 10-11 chữ số');
        isValid = false;
    }
    
    // Check Password
    const password = document.getElementById('password').value;
    const passwordConfirm = document.getElementById('password_confirmation').value;
    
    if (password.length < 6) {
        errors.push('Mật khẩu phải có ít nhất 6 ký tự');
        isValid = false;
    }
    
    if (password !== passwordConfirm) {
        errors.push('Mật khẩu xác nhận không khớp');
        isValid = false;
    }
    
    // Show errors if any
    if (!isValid) {
        e.preventDefault();
        
        // Remove old error boxes
        const oldErrorBox = document.querySelector('.client-side-error');
        if (oldErrorBox) oldErrorBox.remove();
        
        // Create new error box
        const errorBox = document.createElement('div');
        errorBox.className = 'alert alert-danger alert-dismissible fade show shadow-sm client-side-error';
        errorBox.style.borderLeft = '5px solid #dc3545';
        errorBox.innerHTML = `
            <h5 class="alert-heading"><i class="bi bi-exclamation-triangle-fill me-2"></i>Vui lòng kiểm tra lại!</h5>
            <hr>
            <ul class="mb-0">
                ${errors.map(err => `<li><strong>${err}</strong></li>`).join('')}
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        // Insert before form card
        const formCard = document.querySelector('.card.shadow-sm:not(:first-child)');
        formCard.parentElement.insertBefore(errorBox, formCard);
        
        // Scroll to error
        errorBox.scrollIntoView({ behavior: 'smooth', block: 'start' });
        
        return false;
    }
});

// Real-time password match validation
document.getElementById('password_confirmation').addEventListener('input', function() {
    const password = document.getElementById('password').value;
    const confirmPassword = this.value;
    
    if (confirmPassword && password !== confirmPassword) {
        this.classList.add('is-invalid');
        this.setCustomValidity('Mật khẩu không khớp');
    } else {
        this.classList.remove('is-invalid');
        this.setCustomValidity('');
    }
});
</script>
@endsection
