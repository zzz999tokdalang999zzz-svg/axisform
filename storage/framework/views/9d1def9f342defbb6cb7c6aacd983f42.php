<!-- Register Modal Component -->
<div class="register-modal-overlay" id="registerModal" style="display: none;">
    <div class="register-modal-container">
        <button class="modal-close-btn" onclick="closeRegisterModal()">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </button>

        <div class="register-modal-content">
            <!-- Logo -->
            <div class="register-modal-logo">
                <img src="<?php echo e(asset('img/logoweb011.png')); ?>" alt="Axis & Form">
            </div>

            <h2 class="register-modal-title">Đăng ký tài khoản</h2>
            <p class="register-modal-subtitle">Tạo tài khoản để trải nghiệm đầy đủ</p>

            <!-- Message Box -->
            <div id="registerMessageBox" class="register-message-box"></div>

            <!-- Register Form -->
            <form id="registerModalForm" class="register-modal-form" autocomplete="off">
                <?php echo csrf_field(); ?>
                
                <!-- Full Name Field -->
                <div class="register-form-group">
                    <label for="registerFullName">Họ và tên</label>
                    <div class="register-input-wrapper">
                        <svg class="register-input-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                        <input 
                            type="text" 
                            id="registerFullName" 
                            name="fullName" 
                            placeholder="Nhập họ và tên của bạn"
                            autocomplete="off"
                            required
                        >
                    </div>
                    <span class="register-error-message" id="registerFullNameError"></span>
                </div>

                <!-- Email Field -->
                <div class="register-form-group">
                    <label for="registerEmail">Email</label>
                    <div class="register-input-wrapper">
                        <svg class="register-input-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="4"></circle>
                            <path d="M16 8v5a3 3 0 0 0 6 0v-1a10 10 0 1 0-3.92 7.94"></path>
                        </svg>
                        <input 
                            type="email" 
                            id="registerEmail" 
                            name="email" 
                            placeholder="Nhập địa chỉ email"
                            autocomplete="off"
                            required
                        >
                    </div>
                    <span class="register-error-message" id="registerEmailError"></span>
                </div>

                <!-- Phone Field -->
                <div class="register-form-group">
                    <label for="registerPhone">Số điện thoại</label>
                    <div class="register-input-wrapper">
                        <svg class="register-input-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                        </svg>
                        <input 
                            type="text" 
                            id="registerPhone" 
                            name="phoneNumber" 
                            placeholder="Nhập số điện thoại"
                            autocomplete="off"
                            required
                        >
                    </div>
                    <span class="register-error-message" id="registerPhoneNumberError"></span>
                </div>

                <!-- Password Field -->
                <div class="register-form-group">
                    <label for="registerPassword">Mật khẩu</label>
                    <div class="register-input-wrapper">
                        <svg class="register-input-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                        </svg>
                        <input 
                            type="password" 
                            id="registerPassword" 
                            name="password" 
                            placeholder="Tạo mật khẩu"
                            autocomplete="new-password"
                            required
                        >
                        <button type="button" class="register-password-toggle" onclick="toggleRegisterPassword('registerPassword')">
                            <svg class="register-eye-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                    <span class="register-error-message" id="registerPasswordError"></span>
                </div>

                <!-- Confirm Password Field -->
                <div class="register-form-group">
                    <label for="registerPasswordConfirm">Xác nhận mật khẩu</label>
                    <div class="register-input-wrapper">
                        <svg class="register-input-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                        </svg>
                        <input 
                            type="password" 
                            id="registerPasswordConfirm" 
                            name="confirmPassword" 
                            placeholder="Nhập lại mật khẩu"
                            autocomplete="new-password"
                            required
                        >
                        <button type="button" class="register-password-toggle" onclick="toggleRegisterPassword('registerPasswordConfirm')">
                            <svg class="register-eye-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                    <span class="register-error-message" id="registerConfirmPasswordError"></span>
                </div>

                <!-- Terms Checkbox -->
                <div class="register-terms">
                    <label class="register-checkbox">
                        <input type="checkbox" id="registerTerms" name="terms" required>
                        <span class="register-checkbox-custom"></span>
                        <span class="register-checkbox-label">
                            Tôi đồng ý với <a href="#" class="register-link">Điều khoản dịch vụ</a> và <a href="#" class="register-link">Chính sách bảo mật</a>
                        </span>
                    </label>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="register-submit-btn" id="registerModalBtn">
                    <span class="register-btn-text">Đăng ký</span>
                    <span class="register-btn-loading" style="display: none;">
                        <svg class="register-spinner" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 12a9 9 0 1 1-6.219-8.56"></path>
                        </svg>
                        Đang xử lý...
                    </span>
                </button>
            </form>

            <!-- Login Link -->
            <div class="register-login-link">
                Đã có tài khoản? <a href="#" onclick="closeRegisterModal(); openLoginModal(); return false;">Đăng nhập</a>
            </div>
        </div>
    </div>
