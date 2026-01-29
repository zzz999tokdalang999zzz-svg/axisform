@extends('layouts.main')

@section('title', 'Hồ sơ của tôi')

@section('content')
<div class="profile-page">
    <div class="profile-container">
        <!-- Sidebar -->
        <aside class="profile-sidebar">
            <div class="profile-user-card">
                <div class="profile-avatar-large">
                    @if($user->avatar)
                        <img src="{{ $user->avatar }}" alt="{{ $user->full_name }}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                    @else
                        {{ strtoupper(substr($user->full_name, 0, 1)) }}
                    @endif
                </div>
                <h3 class="profile-user-name">{{ $user->full_name }}</h3>
                <p class="profile-user-email">{{ $user->email }}</p>
            </div>

            <nav class="profile-nav">
                <a href="#info" class="profile-nav-item active" data-section="info">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                    <span>Thông tin cá nhân</span>
                </a>
                <a href="#password" class="profile-nav-item" data-section="password">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                    </svg>
                    <span>Đổi mật khẩu</span>
                </a>
                <a href="#orders" class="profile-nav-item" data-section="orders">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="9" cy="21" r="1" fill="currentColor"/>
                        <circle cx="20" cy="21" r="1" fill="currentColor"/>
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                    </svg>
                    <span>Đơn hàng của tôi</span>
                </a>
            </nav>

            <div class="profile-logout">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="logout-btn">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                            <polyline points="16 17 21 12 16 7"></polyline>
                            <line x1="21" y1="12" x2="9" y2="12"></line>
                        </svg>
                        <span>Đăng xuất</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="profile-main">
            <!-- Alert Box -->
            <div id="alertBox" class="profile-alert"></div>

            <!-- Thông tin cá nhân Section -->
            <div class="profile-section active" id="info-section">
                <div class="section-header">
                    <h2>Thông tin cá nhân</h2>
                    <p>Cập nhật thông tin để chúng tôi phục vụ bạn tốt hơn</p>
                </div>

                <form id="profileForm" class="profile-form">
                    @csrf
                    <div class="form-row">
                        <div class="form-group">
                            <label for="full_name">Họ và tên <span class="required">*</span></label>
                            <input type="text" id="full_name" name="full_name" value="{{ $user->full_name }}" required>
                            <span class="error-msg" id="full_nameError"></span>
                        </div>

                        <div class="form-group">
                            <label for="phone_number">Số điện thoại <span class="required">*</span></label>
                            <input type="tel" id="phone_number" name="phone_number" value="{{ $user->phone_number }}" required>
                            <span class="error-msg" id="phone_numberError"></span>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="email">Email <span class="required">*</span></label>
                            <input type="email" id="email" name="email" value="{{ $user->email }}" required>
                            <span class="error-msg" id="emailError"></span>
                        </div>

                        <div class="form-group">
                            <label for="gender">Giới tính</label>
                            <select id="gender" name="gender">
                                <option value="">Chọn giới tính</option>
                                <option value="male" {{ $user->gender == 'male' ? 'selected' : '' }}>Nam</option>
                                <option value="female" {{ $user->gender == 'female' ? 'selected' : '' }}>Nữ</option>
                                <option value="other" {{ $user->gender == 'other' ? 'selected' : '' }}>Khác</option>
                            </select>
                            <span class="error-msg" id="genderError"></span>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="birth_date">Ngày sinh</label>
                            <input type="date" id="birth_date" name="birth_date" value="{{ $user->birth_date ? $user->birth_date->format('Y-m-d') : '' }}">
                            <span class="error-msg" id="birth_dateError"></span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="address">Địa chỉ</label>
                        <textarea id="address" name="address" rows="3" placeholder="Số nhà, đường, phường/xã, quận/huyện, tỉnh/thành phố">{{ $user->address }}</textarea>
                        <span class="error-msg" id="addressError"></span>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary" id="saveBtn">
                            <span class="btn-text">Lưu thay đổi</span>
                            <span class="btn-loading" style="display: none;">
                                <svg class="spinner" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M21 12a9 9 0 1 1-6.219-8.56"></path>
                                </svg>
                                Đang xử lý...
                            </span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Đổi mật khẩu Section -->
            <div class="profile-section" id="password-section">
                <div class="section-header">
                    <h2>Đổi mật khẩu</h2>
                    <p>Đảm bảo tài khoản của bạn an toàn</p>
                </div>

                <form id="passwordForm" class="profile-form">
                    @csrf
                    <div class="password-note">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="16" x2="12" y2="12"></line>
                            <line x1="12" y1="8" x2="12.01" y2="8"></line>
                        </svg>
                        <span>Mật khẩu phải có ít nhất 6 ký tự và nên bao gồm chữ hoa, chữ thường, số và ký tự đặc biệt</span>
                    </div>

                    <div class="form-group">
                        <label for="current_password">Mật khẩu hiện tại <span class="required">*</span></label>
                        <input type="password" id="current_password" name="current_password" placeholder="Nhập mật khẩu hiện tại" required>
                        <span class="error-msg" id="current_passwordError"></span>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="new_password">Mật khẩu mới <span class="required">*</span></label>
                            <input type="password" id="new_password" name="new_password" placeholder="Ít nhất 6 ký tự" required>
                            <span class="error-msg" id="new_passwordError"></span>
                        </div>

                        <div class="form-group">
                            <label for="new_password_confirmation">Xác nhận mật khẩu <span class="required">*</span></label>
                            <input type="password" id="new_password_confirmation" name="new_password_confirmation" placeholder="Nhập lại mật khẩu mới" required>
                            <span class="error-msg" id="new_password_confirmationError"></span>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary" id="passwordBtn">
                            <span class="btn-text">Đổi mật khẩu</span>
                            <span class="btn-loading" style="display: none;">
                                <svg class="spinner" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M21 12a9 9 0 1 1-6.219-8.56"></path>
                                </svg>
                                Đang xử lý...
                            </span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Đơn hàng Section -->
            <div class="profile-section" id="orders-section">
                <div class="section-header">
                    <h2>Đơn hàng của tôi</h2>
                    <p>Theo dõi và quản lý đơn hàng của bạn</p>
                </div>

                <div class="orders-empty">
                    <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <circle cx="9" cy="21" r="1"></circle>
                        <circle cx="20" cy="21" r="1"></circle>
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                    </svg>
                    <h3>Chưa có đơn hàng nào</h3>
                    <p>Bạn chưa thực hiện đơn hàng nào. Hãy khám phá sản phẩm của chúng tôi!</p>
                    <a href="{{ route('products.index') }}" class="btn btn-primary">Mua sắm ngay</a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.profile-page {
    padding-top: 20px;
    padding-bottom: 60px;
    background: #f8f9fa;
    min-height: calc(100vh - 80px);
}

