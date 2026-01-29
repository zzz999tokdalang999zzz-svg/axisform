<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Đăng ký tài khoản</title>
    <link rel="stylesheet" href="{{ asset('css/dangky.css') }}">
</head>
<body>
    <div class="register-container">
        <div class="register-box">
            <h1>Đăng ký tài khoản</h1>
            <p class="subtitle">Tạo tài khoản mới để bắt đầu mua sắm</p>

            <form id="registerForm" class="register-form">
                @csrf
                <!-- Thông báo lỗi/thành công -->
                <div id="messageBox" class="message-box"></div>

                <!-- Email -->
                <div class="form-group">
                    <label for="email">Email <span class="required">*</span></label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        placeholder="example@email.com"
                        required
                    >
                    <span class="error-message" id="emailError"></span>
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label for="password">Mật khẩu <span class="required">*</span></label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        placeholder="Ít nhất 6 ký tự"
                        required
                    >
                    <span class="error-message" id="passwordError"></span>
                </div>

                <!-- Confirm Password -->
                <div class="form-group">
                    <label for="confirmPassword">Xác nhận mật khẩu <span class="required">*</span></label>
                    <input 
                        type="password" 
                        id="confirmPassword" 
                        name="confirmPassword" 
                        placeholder="Nhập lại mật khẩu"
                        required
                    >
                    <span class="error-message" id="confirmPasswordError"></span>
                </div>

                <!-- Full Name -->
                <div class="form-group">
                    <label for="fullName">Họ và tên <span class="required">*</span></label>
                    <input 
                        type="text" 
                        id="fullName" 
                        name="fullName" 
                        placeholder="Nguyễn Văn A"
                        required
                    >
                    <span class="error-message" id="fullNameError"></span>
                </div>

                <!-- Phone Number -->
                <div class="form-group">
                    <label for="phoneNumber">Số điện thoại <span class="required">*</span></label>
                    <input 
                        type="tel" 
                        id="phoneNumber" 
                        name="phoneNumber" 
                        placeholder="0123456789"
                        required
                    >
                    <span class="error-message" id="phoneNumberError"></span>
                </div>

                <!-- Terms & Conditions -->
                <div class="form-group checkbox-group">
                    <label class="checkbox-label">
                        <input type="checkbox" id="agreeTerms" name="agreeTerms" required>
                        <span>Tôi đồng ý với <a href="#" class="terms-link">Điều khoản sử dụng</a> và <a href="#" class="terms-link">Chính sách bảo mật</a></span>
                    </label>
                    <span class="error-message" id="agreeTermsError"></span>
                </div>

                <!-- Nút đăng ký -->
                <button type="submit" class="register-btn" id="registerBtn">
                    <span class="btn-text">Đăng ký</span>
                    <span class="btn-loading" style="display: none;">Đang xử lý...</span>
                </button>
            </form>

            <!-- Link đăng nhập -->
            <div class="login-link">
                Đã có tài khoản? <a href="{{ route('login') }}">Đăng nhập ngay</a>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('registerForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            // Clear previous errors
            document.querySelectorAll('.error-message').forEach(el => el.textContent = '');
            document.getElementById('messageBox').innerHTML = '';
            
            // Client-side validation
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            
            if (password.length < 6) {
                document.getElementById('passwordError').textContent = 'Mật khẩu phải có ít nhất 6 ký tự';
                return;
            }
            
            if (password !== confirmPassword) {
                document.getElementById('confirmPasswordError').textContent = 'Mật khẩu xác nhận không khớp';
                return;
            }
            
            const btn = document.getElementById('registerBtn');
            const btnText = btn.querySelector('.btn-text');
            const btnLoading = btn.querySelector('.btn-loading');
            
            btnText.style.display = 'none';
            btnLoading.style.display = 'inline';
            btn.disabled = true;

            const formData = new FormData(this);
            
            // Convert FormData to JSON object
            const formObject = {};
            formData.forEach((value, key) => {
                formObject[key] = value;
            });
            
            // Thêm redirect URL từ query string nếu có
            const urlParams = new URLSearchParams(window.location.search);
            const redirectUrl = urlParams.get('redirect');
            if (redirectUrl) {
                formObject.redirect = redirectUrl;
            }
            
            // Debug: Log form data
            console.log('Submitting registration...');
            console.log('Form data:', formObject);
            
            try {
                const response = await fetch('{{ route('register.submit') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(formObject)
                });

                console.log('Response status:', response.status);
                const data = await response.json();
                console.log('Response data:', data);
                
                // Log errors specifically
                if (data.errors) {
                    console.log('Validation errors:', data.errors);
                }

                if (data.success) {
                    document.getElementById('messageBox').innerHTML = `
                        <div class="alert alert-success" style="color: white; padding: 15px; margin-bottom: 15px; border-radius: 5px; background: #28a745; font-weight: 600;">
                            ✓ ${data.message}
                        </div>
                    `;
                    // Redirect after 2 seconds
                    setTimeout(() => {
                        window.location.href = data.redirect;
                    }, 2000);
                } else {
                    if (data.errors) {
                        // Display field errors
                        let errorMessages = '';
                        Object.keys(data.errors).forEach(key => {
                            const errorElement = document.getElementById(key + 'Error');
                            if (errorElement) {
                                errorElement.textContent = data.errors[key][0];
                            }
                            // Collect all errors for message box
                            errorMessages += data.errors[key][0] + '<br>';
                        });
                        
                        // Show all errors in message box
                        document.getElementById('messageBox').innerHTML = `
                            <div class="alert alert-danger" style="color: white; padding: 15px; margin-bottom: 15px; border-radius: 5px; background: #dc3545; font-weight: 600;">
                                ✗ Vui lòng kiểm tra lại thông tin:<br>${errorMessages}
                            </div>
                        `;
                    }
                    
                    if (data.message) {
                        document.getElementById('messageBox').innerHTML = `
                            <div class="alert alert-danger" style="color: white; padding: 15px; margin-bottom: 15px; border-radius: 5px; background: #dc3545; font-weight: 600;">
                                ✗ ${data.message}
                            </div>
                        `;
                    }
                    
                    btnText.style.display = 'inline';
                    btnLoading.style.display = 'none';
                    btn.disabled = false;
                }
            } catch (error) {
                console.error('Registration error:', error);
                document.getElementById('messageBox').innerHTML = `
                    <div class="alert alert-danger" style="color: white; padding: 15px; margin-bottom: 15px; border-radius: 5px; background: #dc3545; font-weight: 600;">
                        ✗ Có lỗi xảy ra. Vui lòng kiểm tra kết nối và thử lại!
                    </div>
                `;
                btnText.style.display = 'inline';
                btnLoading.style.display = 'none';
                btn.disabled = false;
            }
        });
    </script>
</body>
</html>