</div>

<style>
    /* Register Modal Overlay */
    .register-modal-overlay {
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

    .register-modal-overlay.show {
        opacity: 1;
    }

    /* Register Modal Container */
    .register-modal-container {
        background: white;
        border-radius: 24px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        width: 100%;
        max-width: 480px;
        position: relative;
        transform: scale(0.9) translateY(20px);
        transition: transform 0.3s ease;
        max-height: 95vh;
        overflow-y: auto;
    }

    .register-modal-overlay.show .register-modal-container {
        transform: scale(1) translateY(0);
    }

    /* Modal Content */
    .register-modal-content {
        padding: 50px 40px 40px;
    }

    .register-modal-logo {
        text-align: center;
        margin-bottom: 24px;
    }

    .register-modal-logo img {
        width: 60px;
        height: 60px;
    }

    .register-modal-title {
        font-size: 28px;
        font-weight: 700;
        color: #1a1a1a;
        text-align: center;
        margin-bottom: 8px;
    }

    .register-modal-subtitle {
        font-size: 15px;
        color: #666;
        text-align: center;
        margin-bottom: 32px;
    }

    /* Message Box */
    .register-message-box {
        margin-bottom: 20px;
        min-height: 0;
    }

    .register-message-box .alert {
        padding: 14px 16px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 500;
        animation: slideDown 0.3s ease;
    }

    .register-message-box .alert-success {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }

    .register-message-box .alert-danger {
        background: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }

    /* Form */
    .register-modal-form {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .register-form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .register-form-group label {
        font-size: 15px;
        font-weight: 600;
        color: #1a1a1a;
    }

    .register-input-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }

    .register-input-icon {
        position: absolute;
        left: 16px;
        color: #999;
        pointer-events: none;
    }

    .register-input-wrapper input {
        width: 100%;
        padding: 14px 16px 14px 48px;
        border: 2px solid #e5e5e5;
        border-radius: 12px;
        font-size: 15px;
        color: #1a1a1a;
        transition: all 0.3s;
        background: #f8f9fa;
    }
    
    /* Add extra padding for password fields with toggle button */
    .register-input-wrapper input[type="password"],
    .register-input-wrapper input[type="text"]:not([name="full_name"]):not([name="phone"]) {
        padding-right: 48px;
    }

    .register-input-wrapper input:focus {
        outline: none;
        border-color: #5dade2;
        background: white;
        box-shadow: 0 0 0 4px rgba(93, 173, 226, 0.1);
    }

    .register-input-wrapper input::placeholder {
        color: #999;
    }

    .register-password-toggle {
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

    .register-password-toggle:hover {
        color: #666;
    }

    .register-error-message {
        font-size: 13px;
        color: #e74c3c;
        display: block;
        min-height: 0;
    }
    
    .register-error-message:not(:empty) {
        margin-top: 4px;
    }

    /* Terms Checkbox */
    .register-terms {
        margin-top: 4px;
    }

    .register-checkbox {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        cursor: pointer;
        user-select: none;
    }

    .register-checkbox input {
        position: absolute;
        opacity: 0;
    }

    .register-checkbox-custom {
        width: 18px;
        height: 18px;
        min-width: 18px;
        border: 2px solid #e5e5e5;
        border-radius: 4px;
        position: relative;
        transition: all 0.3s;
        margin-top: 2px;
    }

    .register-checkbox input:checked + .register-checkbox-custom {
        background: #5dade2;
        border-color: #5dade2;
    }

    .register-checkbox input:checked + .register-checkbox-custom::after {
        content: '';
        position: absolute;
        top: 2px;
        left: 5px;
        width: 4px;
        height: 8px;
        border: solid white;
        border-width: 0 2px 2px 0;
        transform: rotate(45deg);
    }

    .register-checkbox-label {
        font-size: 14px;
        color: #666;
        line-height: 1.5;
    }

    .register-link {
        color: #5dade2;
        text-decoration: none;
        font-weight: 500;
        transition: color 0.3s;
    }

    .register-link:hover {
        color: #3498db;
    }

    /* Submit Button */
    .register-submit-btn {
        width: 100%;
        padding: 16px;
        background: #1a1a1a;
        color: white;
        border: none;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        margin-top: 8px;
    }

    .register-submit-btn:hover {
        background: #000;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
    }

    .register-submit-btn:active {
        transform: translateY(0);
    }

    .register-submit-btn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }

    .register-btn-loading {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .register-spinner {
        animation: spin 1s linear infinite;
    }

    /* Login Link */
    .register-login-link {
        text-align: center;
        font-size: 14px;
        color: #666;
        margin-top: 24px;
    }

    .register-login-link a {
        color: #5dade2;
        text-decoration: none;
        font-weight: 600;
        transition: color 0.3s;
    }

    .register-login-link a:hover {
        color: #3498db;
    }

    /* Responsive */
    @media (max-width: 576px) {
        .register-modal-content {
            padding: 40px 24px 24px;
        }

        .register-modal-title {
            font-size: 24px;
        }
    }

    /* Scrollbar */
    .register-modal-container::-webkit-scrollbar {
        width: 6px;
    }

    .register-modal-container::-webkit-scrollbar-thumb {
        background: #ddd;
        border-radius: 3px;
    }
</style>

<script>
    // Toggle password visibility
    function toggleRegisterPassword(inputId) {
        const passwordInput = document.getElementById(inputId);
        const type = passwordInput.type === 'password' ? 'text' : 'password';
        passwordInput.type = type;
    }

    // Close register modal
    function closeRegisterModal() {
        const modal = document.getElementById('registerModal');
        modal.classList.remove('show');
        setTimeout(() => {
            modal.style.display = 'none';
        }, 300);
        document.body.style.overflow = '';
    }

    // Close on overlay click
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('registerModal');
        if (modal) {
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    closeRegisterModal();
                }
            });
        }

        // Close on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && modal.classList.contains('show')) {
                closeRegisterModal();
            }
        });
    });

    // Form submission
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('registerModalForm');
        if (!form) return;

        // Clear error message when user types
        const inputs = form.querySelectorAll('input');
        inputs.forEach(input => {
            input.addEventListener('input', function() {
                const fieldName = this.name;
                // Map field names to error element IDs
                const errorIdMap = {
                    'fullName': 'registerFullNameError',
                    'email': 'registerEmailError',
                    'phoneNumber': 'registerPhoneNumberError',
                    'password': 'registerPasswordError',
                    'confirmPassword': 'registerConfirmPasswordError'
                };
                
                const errorElement = document.getElementById(errorIdMap[fieldName]);
                if (errorElement) {
                    errorElement.textContent = '';
                }
                // Also clear general message
                const messageBox = document.getElementById('registerMessageBox');
                if (messageBox) {
                    messageBox.innerHTML = '';
                }
            });
        });

        form.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            // Clear previous errors
            document.querySelectorAll('.register-error-message').forEach(el => el.textContent = '');
            document.getElementById('registerMessageBox').innerHTML = '';
            
            const btn = document.getElementById('registerModalBtn');
            const btnText = btn.querySelector('.register-btn-text');
            const btnLoading = btn.querySelector('.register-btn-loading');
            
            btnText.style.display = 'none';
            btnLoading.style.display = 'flex';
            btn.disabled = true;

            const formData = new FormData(this);
            
            try {
                const response = await fetch('<?php echo e(route('register.submit')); ?>', {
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
                    document.getElementById('registerModalForm').reset();
                    
                    // Show success message
                    document.getElementById('registerMessageBox').innerHTML = `
                        <div class="alert alert-success">
                            ✓ ${data.message}
                        </div>
                    `;
                    
                    setTimeout(() => {
                        closeRegisterModal();
                        if (data.redirect) {
                            window.location.href = data.redirect;
                        } else {
                            openLoginModal();
                        }
                    }, 1500);
                } else {
                    // Show field errors
                    if (data.errors) {
                        // Map backend field names to error element IDs
                        const errorIdMap = {
                            'fullName': 'registerFullNameError',
                            'email': 'registerEmailError',
                            'phoneNumber': 'registerPhoneNumberError',
                            'password': 'registerPasswordError',
                            'confirmPassword': 'registerConfirmPasswordError'
                        };
                        
                        Object.keys(data.errors).forEach(key => {
                            const errorElement = document.getElementById(errorIdMap[key]);
                            if (errorElement && data.errors[key]) {
                                errorElement.textContent = data.errors[key][0];
                            }
                        });
                    }
                    
                    // Show general error message
                    if (data.message) {
                        document.getElementById('registerMessageBox').innerHTML = `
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
                console.error('Register error:', error);
                document.getElementById('registerMessageBox').innerHTML = `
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
<?php /**PATH D:\axisandform\resources\views/components/register-modal.blade.php ENDPATH**/ ?>