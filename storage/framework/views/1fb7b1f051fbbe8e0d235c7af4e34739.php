<!-- Login Modal Component -->
<div class="login-modal-overlay" id="loginModal" style="display: none;">
    <div class="login-modal-container">
        <button class="modal-close-btn" onclick="closeLoginModal()">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </button>

        <div class="login-modal-content">
            <!-- Logo -->
            <div class="login-modal-logo">
                <img src="<?php echo e(asset('img/logoweb011.png')); ?>" alt="Axis & Form">
            </div>

            <h2 class="login-modal-title">Đăng nhập</h2>
            <p class="login-modal-subtitle">Chào mừng bạn quay trở lại</p>

            <!-- Message Box -->
            <div id="loginMessageBox" class="login-message-box"></div>

            <!-- Login Form -->
            <form id="loginModalForm" class="login-modal-form" method="POST" action="<?php echo e(route('login.submit')); ?>" name="login" autocomplete="on">
                <?php echo csrf_field(); ?>
                
                <!-- Email Field -->
                <div class="login-form-group">
                    <label for="loginEmail">Email</label>
                    <div class="login-input-wrapper">
                        <svg class="login-input-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="4"></circle>
                            <path d="M16 8v5a3 3 0 0 0 6 0v-1a10 10 0 1 0-3.92 7.94"></path>
                        </svg>
                        <input 
                            type="email" 
                            id="loginEmail" 
                            name="email" 
                            placeholder="Enter your Email"
                            autocomplete="email username"
                            required
                        >
                    </div>
                    <span class="login-error-message" id="loginEmailError"></span>
                </div>

                <!-- Password Field -->
                <div class="login-form-group">
                    <label for="loginPassword">Password</label>
                    <div class="login-input-wrapper">
                        <svg class="login-input-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                        </svg>
                        <input 
                            type="password" 
                            id="loginPassword" 
                            name="password" 
                            placeholder="Enter your Password"
                            autocomplete="current-password"
                            required
                        >
                        <button type="button" class="login-password-toggle" onclick="toggleLoginPassword()">
                            <svg class="login-eye-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                    <span class="login-error-message" id="loginPasswordError"></span>
                </div>

                <!-- Remember & Forgot -->
                <div class="login-form-options">
                    <label class="login-remember-checkbox">
                        <input type="checkbox" id="loginRememberMe" name="remember" value="1">
                        <span class="login-checkbox-custom"></span>
                        <span class="login-checkbox-label">Remember me</span>
                    </label>
                    <a href="#" class="login-forgot-link" onclick="closeLoginModal(); openForgotPasswordModal(); return false;">Forgot password?</a>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="login-submit-btn" id="loginModalBtn">
                    <span class="login-btn-text">Sign In</span>
                    <span class="login-btn-loading" style="display: none;">
                        <svg class="login-spinner" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 12a9 9 0 1 1-6.219-8.56"></path>
                        </svg>
                        Đang xử lý...
                    </span>
                </button>
            </form>

            <!-- Divider -->
            <div class="login-divider">
                <span>OR</span>
            </div>

            <!-- Google Sign In Button -->
            <a href="<?php echo e(route('google.login')); ?>" class="google-signin-btn">
                <svg class="google-icon" width="20" height="20" viewBox="0 0 48 48">
                    <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"></path>
                    <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"></path>
                    <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"></path>
                    <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"></path>
                    <path fill="none" d="M0 0h48v48H0z"></path>
                </svg>
                <span>Continue with Google</span>
            </a>

            <!-- Register Link -->
            <div class="login-register-link">
                Don't have an account? <a href="#" onclick="closeLoginModal(); openRegisterModal(); return false;">Sign Up</a>
            </div>
        </div>
    </div>
</div>

