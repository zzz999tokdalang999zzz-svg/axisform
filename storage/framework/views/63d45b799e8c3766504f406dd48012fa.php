<!-- Forgot Password Modal Component -->
<div class="forgot-password-modal-overlay" id="forgotPasswordModal" style="display: none;">
    <div class="forgot-password-modal-container">
        <button class="modal-close-btn" onclick="closeForgotPasswordModal()">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </button>

        <div class="forgot-password-modal-content">
            <!-- Icon -->
            <div class="forgot-password-icon">
                <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <circle cx="12" cy="12" r="10"></circle>
                    <path d="M12 8v4"></path>
                    <path d="M12 16h.01"></path>
                </svg>
            </div>

            <h2 class="forgot-password-title">Quên mật khẩu?</h2>
            <p class="forgot-password-subtitle">Nhập email của bạn và chúng tôi sẽ gửi link đặt lại mật khẩu</p>

            <!-- Message Box -->
            <div id="forgotPasswordMessageBox" class="forgot-password-message-box"></div>

            <!-- Forgot Password Form -->
            <form id="forgotPasswordForm" class="forgot-password-form" autocomplete="off">
                <?php echo csrf_field(); ?>
                
                <!-- Email Field -->
                <div class="forgot-password-form-group">
                    <label for="forgotEmail">Email</label>
                    <div class="forgot-password-input-wrapper">
                        <svg class="forgot-password-input-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                            <polyline points="22,6 12,13 2,6"></polyline>
                        </svg>
                        <input 
                            type="email" 
                            id="forgotEmail" 
                            name="email" 
                            placeholder="Enter your email"
                            autocomplete="off"
                            required
                        >
                    </div>
                    <span class="forgot-password-error-message" id="forgotEmailError"></span>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="forgot-password-submit-btn" id="forgotPasswordBtn">
                    <span class="forgot-password-btn-text">Gửi link đặt lại</span>
                    <span class="forgot-password-btn-loading" style="display: none;">
                        <svg class="forgot-password-spinner" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 12a9 9 0 1 1-6.219-8.56"></path>
                        </svg>
                        Đang xử lý...
                    </span>
                </button>

                <!-- Back to Login -->
                <div class="forgot-password-back-link">
                    <a href="#" onclick="closeForgotPasswordModal(); openLoginModal(); return false;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M19 12H5M12 19l-7-7 7-7"/>
                        </svg>
                        Quay lại đăng nhập
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    /* Forgot Password Modal Overlay */
    .forgot-password-modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.6);
        backdrop-filter: blur(8px);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 99999;
        padding: 20px;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .forgot-password-modal-overlay.show {
        opacity: 1;
    }

    /* Forgot Password Modal Container */
    .forgot-password-modal-container {
        background: white;
        border-radius: 24px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        width: 100%;
        max-width: 420px;
        position: relative;
        transform: scale(0.9) translateY(20px);
        transition: transform 0.3s ease;
        max-height: 95vh;
        overflow-y: auto;
    }

    .forgot-password-modal-overlay.show .forgot-password-modal-container {
        transform: scale(1) translateY(0);
    }

    /* Modal Content */
    .forgot-password-modal-content {
        padding: 50px 40px 40px;
    }

    .forgot-password-icon {
        text-align: center;
        margin-bottom: 24px;
    }

    .forgot-password-icon svg {
        color: #5dade2;
    }

    .forgot-password-title {
        font-size: 28px;
        font-weight: 700;
        color: #1a1a1a;
        text-align: center;
        margin-bottom: 8px;
    }

    .forgot-password-subtitle {
        font-size: 15px;
        color: #666;
        text-align: center;
        margin-bottom: 32px;
        line-height: 1.5;
    }

    /* Message Box */
    .forgot-password-message-box {
        margin-bottom: 20px;
        min-height: 0;
    }

    .forgot-password-message-box .alert {
        padding: 14px 16px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 500;
        animation: slideDown 0.3s ease;
    }

    .forgot-password-message-box .alert-success {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }

    .forgot-password-message-box .alert-danger {
        background: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }

    /* Form */
    .forgot-password-form {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .forgot-password-form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .forgot-password-form-group label {
        font-size: 15px;
        font-weight: 600;
        color: #1a1a1a;
    }

    .forgot-password-input-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }

    .forgot-password-input-icon {
        position: absolute;
        left: 16px;
        color: #999;
        pointer-events: none;
    }

    .forgot-password-input-wrapper input {
        width: 100%;
        padding: 14px 16px 14px 48px;
        border: 2px solid #e5e5e5;
        border-radius: 12px;
        font-size: 15px;
        color: #1a1a1a;
        transition: all 0.3s;
        background: #f8f9fa;
    }

    .forgot-password-input-wrapper input:focus {
        outline: none;
        border-color: #5dade2;
        background: white;
        box-shadow: 0 0 0 4px rgba(93, 173, 226, 0.1);
    }

    .forgot-password-input-wrapper input::placeholder {
        color: #999;
    }

    .forgot-password-error-message {
        font-size: 13px;
        color: #e74c3c;
        margin-top: -4px;
    }

    /* Submit Button */
    .forgot-password-submit-btn {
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

    .forgot-password-submit-btn:hover {
        background: #3498db;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(93, 173, 226, 0.3);
    }

    .forgot-password-submit-btn:active {
        transform: translateY(0);
    }

    .forgot-password-submit-btn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }

    .forgot-password-btn-loading {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .forgot-password-spinner {
        animation: spin 1s linear infinite;
    }

    /* Back Link */
    .forgot-password-back-link {
        text-align: center;
        margin-top: 16px;
    }

    .forgot-password-back-link a {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 14px;
        color: #666;
        text-decoration: none;
        font-weight: 500;
        transition: color 0.3s;
    }

    .forgot-password-back-link a:hover {
        color: #5dade2;
    }

    /* Responsive */
    @media (max-width: 576px) {
        .forgot-password-modal-content {
            padding: 40px 24px 24px;
        }

        .forgot-password-title {
            font-size: 24px;
        }
    }

    /* Scrollbar */
    .forgot-password-modal-container::-webkit-scrollbar {
        width: 6px;
    }

    .forgot-password-modal-container::-webkit-scrollbar-thumb {
        background: #ddd;
        border-radius: 3px;
    }
</style>

<script>
    // Open forgot password modal
    function openForgotPasswordModal() {
        const modal = document.getElementById('forgotPasswordModal');
        modal.style.display = 'flex';
        setTimeout(() => {
            modal.classList.add('show');
        }, 10);
        document.body.style.overflow = 'hidden';
        
        // Clear form
        document.getElementById('forgotPasswordForm').reset();
        document.getElementById('forgotPasswordMessageBox').innerHTML = '';
        document.querySelectorAll('.forgot-password-error-message').forEach(el => el.textContent = '');
    }

    // Close forgot password modal
    function closeForgotPasswordModal() {
        const modal = document.getElementById('forgotPasswordModal');
        modal.classList.remove('show');
        setTimeout(() => {
            modal.style.display = 'none';
        }, 300);
        document.body.style.overflow = '';
    }

    // Close on overlay click
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('forgotPasswordModal');
        if (modal) {
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    closeForgotPasswordModal();
                }
            });
        }

        // Close on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && modal.classList.contains('show')) {
                closeForgotPasswordModal();
            }
        });
    });

    // Form submission
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('forgotPasswordForm');
        if (!form) return;

        form.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            // Clear previous errors
            document.querySelectorAll('.forgot-password-error-message').forEach(el => el.textContent = '');
            document.getElementById('forgotPasswordMessageBox').innerHTML = '';
            
            const btn = document.getElementById('forgotPasswordBtn');
            const btnText = btn.querySelector('.forgot-password-btn-text');
            const btnLoading = btn.querySelector('.forgot-password-btn-loading');
            
            btnText.style.display = 'none';
            btnLoading.style.display = 'flex';
            btn.disabled = true;

            const formData = new FormData(this);
            
            try {
                const response = await fetch('<?php echo e(route('password.email')); ?>', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    // Clear form
                    document.getElementById('forgotPasswordForm').reset();
                    
                    // Show success message
                    document.getElementById('forgotPasswordMessageBox').innerHTML = `
                        <div class="alert alert-success">
                            ✓ ${data.message || 'Chúng tôi đã gửi link đặt lại mật khẩu đến email của bạn. Vui lòng kiểm tra hộp thư!'}
                        </div>
                    `;
                    
                    btnText.style.display = 'inline';
                    btnLoading.style.display = 'none';
                    btn.disabled = false;
                } else {
                    // Show field errors
                    if (data.errors) {
                        Object.keys(data.errors).forEach(key => {
                            const errorElement = document.getElementById('forgot' + key.charAt(0).toUpperCase() + key.slice(1) + 'Error');
                            if (errorElement) {
                                errorElement.textContent = data.errors[key][0];
                            }
                        });
                    }
                    
                    // Show general error message
                    if (data.message) {
                        document.getElementById('forgotPasswordMessageBox').innerHTML = `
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
                console.error('Forgot password error:', error);
                document.getElementById('forgotPasswordMessageBox').innerHTML = `
                    <div class="alert alert-danger">
                        ✗ Có lỗi xảy ra. Vui lòng thử lại!
                    </div>
                `;
                
                btnText.style.display = 'inline';
                btnLoading.style.display = 'none';
                btn.disabled = false;
            }
        });
    });
</script>
<?php /**PATH D:\axisandform\resources\views/components/forgot-password-modal.blade.php ENDPATH**/ ?>