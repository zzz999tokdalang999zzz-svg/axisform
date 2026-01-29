<!-- Reset Password Modal - Multi-Step -->
<style>
/* Reset Password Modal Overlay */
.modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.6);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 99999;
    padding: 20px;
    animation: overlayFadeIn 0.3s ease;
}

@keyframes overlayFadeIn {
    from { 
        opacity: 0;
    }
    to { 
        opacity: 1;
    }
}

.modal-container {
    background: white;
    border-radius: 24px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    width: 100%;
    position: relative;
    max-height: 92vh;
    overflow: hidden;
    animation: modalSlideUp 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
}

@keyframes modalSlideUp {
    from {
        transform: translateY(30px) scale(0.95);
        opacity: 0;
    }
    to {
        transform: translateY(0) scale(1);
        opacity: 1;
    }
}

.modal-content {
    padding: 0;
    max-height: 92vh;
    overflow-y: auto;
}

/* Custom Scrollbar */
.modal-content::-webkit-scrollbar {
    width: 6px;
}

.modal-content::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.modal-content::-webkit-scrollbar-thumb {
    background: #5dade2;
    border-radius: 10px;
}

.modal-content::-webkit-scrollbar-thumb:hover {
    background: #4a9fd1;
}

.modal-close {
    position: absolute;
    top: 20px;
    right: 20px;
    background: rgba(0, 0, 0, 0.05);
    border: none;
    border-radius: 50%;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s;
    z-index: 10;
}

.modal-close:hover {
    background: rgba(0, 0, 0, 0.1);
    transform: rotate(90deg);
}

.modal-close svg {
    color: #666;
}

.modal-header {
    text-align: center;
    margin-bottom: 24px;
    padding: 30px 30px 0 30px;
}

.modal-icon {
    width: 70px;
    height: 70px;
    margin: 0 auto 20px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.modal-icon svg {
    color: #5dade2;
}

.modal-title {
    font-size: 24px;
    font-weight: 700;
    color: #1a1a1a;
    margin: 0 0 8px 0;
}

.modal-subtitle {
    font-size: 14px;
    color: #666;
    margin: 4px 0;
    line-height: 1.5;
}

.form-group {
    margin-bottom: 20px;
    padding: 0 30px;
}

.form-label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: #333;
    margin-bottom: 8px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.input-with-icon {
    position: relative;
}

.input-icon {
    position: absolute;
    left: 16px;
    top: 50%;
    transform: translateY(-50%);
    color: #999;
    z-index: 1;
}

.form-input {
    width: 100%;
    padding: 14px 16px 14px 48px;
    border: 2px solid #e5e5e5;
    border-radius: 12px;
    font-size: 15px;
    transition: all 0.3s;
    background: white;
}

.form-input:focus {
    outline: none;
    border-color: #5dade2;
    box-shadow: 0 0 0 4px rgba(93, 173, 226, 0.1);
}

.password-toggle {
    position: absolute;
    right: 16px;
    top: 50%;
    transform: translateY(-50%);
    background: transparent;
    border: none;
    cursor: pointer;
    padding: 6px;
    color: #999;
    transition: all 0.3s;
    border-radius: 8px;
}

.password-toggle:hover {
    color: #5dade2;
    background: rgba(93, 173, 226, 0.1);
}

.btn-primary {
    width: calc(100% - 60px);
    margin: 0 30px 30px 30px;
    padding: 16px;
    background: #5dade2;
    color: white;
    border: none;
    border-radius: 12px;
    font-size: 16px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.3s;
    box-shadow: 0 4px 12px rgba(93, 173, 226, 0.3);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.btn-primary:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
}

.btn-primary:active:not(:disabled) {
    transform: translateY(-1px);
}

.btn-primary:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none;
}

.error-message {
    color: #ff4757;
    font-size: 13px;
    margin-top: 8px;
    display: block;
    font-weight: 500;
}

.success-message {
    background: #f0fdf4;
    border: 1px solid #86efac;
    color: #166534;
    padding: 12px 16px;
    border-radius: 12px;
    font-size: 14px;
    margin-top: 16px;
    font-weight: 600;
}

