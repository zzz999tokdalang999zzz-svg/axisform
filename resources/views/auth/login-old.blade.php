<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Đăng nhập</title>
    <link rel="stylesheet" href="{{ asset('css/dangnhap.css') }}">
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <h1>Đăng nhập</h1>
            <p class="subtitle">Chào mừng bạn quay trở lại</p>

            <form id="loginForm" class="login-form" autocomplete="off">
                @csrf
                <!-- Thông báo lỗi/thành công -->
                <div id="messageBox" class="message-box" style="margin-bottom: 15px; min-height: 20px;"></div>

                <!-- Trường nhập email -->
                <div class="form-group">
                    <label for="email">Email</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        placeholder="Nhập địa chỉ email"
                        autocomplete="off"
                        required
                    >
                    <span class="error-message" id="emailError"></span>
                </div>

                <!-- Trường nhập password -->
                <div class="form-group">
                    <label for="password">Mật khẩu</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        placeholder="Nhập mật khẩu"
                        autocomplete="new-password"
                        required
                    >
                    <span class="error-message" id="passwordError"></span>
                </div>

                <!-- Remember me và Forgot password -->
                <div class="form-options">
                    <label class="remember-me">
                        <input type="checkbox" id="rememberMe" name="rememberMe">
                        <span>Ghi nhớ đăng nhập</span>
                    </label>
                    <a href="#" class="forgot-password" onclick="alert('Chức năng đang phát triển. Vui lòng liên hệ admin để reset mật khẩu.'); return false;">Quên mật khẩu?</a>
                </div>

                <!-- Nút đăng nhập -->
                <button type="submit" class="login-btn" id="loginBtn">
                    <span class="btn-text">Đăng nhập</span>
                    <span class="btn-loading" style="display: none;">Đang xử lý...</span>
                </button>
            </form>

            <!-- Link đăng ký -->
            <div class="register-link">
                Chưa có tài khoản? <a href="{{ route('register') }}">Đăng ký ngay</a>
            </div>
        </div>
    </div>

    <script>
        // ✅ CLEAR FORM on page load (sau khi logout hoặc mở lại trang)
        window.addEventListener('DOMContentLoaded', function() {
            document.getElementById('loginForm').reset();
            document.getElementById('messageBox').innerHTML = '';
            document.querySelectorAll('.error-message').forEach(el => el.textContent = '');
        });

        document.getElementById('loginForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            // Clear previous errors
            document.querySelectorAll('.error-message').forEach(el => el.textContent = '');
            document.getElementById('messageBox').innerHTML = '';
            
            const btn = document.getElementById('loginBtn');
            const btnText = btn.querySelector('.btn-text');
            const btnLoading = btn.querySelector('.btn-loading');
            
            btnText.style.display = 'none';
            btnLoading.style.display = 'inline';
            btn.disabled = true;

            const formData = new FormData(this);
            
            // Thêm redirect URL từ query string nếu có
            const urlParams = new URLSearchParams(window.location.search);
            const redirectUrl = urlParams.get('redirect');
            if (redirectUrl) {
                formData.append('redirect', redirectUrl);
            }
            
            console.log('Submitting login...');
            
            try {
                const response = await fetch('{{ route('login.submit') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: formData
                });

                console.log('🔍 Response status:', response.status);
                console.log('🔍 Response OK:', response.ok);
                
                const data = await response.json();
                console.log('🔍 Response data:', data);
                console.log('🔍 data.success:', data.success);
                console.log('🔍 data.message:', data.message);

                if (data.success) {
                    // ✅ RESET RECENTLY VIEWED on login
                    if (data.clearRecentlyViewed) {
                        localStorage.removeItem('recentlyViewed');
                        console.log('🗑️ Recently viewed products cleared on login');
                    }
                    
                    // ✅ CLEAR FORM INPUTS  
                    document.getElementById('loginForm').reset();
                    
                    document.getElementById('messageBox').innerHTML = `
                        <div class="alert alert-success" style="color: white; padding: 15px; margin-bottom: 15px; border-radius: 5px; background: #28a745; font-weight: 600;">
                            ✓ ${data.message}
                        </div>
                    `;
                    setTimeout(() => {
                        window.location.href = data.redirect;
                    }, 1000);
                } else {
                    if (data.errors) {
                        Object.keys(data.errors).forEach(key => {
                            const errorElement = document.getElementById(key + 'Error');
                            if (errorElement) {
                                errorElement.textContent = data.errors[key][0];
                            }
                        });
                    }
                    
                    if (data.message) {
                        console.log('🔴 HIỂN THỊ LỖI:', data.message); // DEBUG
                        const errorHTML = `
                            <div class="alert alert-danger" style="color: white !important; padding: 20px !important; margin: 0 0 20px 0 !important; border-radius: 8px !important; background: #dc3545 !important; font-weight: 600 !important; display: block !important; visibility: visible !important; opacity: 1 !important; z-index: 9999 !important; position: relative !important; border: 3px solid #c82333 !important; box-shadow: 0 4px 12px rgba(220, 53, 69, 0.4) !important; font-size: 15px !important;">
                                <strong style="font-size: 18px;">✗ ${data.message}</strong>
                            </div>
                        `;
                        document.getElementById('messageBox').innerHTML = errorHTML;
                        document.getElementById('messageBox').style.display = 'block';
                        document.getElementById('messageBox').style.visibility = 'visible';
                        console.log('✅ Đã set innerHTML:', errorHTML);
                        
                        // Scroll lên đầu để thấy thông báo
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                        
                        // Alert backup nếu vẫn không thấy (để test)
                        setTimeout(() => {
                            if (window.getComputedStyle(document.getElementById('messageBox')).display === 'none') {
                                alert('❌ ' + data.message);
                            }
                        }, 100);
                    }
                    
                    btnText.style.display = 'inline';
                    btnLoading.style.display = 'none';
                    btn.disabled = false;
                }
            } catch (error) {
                console.error('❌ Login error:', error);
                const errorHTML = `
                    <div class="alert alert-danger" style="color: white !important; padding: 20px !important; margin: 0 0 20px 0 !important; border-radius: 8px !important; background: #dc3545 !important; font-weight: 600 !important; display: block !important; visibility: visible !important; opacity: 1 !important; z-index: 9999 !important; position: relative !important; border: 3px solid #c82333 !important; box-shadow: 0 4px 12px rgba(220, 53, 69, 0.4) !important; font-size: 15px !important;">
                        <strong style="font-size: 18px;">✗ Có lỗi xảy ra. Vui lòng kiểm tra kết nối và thử lại!</strong>
                    </div>
                `;
                document.getElementById('messageBox').innerHTML = errorHTML;
                document.getElementById('messageBox').style.display = 'block';
                document.getElementById('messageBox').style.visibility = 'visible';
                window.scrollTo({ top: 0, behavior: 'smooth' });
                
                // Alert backup
                alert('❌ Có lỗi xảy ra: ' + error.message);
                
                btnText.style.display = 'inline';
                btnLoading.style.display = 'none';
                btn.disabled = false;
            }
        });
    </script>
</body>
</html>