<style>
    /* Login Modal Overlay */
    .login-modal-overlay {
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

    .login-modal-overlay.show {
        opacity: 1;
    }

    /* Login Modal Container */
    .login-modal-container {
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

    .login-modal-overlay.show .login-modal-container {
        transform: scale(1) translateY(0);
    }

    /* Close Button */
    .modal-close-btn {
        position: absolute;
        top: 20px;
        right: 20px;
        background: rgba(0, 0, 0, 0.05);
        border: none;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s;
        z-index: 1;
    }

    .modal-close-btn:hover {
        background: rgba(0, 0, 0, 0.1);
        transform: rotate(90deg);
    }

    .modal-close-btn svg {
        color: #666;
    }

    /* Modal Content */
    .login-modal-content {
        padding: 50px 40px 40px;
    }

    .login-modal-logo {
        text-align: center;
        margin-bottom: 24px;
    }

    .login-modal-logo img {
        width: 60px;
        height: 60px;
    }

    .login-modal-title {
        font-size: 28px;
        font-weight: 700;
        color: #1a1a1a;
        text-align: center;
        margin-bottom: 8px;
    }

    .login-modal-subtitle {
        font-size: 15px;
        color: #666;
        text-align: center;
        margin-bottom: 32px;
    }

    /* Message Box */
    .login-message-box {
        margin-bottom: 20px;
        min-height: 0;
    }

    .login-message-box .alert {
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

    .login-message-box .alert-success {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }

    .login-message-box .alert-danger {
        background: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }

    /* Form */
    .login-modal-form {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .login-form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .login-form-group label {
        font-size: 15px;
        font-weight: 600;
        color: #1a1a1a;
    }

    .login-input-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }

    .login-input-icon {
        position: absolute;
        left: 16px;
        color: #999;
        pointer-events: none;
    }

    .login-input-wrapper input {
        width: 100%;
        padding: 14px 16px 14px 48px;
        border: 2px solid #e5e5e5;
        border-radius: 12px;
        font-size: 15px;
        color: #1a1a1a;
        transition: all 0.3s;
        background: #f8f9fa;
    }

    .login-input-wrapper input:focus {
        outline: none;
        border-color: #5dade2;
        background: white;
        box-shadow: 0 0 0 4px rgba(93, 173, 226, 0.1);
    }

    .login-input-wrapper input::placeholder {
        color: #999;
    }

    .login-password-toggle {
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

    .login-password-toggle:hover {
        color: #666;
    }

    .login-error-message {
        font-size: 13px;
        color: #e74c3c;
        margin-top: -4px;
    }

    /* Form Options */
    .login-form-options {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin: -8px 0 0;
    }

    .login-remember-checkbox {
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        user-select: none;
    }

    .login-remember-checkbox input {
        position: absolute;
        opacity: 0;
    }

    .login-checkbox-custom {
        width: 18px;
        height: 18px;
        border: 2px solid #e5e5e5;
        border-radius: 4px;
        position: relative;
        transition: all 0.3s;
    }

    .login-remember-checkbox:hover .login-checkbox-custom {
        border-color: #5dade2;
    }

    .login-remember-checkbox input:checked + .login-checkbox-custom {
        background: #5dade2;
        border-color: #5dade2;
    }

    .login-remember-checkbox input:checked + .login-checkbox-custom::after {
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

    .login-checkbox-label {
        font-size: 14px;
        color: #666;
        transition: color 0.3s;
    }

    .login-remember-checkbox:hover .login-checkbox-label {
        color: #1a1a1a;
    }

    .login-forgot-link {
        font-size: 14px;
        color: #5dade2;
        text-decoration: none;
        font-weight: 500;
        transition: color 0.3s;
    }

    .login-forgot-link:hover {
        color: #3498db;
    }

    /* Submit Button */
    .login-submit-btn {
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

    .login-submit-btn:hover {
        background: #000;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
    }

    .login-submit-btn:active {
        transform: translateY(0);
    }

    .login-submit-btn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }

    .login-btn-loading {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .login-spinner {
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    /* Divider */
    .login-divider {
        display: flex;
        align-items: center;
        text-align: center;
        margin: 24px 0;
        color: #64748b;
        font-size: 14px;
    }

    .login-divider::before,
    .login-divider::after {
        content: '';
        flex: 1;
        border-bottom: 1px solid #e2e8f0;
    }

    .login-divider span {
        padding: 0 16px;
        font-weight: 500;
    }

    /* Google Sign In Button */
    .google-signin-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        width: 100%;
        padding: 14px;
        background: #fff;
        color: #3c4043;
        border: 1px solid #dadce0;
        border-radius: 12px;
        font-size: 15px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s;
        text-decoration: none;
        font-family: 'Google Sans', 'Segoe UI', Arial, sans-serif;
    }

    .google-signin-btn:hover {
        background: #f8f9fa;
        border-color: #d2d4d8;
        box-shadow: 0 1px 3px rgba(60, 64, 67, 0.15);
        transform: translateY(-1px);
    }

    .google-signin-btn:active {
        background: #f1f3f4;
        transform: translateY(0);
        box-shadow: 0 1px 2px rgba(60, 64, 67, 0.1);
    }

    .google-icon {
        width: 20px;
        height: 20px;
        flex-shrink: 0;
    }

    /* Register Link */
    .login-register-link {
        text-align: center;
        font-size: 14px;
        color: #666;
        margin-top: 24px;
    }

    .login-register-link a {
        color: #5dade2;
        text-decoration: none;
        font-weight: 600;
        transition: color 0.3s;
    }

    .login-register-link a:hover {
        color: #3498db;
    }

    /* Responsive */
    @media (max-width: 576px) {
        .login-modal-content {
            padding: 40px 24px 24px;
        }

        .login-modal-title {
            font-size: 24px;
        }
    }

    /* Scrollbar */
    .login-modal-container::-webkit-scrollbar {
        width: 6px;
    }

    .login-modal-container::-webkit-scrollbar-thumb {
        background: #ddd;
        border-radius: 3px;
    }
</style>

<script>
    // Toggle password visibility
    function toggleLoginPassword() {
        const passwordInput = document.getElementById('loginPassword');
        const type = passwordInput.type === 'password' ? 'text' : 'password';
        passwordInput.type = type;
    }

    // Close login modal
    function closeLoginModal() {
        const modal = document.getElementById('loginModal');
        modal.classList.remove('show');
        setTimeout(() => {
            modal.style.display = 'none';
        }, 300);
        document.body.style.overflow = '';
    }

    // Close on overlay click
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('loginModal');
        if (modal) {
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    closeLoginModal();
                }
            });
        }

        // Close on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && modal.classList.contains('show')) {
                closeLoginModal();
            }
        });
    });

    // Simple form submission
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('loginModalForm');
        if (!form) return;

        form.addEventListener('submit', function(e) {
            // Show loading state
            const btn = document.getElementById('loginModalBtn');
            const btnText = btn.querySelector('.login-btn-text');
            const btnLoading = btn.querySelector('.login-btn-loading');
            
            btnText.style.display = 'none';
            btnLoading.style.display = 'flex';
            btn.disabled = true;
            
            // Clear localStorage on login
            localStorage.removeItem('recentlyViewed');
            
            // Let form submit normally
        });
    });
</script>
<?php /**PATH D:\axisandform\resources\views/components/login-modal.blade.php ENDPATH**/ ?>