.spinner {
    width: 20px;
    height: 20px;
    border: 3px solid rgba(255, 255, 255, 0.3);
    border-top-color: white;
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
}

@keyframes spin {
    to { transform: rotate(360deg); }
}
</style>

<div id="resetPasswordModal" class="modal-overlay" style="display: none;">
    <div class="modal-container" style="max-width: 520px;">
        <div class="modal-content">
            <!-- Close Button -->
            <button class="modal-close" onclick="closeResetPasswordModal()">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>

            <!-- Progress Steps -->
            <div class="reset-progress-container">
                <div class="reset-progress-steps">
                    <div class="reset-step active" data-step="1">
                        <div class="reset-step-number">1</div>
                        <div class="reset-step-label">Xác minh OTP</div>
                    </div>
                    <div class="reset-step-line"></div>
                    <div class="reset-step" data-step="2">
                        <div class="reset-step-number">2</div>
                        <div class="reset-step-label">Mật khẩu mới</div>
                    </div>
                    <div class="reset-step-line"></div>
                    <div class="reset-step" data-step="3">
                        <div class="reset-step-number">3</div>
                        <div class="reset-step-label">Hoàn tất</div>
                    </div>
                </div>
            </div>

            <!-- Hidden Fields -->
            <input type="hidden" id="resetToken" name="token">
            <input type="hidden" id="resetEmail" name="email">

            <!-- STEP 1: OTP Verification -->
            <div id="resetStep1" class="reset-step-content">
                <div class="modal-header">
                    <h2 class="modal-title">Xác minh OTP</h2>
                </div>

                <form id="otpVerifyForm">
                    <?php echo csrf_field(); ?>
                    <div class="form-group">
                        <label for="otpCode" class="form-label">Mã OTP (6 số)</label>
                        <div class="otp-inputs">
                            <input type="text" maxlength="1" class="otp-input" data-index="0" id="otp1" autocomplete="off">
                            <input type="text" maxlength="1" class="otp-input" data-index="1" id="otp2" autocomplete="off">
                            <input type="text" maxlength="1" class="otp-input" data-index="2" id="otp3" autocomplete="off">
                            <input type="text" maxlength="1" class="otp-input" data-index="3" id="otp4" autocomplete="off">
                            <input type="text" maxlength="1" class="otp-input" data-index="4" id="otp5" autocomplete="off">
                            <input type="text" maxlength="1" class="otp-input" data-index="5" id="otp6" autocomplete="off">
                        </div>
                        <span id="otpError" class="error-message"></span>
                    </div>

                    <div class="otp-resend">
                        <p>Không nhận được mã? <a href="#" onclick="resendOTP(); return false;">Gửi lại</a></p>
                        <p id="otpTimer" style="color: #666; font-size: 14px;"></p>
                    </div>

                    <button type="submit" class="btn-primary" id="otpVerifyBtn">
                        <span id="otpBtnText">Xác minh OTP</span>
                        <span id="otpSpinner" class="spinner" style="display: none;"></span>
                    </button>
                </form>
            </div>

            <!-- STEP 2: New Password -->
            <div id="resetStep2" class="reset-step-content" style="display: none;">
                <div class="modal-header">
                    <div class="modal-icon" style="background: #5dade2;">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                        </svg>
                    </div>
                    <h2 class="modal-title">Đặt lại mật khẩu</h2>
                    <p class="modal-subtitle">Nhập mật khẩu mới cho tài khoản của bạn</p>
                </div>

                <form id="resetPasswordForm">
                    <?php echo csrf_field(); ?>
                    <div class="form-group">
                        <label for="resetNewPassword" class="form-label">Mật khẩu mới</label>
                        <div class="input-with-icon">
                            <svg class="input-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                            </svg>
                            <input 
                                type="password" 
                                id="resetNewPassword" 
                                name="password"
                                class="form-input" 
                                placeholder="Nhập mật khẩu mới (tối thiểu 6 ký tự)"
                                required
                            >
                            <button type="button" class="password-toggle" onclick="toggleResetNewPassword()">
                                <svg id="resetNewPasswordEyeIcon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>
                        <span id="resetNewPasswordError" class="error-message"></span>
                    </div>

                    <div class="form-group">
                        <label for="resetConfirmPassword" class="form-label">Xác nhận mật khẩu</label>
                        <div class="input-with-icon">
                            <svg class="input-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                            </svg>
                            <input 
                                type="password" 
                                id="resetConfirmPassword" 
                                name="password_confirmation"
                                class="form-input" 
                                placeholder="Nhập lại mật khẩu mới"
                                required
                            >
                            <button type="button" class="password-toggle" onclick="toggleResetConfirmPassword()">
                                <svg id="resetConfirmPasswordEyeIcon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>
                        <span id="resetConfirmPasswordError" class="error-message"></span>
                    </div>

                    <button type="submit" class="btn-primary" id="resetPasswordSubmitBtn">
                        <span id="resetPasswordBtnText">Đặt lại mật khẩu</span>
                        <span id="resetPasswordSpinner" class="spinner" style="display: none;"></span>
                    </button>

                    <div id="resetPasswordGeneralError" class="error-message" style="display: none; margin-top: 16px;"></div>
                </form>
            </div>

            <!-- STEP 3: Success -->
            <div id="resetStep3" class="reset-step-content" style="display: none;">
                <div class="modal-header">
                    <div class="modal-icon" style="background: linear-gradient(135deg, #48c774 0%, #38b764 100%);">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                    </div>
                    <h2 class="modal-title">Thành công!</h2>
                    <p class="modal-subtitle">Mật khẩu của bạn đã được đặt lại</p>
                </div>

                <div class="success-box">
                    <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="#48c774" stroke-width="2">
                        <circle cx="12" cy="12" r="10"/>
                        <polyline points="16 8 10 14 8 12"/>
                    </svg>
                    <p style="margin-top: 20px; font-size: 16px; color: #666;">
                        Mật khẩu đã được cập nhật thành công.<br>
                        Bạn sẽ được chuyển đến trang đăng nhập...
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Progress Steps */
.reset-progress-container {
    padding: 20px 30px;
    background: #f8f9fa;
    border-radius: 24px 24px 0 0;
    margin: 0;
}