.profile-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
    display: grid;
    grid-template-columns: 280px 1fr;
    gap: 30px;
}

/* Sidebar */
.profile-sidebar {
    background: white;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.08);
    height: fit-content;
    position: sticky;
    top: 90px;
}

.profile-user-card {
    text-align: center;
    padding-bottom: 20px;
    border-bottom: 1px solid #e9ecef;
    margin-bottom: 20px;
}

.profile-avatar-large {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    font-size: 32px;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 16px;
}

.profile-user-name {
    font-size: 18px;
    font-weight: 600;
    color: #1a202c;
    margin-bottom: 4px;
}

.profile-user-email {
    font-size: 14px;
    color: #718096;
}

.profile-nav {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.profile-nav-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 16px;
    border-radius: 10px;
    color: #4a5568;
    text-decoration: none;
    font-size: 15px;
    font-weight: 500;
    transition: all 0.3s;
}

.profile-nav-item:hover {
    background: #f7fafc;
    color: #667eea;
}

.profile-nav-item.active {
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
    color: #667eea;
}

.profile-nav-item svg {
    flex-shrink: 0;
}

.profile-logout {
    margin-top: 20px;
    padding-top: 20px;
    border-top: 1px solid #e9ecef;
}

.logout-btn {
    width: 100%;
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 16px;
    border: none;
    background: transparent;
    color: #e53e3e;
    font-size: 15px;
    font-weight: 500;
    border-radius: 10px;
    cursor: pointer;
    transition: all 0.3s;
}

