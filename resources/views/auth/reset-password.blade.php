@extends('layouts.main')

@section('title', 'Đặt lại mật khẩu - Axis & Form')

@section('content')
<div class="reset-password-container">
    <div class="reset-password-card">
        <!-- Icon -->
        <div class="reset-password-icon">
            <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
            </svg>
        </div>

        <h1 class="reset-password-title">Đặt lại mật khẩu</h1>
        <p class="reset-password-subtitle">Nhập mật khẩu mới của bạn</p>

        <!-- Message Box -->
        <div id="resetPasswordMessageBox" class="reset-password-message-box"></div>

        <!-- Reset Password Form -->
        <form id="resetPasswordForm" class="reset-password-form" autocomplete="off">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <input type="hidden" name="email" value="{{ $email }}">
            
            <!-- Email Display -->
            <div class="reset-form-group">
                <label>Email</label>
                <div class="reset-email-display">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                        <polyline points="22,6 12,13 2,6"></polyline>
                    </svg>
                    {{ $email }}
                </div>
            </div>

            <!-- Password Field -->
            <div class="reset-form-group">
                <label for="resetPassword">Mật khẩu mới</label>
                <div class="reset-input-wrapper">
                    <svg class="reset-input-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                    </svg>
                    <input 
                        type="password" 
                        id="resetPassword" 
                        name="password" 
                        placeholder="Nhập mật khẩu mới"
                        autocomplete="new-password"
                        required
                        minlength="6"
                    >
                    <button type="button" class="reset-password-toggle" onclick="toggleResetPassword('resetPassword')">
                        <svg class="reset-eye-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                    </button>
                </div>
                <span class="reset-error-message" id="passwordError"></span>
            </div>

            <!-- Confirm Password Field -->
            <div class="reset-form-group">
                <label for="resetPasswordConfirmation">Xác nhận mật khẩu</label>
                <div class="reset-input-wrapper">
                    <svg class="reset-input-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                    </svg>
                    <input 
                        type="password" 
                        id="resetPasswordConfirmation" 
                        name="password_confirmation" 
                        placeholder="Nhập lại mật khẩu mới"
                        autocomplete="new-password"
                        required
                        minlength="6"
                    >
                    <button type="button" class="reset-password-toggle" onclick="toggleResetPassword('resetPasswordConfirmation')">
                        <svg class="reset-eye-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                    </button>
                </div>
                <span class="reset-error-message" id="passwordConfirmationError"></span>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="reset-submit-btn" id="resetPasswordBtn">
                <span class="reset-btn-text">Đặt lại mật khẩu</span>
                <span class="reset-btn-loading" style="display: none;">
                    <svg class="reset-spinner" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 12a9 9 0 1 1-6.219-8.56"></path>
                    </svg>
                    Đang xử lý...
                </span>
            </button>

            <!-- Back to Home -->
            <div class="reset-back-link">
                <a href="{{ url('/') }}">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M19 12H5M12 19l-7-7 7-7"/>
                    </svg>
                    Quay lại trang chủ
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* Remove main content padding */
    .main-content {
        padding: 0 !important;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 100vh;
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    }

    .reset-password-container {
        width: 100%;
        max-width: 480px;
        padding: 20px;
    }

    .reset-password-card {
        background: white;
        border-radius: 24px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
        padding: 50px 40px 40px;
    }

    .reset-password-icon {
        text-align: center;
        margin-bottom: 24px;
    }

    .reset-password-icon svg {
        color: #5dade2;
    }

    .reset-password-title {
        font-size: 28px;
        font-weight: 700;
        color: #1a1a1a;
        text-align: center;
        margin-bottom: 8px;
    }

    .reset-password-subtitle {
        font-size: 15px;
        color: #666;
        text-align: center;
        margin-bottom: 32px;
    }

    /* Message Box */
    .reset-password-message-box {
        margin-bottom: 20px;
        min-height: 0;
    }

    .reset-password-message-box .alert {
        padding: 14px 16px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 500;
        animation: slideDown 0.3s ease;
    }

    @keyframes slideDown {
        from {
            transform: translateY(-10px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    .reset-password-message-box .alert-success {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }

    .reset-password-message-box .alert-danger {
        background: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }

    /* Form */
    .reset-password-form {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .reset-form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .reset-form-group label {
        font-size: 15px;
        font-weight: 600;
        color: #1a1a1a;
    }

    .reset-email-display {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 16px;
        background: #f8f9fa;
        border: 2px solid #e5e5e5;
        border-radius: 12px;
        color: #666;
        font-size: 15px;
    }

    .reset-email-display svg {
        color: #999;
        flex-shrink: 0;
    }

    .reset-input-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }

    .reset-input-icon {
        position: absolute;
        left: 16px;
        color: #999;
        pointer-events: none;
    }

    .reset-input-wrapper input {
        width: 100%;
        padding: 14px 48px 14px 48px;
        border: 2px solid #e5e5e5;
        border-radius: 12px;
        font-size: 15px;
        color: #1a1a1a;
        transition: all 0.3s;
        background: #f8f9fa;
    }

    .reset-input-wrapper input:focus {
        outline: none;
        border-color: #5dade2;
        background: white;
        box-shadow: 0 0 0 4px rgba(93, 173, 226, 0.1);
    }

    .reset-input-wrapper input::placeholder {
        color: #999;
    }

    .reset-password-toggle {
        position: absolute;
        right: 16px;
        background: none;
        border: none;
        cursor: pointer;
        padding: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #999;
        transition: color 0.3s;
    }

    .reset-password-toggle:hover {
        color: #666;
    }

    .reset-error-message {
        font-size: 13px;
        color: #e74c3c;
        margin-top: -4px;
    }

    /* Submit Button */
    .reset-submit-btn {
        width: 100%;
        padding: 16px;
        background: #5dade2;
        color: white;
        border: none;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        margin-top: 8px;
    }

    .reset-submit-btn:hover {
        background: #3498db;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(93, 173, 226, 0.3);
    }

    .reset-submit-btn:active {
        transform: translateY(0);
    }

    .reset-submit-btn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }

    .reset-btn-loading {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .reset-spinner {
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    /* Back Link */
    .reset-back-link {
        text-align: center;
        margin-top: 16px;
    }

    .reset-back-link a {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 14px;
        color: #666;
        text-decoration: none;
        font-weight: 500;
        transition: color 0.3s;
    }

    .reset-back-link a:hover {
        color: #5dade2;
    }

    /* Responsive */
    @media (max-width: 576px) {
        .reset-password-card {
            padding: 40px 24px 24px;
        }

        .reset-password-title {
            font-size: 24px;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    // Toggle password visibility
    function toggleResetPassword(inputId) {
        const passwordInput = document.getElementById(inputId);
        const type = passwordInput.type === 'password' ? 'text' : 'password';
        passwordInput.type = type;
    }

    // Form submission
    document.getElementById('resetPasswordForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        // Clear previous errors
        document.querySelectorAll('.reset-error-message').forEach(el => el.textContent = '');
        document.getElementById('resetPasswordMessageBox').innerHTML = '';
        
        const btn = document.getElementById('resetPasswordBtn');
        const btnText = btn.querySelector('.reset-btn-text');
        const btnLoading = btn.querySelector('.reset-btn-loading');
        
        btnText.style.display = 'none';
        btnLoading.style.display = 'flex';
        btn.disabled = true;

        const formData = new FormData(this);
        
        try {
            const response = await fetch('{{ route('password.update') }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
                body: formData
            });

            const data = await response.json();

            if (data.success) {
                // Show success message
                document.getElementById('resetPasswordMessageBox').innerHTML = `
                    <div class="alert alert-success">
                        ✓ ${data.message}
                    </div>
                `;
                
                // Clear form
                document.getElementById('resetPasswordForm').reset();
                
                // Redirect after 2 seconds
                setTimeout(() => {
                    window.location.href = data.redirect;
                }, 2000);
            } else {
                // Show field errors
                if (data.errors) {
                    Object.keys(data.errors).forEach(key => {
                        const errorElement = document.getElementById(key + 'Error');
                        if (errorElement) {
                            errorElement.textContent = data.errors[key][0];
                        }
                    });
                }
                
                // Show general error message
                if (data.message) {
                    document.getElementById('resetPasswordMessageBox').innerHTML = `
                        <div class="alert alert-danger">
                            ✗ ${data.message}
                        </div>
                    `;
                }
                
                btnText.style.display = 'inline';
                btnLoading.style.display = 'none';
                btn.disabled = false;
            }
        } catch (error) {
            console.error('Reset password error:', error);
            document.getElementById('resetPasswordMessageBox').innerHTML = `
                <div class="alert alert-danger">
                    ✗ Có lỗi xảy ra. Vui lòng thử lại!
                </div>
            `;
            
            btnText.style.display = 'inline';
            btnLoading.style.display = 'none';
            btn.disabled = false;
        }
    });
</script>
@endpush