.reset-progress-steps {
    display: flex;
    align-items: center;
    justify-content: space-between;
    max-width: 380px;
    margin: 0 auto;
}

.reset-step {
    display: flex;
    flex-direction: column;
    align-items: center;
    flex: 0 0 auto;
}

.reset-step-number {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: #e5e5e5;
    color: #999;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 16px;
    margin-bottom: 8px;
    transition: all 0.3s;
}

.reset-step.active .reset-step-number {
    background: #5dade2;
    color: white;
    box-shadow: 0 4px 12px rgba(93, 173, 226, 0.3);
}

.reset-step.completed .reset-step-number {
    background: #48c774;
    color: white;
}

.reset-step-label {
    font-size: 12px;
    color: #999;
    font-weight: 500;
    text-align: center;
}

.reset-step.active .reset-step-label {
    color: #5dade2;
    font-weight: 600;
}

.reset-step.completed .reset-step-label {
    color: #48c774;
}

.reset-step-line {
    flex: 1;
    height: 2px;
    background: #e5e5e5;
    margin: 0 10px 20px 10px;
}

.reset-step-line.active {
    background: #5dade2;
}

/* OTP Inputs */
.otp-inputs {
    display: flex;
    gap: 10px;
    justify-content: center;
    margin: 24px 0;
}

.otp-input {
    width: 52px;
    height: 60px;
    text-align: center;
    font-size: 24px;
    font-weight: 700;
    border: 2px solid #e5e5e5;
    border-radius: 12px;
    transition: all 0.3s;
    background: white;
}

.otp-input:focus {
    outline: none;
    border-color: #5dade2;
    box-shadow: 0 0 0 4px rgba(93, 173, 226, 0.1);
    transform: scale(1.05);
}

.otp-input.filled {
    border-color: #48c774;
    background: #f0fdf4;
}