.logout-btn:hover {
    background: #fff5f5;
}

/* Main Content */
.profile-main {
    background: white;
    border-radius: 16px;
    padding: 32px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.08);
}

.profile-alert {
    margin-bottom: 24px;
    padding: 14px 18px;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 500;
    display: none;
}

.profile-alert.show {
    display: block;
    animation: slideDown 0.3s ease;
}

.profile-alert.success {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.profile-alert.error {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

.profile-section {
    display: none;
}

.profile-section.active {
    display: block;
    animation: fadeIn 0.3s ease;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes slideDown {
    from { transform: translateY(-10px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}

.section-header {
    margin-bottom: 28px;
}

.section-header h2 {
    font-size: 24px;
    font-weight: 700;
    color: #1a202c;
    margin-bottom: 8px;
}

.section-header p {
    font-size: 14px;
    color: #718096;
}

/* Form Styles */
.profile-form {
    max-width: 800px;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-bottom: 20px;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 8px;
    margin-bottom: 20px;
}

.form-group label {
    font-size: 14px;
    font-weight: 600;
    color: #2d3748;
}

.required {
    color: #e53e3e;
}

.form-group input,
.form-group select,
.form-group textarea {
    padding: 12px 16px;
    border: 2px solid #e2e8f0;
    border-radius: 10px;
    font-size: 15px;
    color: #1a202c;
    background: #f8f9fa;
    transition: all 0.3s;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    outline: none;
    border-color: #667eea;
    background: white;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.form-group textarea {
    resize: vertical;
    font-family: inherit;
}

.error-msg {
    font-size: 13px;
    color: #e53e3e;
    display: none;
}

.error-msg:not(:empty) {
    display: block;
}

.password-note {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 16px;
    background: #fef3c7;
    border: 1px solid #fbbf24;
    border-radius: 10px;
    color: #92400e;
    font-size: 14px;
    margin-bottom: 24px;
}

.password-note svg {
    flex-shrink: 0;
    margin-top: 2px;
}

.form-actions {
    margin-top: 32px;
    display: flex;
    gap: 12px;
}

.btn {
    padding: 14px 28px;
    border: none;
    border-radius: 10px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
}

.btn-primary:active {
    transform: translateY(0);
}

.btn-primary:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.spinner {
    animation: spin 1s linear infinite;
}

@keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

/* Orders Empty State */
.orders-empty {
    text-align: center;
    padding: 60px 20px;
}

.orders-empty svg {
    color: #cbd5e0;
    margin-bottom: 20px;
}

.orders-empty h3 {
    font-size: 20px;
    font-weight: 600;
    color: #2d3748;
    margin-bottom: 8px;
}

.orders-empty p {
    font-size: 15px;
    color: #718096;
    margin-bottom: 24px;
}

/* Responsive */
@media (max-width: 968px) {
    .profile-container {
        grid-template-columns: 1fr;
    }

    .profile-sidebar {
        position: static;
    }

    .form-row {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 576px) {
    .profile-page {
        padding-top: 10px;
    }

    .profile-main {
        padding: 20px;
    }

    .section-header h2 {
        font-size: 20px;
    }
}
</style>

<script>
// Navigation switching
document.querySelectorAll('.profile-nav-item').forEach(item => {
    item.addEventListener('click', function(e) {
        e.preventDefault();
        
        // Remove active class from all nav items
        document.querySelectorAll('.profile-nav-item').forEach(nav => nav.classList.remove('active'));
        
        // Add active class to clicked item
        this.classList.add('active');
        
        // Hide all sections
        document.querySelectorAll('.profile-section').forEach(section => section.classList.remove('active'));
        
        // Show target section
        const sectionId = this.getAttribute('data-section') + '-section';
        document.getElementById(sectionId).classList.add('active');
        
        // Scroll to top
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
});

// Profile form submission
document.getElementById('profileForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    // Clear errors
    document.querySelectorAll('.error-msg').forEach(el => el.textContent = '');
    
    const alertBox = document.getElementById('alertBox');
    alertBox.className = 'profile-alert';
    
    const btn = document.getElementById('saveBtn');
    const btnText = btn.querySelector('.btn-text');
    const btnLoading = btn.querySelector('.btn-loading');
    
    btnText.style.display = 'none';
    btnLoading.style.display = 'flex';
    btn.disabled = true;

    const formData = new FormData(this);
    formData.append('_method', 'PUT');
    
    try {
        const response = await fetch('{{ route('profile.update') }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            },
            body: formData
        });

        const data = await response.json();

        if (data.success) {
            alertBox.className = 'profile-alert success show';
            alertBox.textContent = '✓ ' + data.message;
            window.scrollTo({ top: 0, behavior: 'smooth' });
            
            // Update sidebar user info
            if (data.user) {
                document.querySelector('.profile-user-name').textContent = data.user.full_name;
                document.querySelector('.profile-user-email').textContent = data.user.email;
                document.querySelector('.profile-avatar-large').textContent = data.user.full_name.charAt(0).toUpperCase();
            }
        } else {
            if (data.errors) {
                Object.keys(data.errors).forEach(key => {
                    const errorElement = document.getElementById(key + 'Error');
                    if (errorElement) {
                        errorElement.textContent = data.errors[key][0];
                    }
                });
            }
            alertBox.className = 'profile-alert error show';
            alertBox.textContent = '✗ ' + (data.message || 'Vui lòng kiểm tra lại thông tin!');
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    } catch (error) {
        alertBox.className = 'profile-alert error show';
        alertBox.textContent = '✗ Có lỗi xảy ra. Vui lòng thử lại!';
        window.scrollTo({ top: 0, behavior: 'smooth' });
    } finally {
        btnText.style.display = 'inline';
        btnLoading.style.display = 'none';
        btn.disabled = false;
    }
});

// Password form submission
document.getElementById('passwordForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    // Clear errors
    document.querySelectorAll('.error-msg').forEach(el => el.textContent = '');
    
    const alertBox = document.getElementById('alertBox');
    alertBox.className = 'profile-alert';
    
    const btn = document.getElementById('passwordBtn');
    const btnText = btn.querySelector('.btn-text');
    const btnLoading = btn.querySelector('.btn-loading');
    
    btnText.style.display = 'none';
    btnLoading.style.display = 'flex';
    btn.disabled = true;

    const formData = new FormData(this);
    formData.append('_method', 'PUT');
    
    try {
        const response = await fetch('{{ route('profile.update') }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            },
            body: formData
        });

        const data = await response.json();

        if (data.success) {
            alertBox.className = 'profile-alert success show';
            alertBox.textContent = '✓ ' + data.message;
            window.scrollTo({ top: 0, behavior: 'smooth' });
            
            // Clear password fields
            this.reset();
        } else {
            if (data.errors) {
                Object.keys(data.errors).forEach(key => {
                    const errorElement = document.getElementById(key + 'Error');
                    if (errorElement) {
                        errorElement.textContent = data.errors[key][0];
                    }
                });
            }
            alertBox.className = 'profile-alert error show';
            alertBox.textContent = '✗ ' + (data.message || 'Vui lòng kiểm tra lại thông tin!');
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    } catch (error) {
        alertBox.className = 'profile-alert error show';
        alertBox.textContent = '✗ Có lỗi xảy ra. Vui lòng thử lại!';
        window.scrollTo({ top: 0, behavior: 'smooth' });
    } finally {
        btnText.style.display = 'inline';
        btnLoading.style.display = 'none';
        btn.disabled = false;
    }
});

// Clear error when user types
document.querySelectorAll('input, select, textarea').forEach(input => {
    input.addEventListener('input', function() {
        const errorElement = document.getElementById(this.name + 'Error');
        if (errorElement) {
            errorElement.textContent = '';
        }
    });
});
</script>
@endsection
