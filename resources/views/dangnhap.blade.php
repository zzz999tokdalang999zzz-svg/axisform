<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập</title>
    <link rel="stylesheet" href="dangnhap.css">
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <h1>Đăng nhập</h1>
            <p class="subtitle">Chào mừng bạn quay trở lại</p>

            <form id="loginForm" class="login-form">
                <!-- Thông báo lỗi/thành công -->
                <div id="messageBox" class="message-box"></div>

                <!-- Trường nhập email -->
                <div class="form-group">
                    <label for="email">Email</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        placeholder="Nhập địa chỉ email"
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
                    <a href="#" class="forgot-password">Quên mật khẩu?</a>
                </div>

                <!-- Nút đăng nhập -->
                <button type="submit" class="login-btn" id="loginBtn">
                    <span class="btn-text">Đăng nhập</span>
                    <span class="btn-loading" style="display: none;">Đang xử lý...</span>
                </button>
            </form>

            <!-- Link đăng ký -->
            <div class="register-link">
                Chưa có tài khoản? <a href="dangky.html">Đăng ký ngay</a>
            </div>
        </div>
    </div>

    <script src="dangnhap.js"></script>
</body>
</html>