.otp-input.error {
    border-color: #ff4757;
    background: #fff5f5;
}

/* OTP Resend */
.otp-resend {
    text-align: center;
    margin: 20px 0 24px 0;
}

.otp-resend p {
    font-size: 14px;
    color: #666;
    margin: 5px 0;
}

.otp-resend a {
    color: #5dade2;
    font-weight: 600;
    text-decoration: none;
}

.otp-resend a:hover {
    text-decoration: underline;
}

#otpTimer {
    color: #5dade2 !important;
    font-weight: 600 !important;
}

/* Success Box */
.success-box {
    text-align: center;
    padding: 40px 30px;
}

.success-box svg {
    animation: successScale 0.5s ease;
}

@keyframes successScale {
    0% {
        transform: scale(0);
        opacity: 0;
    }
    50% {
        transform: scale(1.1);
    }
    100% {
        transform: scale(1);
        opacity: 1;
    }
}

.success-box p {
    color: #666 !important;
    font-weight: 500 !important;
}
    0% {
        transform: scale(0);
        opacity: 0;
    }
    50% {
        transform: scale(1.1);
    }
    100% {
        transform: scale(1);
        opacity: 1;
    }
}

/* Reset Step Content */
.reset-step-content {
    animation: fadeInSlide 0.4s ease-out;
}

@keyframes fadeInSlide {
    from {
        opacity: 0;
        transform: translateX(20px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@media (max-width: 768px) {
    .reset-progress-steps {
        max-width: 100%;
    }
    
    .reset-step-label {
        font-size: 10px;
    }
    
    .reset-step-number {
        width: 32px;
        height: 32px;
        font-size: 14px;
    }
    
    .otp-input {
        width: 45px;
        height: 55px;
        font-size: 20px;
    }
}
</style>

<script>
    let currentResetStep = 1;
    let otpTimerInterval;
    let otpExpiresAt;

    // Open Reset Password Modal
    function openResetPasswordModal(token, email) {
        document.getElementById('resetToken').value = token;
        document.getElementById('resetEmail').value = email;
        
        // Reset to step 1
        currentResetStep = 1;
        showResetStep(1);
        
        document.getElementById('resetPasswordModal').style.display = 'flex';
        document.body.style.overflow = 'hidden';
        
        // Focus first OTP input
        setTimeout(() => {
            document.getElementById('otp1').focus();
        }, 300);
        
        // Start OTP timer (5 minutes)
        startOTPTimer(5 * 60);
    }

    // Close Reset Password Modal
    function closeResetPasswordModal() {
        document.getElementById('resetPasswordModal').style.display = 'none';
        document.body.style.overflow = 'auto';
        resetModalState();
        if (otpTimerInterval) clearInterval(otpTimerInterval);
    }

    // Show specific step
    function showResetStep(step) {
        // Hide all steps
        document.getElementById('resetStep1').style.display = 'none';
        document.getElementById('resetStep2').style.display = 'none';
        document.getElementById('resetStep3').style.display = 'none';
        
        // Show current step
        document.getElementById('resetStep' + step).style.display = 'block';
        
        // Update progress
        updateProgressSteps(step);
        currentResetStep = step;
    }

    // Update progress steps
    function updateProgressSteps(activeStep) {
        const steps = document.querySelectorAll('.reset-step');
        const lines = document.querySelectorAll('.reset-step-line');
        
        steps.forEach((step, index) => {
            const stepNum = index + 1;
            step.classList.remove('active', 'completed');
            
            if (stepNum < activeStep) {
                step.classList.add('completed');
            } else if (stepNum === activeStep) {
                step.classList.add('active');
            }
        });
        
        lines.forEach((line, index) => {
            if (index < activeStep - 1) {
                line.classList.add('active');
            } else {
                line.classList.remove('active');
            }
        });
    }

    // OTP Input Handling
    const otpInputs = document.querySelectorAll('.otp-input');
    otpInputs.forEach((input, index) => {
        input.addEventListener('input', function(e) {
            const value = this.value.replace(/[^0-9]/g, '');
            this.value = value;
            
            if (value) {
                this.classList.add('filled');
                this.classList.remove('error');
                
                // Auto focus next input
                if (index < otpInputs.length - 1) {
                    otpInputs[index + 1].focus();
                }
            } else {
                this.classList.remove('filled');
            }
            
            // Clear error when typing
            document.getElementById('otpError').textContent = '';
        });
        
        input.addEventListener('keydown', function(e) {
            // Backspace: go to previous input
            if (e.key === 'Backspace' && !this.value && index > 0) {
                otpInputs[index - 1].focus();
            }
        });
        
        input.addEventListener('paste', function(e) {
            e.preventDefault();
            const pastedData = e.clipboardData.getData('text').replace(/[^0-9]/g, '');
            
            for (let i = 0; i < pastedData.length && (index + i) < otpInputs.length; i++) {
                otpInputs[index + i].value = pastedData[i];
                otpInputs[index + i].classList.add('filled');
            }
            
            // Focus last filled input
            const lastIndex = Math.min(index + pastedData.length, otpInputs.length - 1);
            otpInputs[lastIndex].focus();
        });
    });

    // OTP Timer
    function startOTPTimer(seconds) {
        otpExpiresAt = Date.now() + (seconds * 1000);
        updateOTPTimer();
        otpTimerInterval = setInterval(updateOTPTimer, 1000);
    }

    function updateOTPTimer() {
        const remaining = Math.max(0, Math.floor((otpExpiresAt - Date.now()) / 1000));
        const minutes = Math.floor(remaining / 60);
        const seconds = remaining % 60;
        
        document.getElementById('otpTimer').textContent = 
            `Mã OTP hết hạn sau: ${minutes}:${seconds.toString().padStart(2, '0')}`;
        
        if (remaining === 0) {
            clearInterval(otpTimerInterval);
            document.getElementById('otpTimer').innerHTML = 
                '<span style="color: #ff4757;">Mã OTP đã hết hạn. Vui lòng gửi lại.</span>';
        }
    }

    // Resend OTP
    async function resendOTP() {
        const email = document.getElementById('resetEmail').value;
        
        try {
            const response = await fetch('<?php echo e(route('password.email')); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ email: email })
            });
            
            const data = await response.json();
            
            if (data.success) {
                // Clear OTP inputs
                otpInputs.forEach(input => {
                    input.value = '';
                    input.classList.remove('filled', 'error');
                });
                otpInputs[0].focus();
                
                // Restart timer
                startOTPTimer(5 * 60);
                
                alert('✓ Mã OTP mới đã được gửi đến email của bạn!');
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Có lỗi xảy ra. Vui lòng thử lại!');
        }
    }

    // OTP Verify Form Submit
    document.getElementById('otpVerifyForm')?.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        // Get OTP code
        const otpCode = Array.from(otpInputs).map(input => input.value).join('');
        
        if (otpCode.length !== 6) {
            document.getElementById('otpError').textContent = 'Vui lòng nhập đủ 6 số';
            otpInputs.forEach(input => input.classList.add('error'));
            return;
        }
        
        const token = document.getElementById('resetToken').value;
        const email = document.getElementById('resetEmail').value;
        
        const submitBtn = document.getElementById('otpVerifyBtn');
        const btnText = document.getElementById('otpBtnText');
        const spinner = document.getElementById('otpSpinner');
        
        submitBtn.disabled = true;
        btnText.style.display = 'none';
        spinner.style.display = 'inline-block';
        
        try {
            const response = await fetch('<?php echo e(route('password.verify.otp')); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    email: email,
                    token: token,
                    otp: otpCode
                })
            });
            
            const data = await response.json();
            
            if (response.ok && data.success) {
                // Move to step 2
                showResetStep(2);
                document.getElementById('resetNewPassword').focus();
            } else {
                document.getElementById('otpError').textContent = data.message || 'Mã OTP không chính xác';
                otpInputs.forEach(input => input.classList.add('error'));
            }
        } catch (error) {
            console.error('Error:', error);
            document.getElementById('otpError').textContent = 'Có lỗi xảy ra. Vui lòng thử lại!';
        } finally {
            submitBtn.disabled = false;
            btnText.style.display = 'inline';
            spinner.style.display = 'none';
        }
    });

    // Password Toggle Functions
    function toggleResetNewPassword() {
        const input = document.getElementById('resetNewPassword');
        const icon = document.getElementById('resetNewPasswordEyeIcon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.innerHTML = '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>';
        } else {
            input.type = 'password';
            icon.innerHTML = '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>';
        }
    }

    function toggleResetConfirmPassword() {
        const input = document.getElementById('resetConfirmPassword');
        const icon = document.getElementById('resetConfirmPasswordEyeIcon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.innerHTML = '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>';
        } else {
            input.type = 'password';
            icon.innerHTML = '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>';
        }
    }

    // Clear password errors on input
    document.getElementById('resetNewPassword')?.addEventListener('input', function() {
        document.getElementById('resetNewPasswordError').textContent = '';
    });

    document.getElementById('resetConfirmPassword')?.addEventListener('input', function() {
        document.getElementById('resetConfirmPasswordError').textContent = '';
    });

    // Reset Password Form Submit
    document.getElementById('resetPasswordForm')?.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const submitBtn = document.getElementById('resetPasswordSubmitBtn');
        const btnText = document.getElementById('resetPasswordBtnText');
        const spinner = document.getElementById('resetPasswordSpinner');
        
        submitBtn.disabled = true;
        btnText.style.display = 'none';
        spinner.style.display = 'inline-block';
        
        const formData = new FormData(this);
        formData.append('token', document.getElementById('resetToken').value);
        formData.append('email', document.getElementById('resetEmail').value);
        
        try {
            const response = await fetch('<?php echo e(route('password.update')); ?>', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
                body: formData
            });
            
            const data = await response.json();
            
            if (response.ok && data.success) {
                // Move to step 3
                showResetStep(3);
                
                // Wait 2 seconds, then close and open login modal
                setTimeout(() => {
                    closeResetPasswordModal();
                    openLoginModal();
                }, 2000);
            } else {
                if (data.errors) {
                    if (data.errors.password) {
                        document.getElementById('resetNewPasswordError').textContent = data.errors.password[0];
                    }
                    if (data.errors.password_confirmation) {
                        document.getElementById('resetConfirmPasswordError').textContent = data.errors.password_confirmation[0];
                    }
                } else if (data.message) {
                    document.getElementById('resetPasswordGeneralError').textContent = '✕ ' + data.message;
                    document.getElementById('resetPasswordGeneralError').style.display = 'block';
                }
            }
        } catch (error) {
            console.error('Error:', error);
            document.getElementById('resetPasswordGeneralError').textContent = '✕ Có lỗi xảy ra. Vui lòng thử lại!';
            document.getElementById('resetPasswordGeneralError').style.display = 'block';
        } finally {
            submitBtn.disabled = false;
            btnText.style.display = 'inline';
            spinner.style.display = 'none';
        }
    });

    // Reset modal state
    function resetModalState() {
        otpInputs.forEach(input => {
            input.value = '';
            input.classList.remove('filled', 'error');
        });
        document.getElementById('resetPasswordForm').reset();
        document.getElementById('otpError').textContent = '';
        document.getElementById('resetNewPasswordError').textContent = '';
        document.getElementById('resetConfirmPasswordError').textContent = '';
        document.getElementById('resetPasswordGeneralError').style.display = 'none';
    }

    // Check URL for token and email on page load
    window.addEventListener('DOMContentLoaded', function() {
        const urlParams = new URLSearchParams(window.location.search);
        const token = urlParams.get('token');
        const email = urlParams.get('email');
        
        if (token && email) {
            openResetPasswordModal(token, email);
            window.history.replaceState({}, document.title, window.location.pathname);
        }
    });

    // Close modal when clicking outside
    document.getElementById('resetPasswordModal')?.addEventListener('click', function(e) {
        if (e.target === this) {
            closeResetPasswordModal();
        }
    });
</script>

<?php /**PATH D:\axisandform\resources\views/components/reset-password-modal.blade.php ENDPATH**/ ?>