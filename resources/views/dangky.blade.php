<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký tài khoản</title>
    <link rel="stylesheet" href="dangky.css">
</head>
<body>
    <div class="register-container">
        <div class="register-box">
            <h1>Đăng ký tài khoản</h1>
            <p class="subtitle">Tạo tài khoản mới để bắt đầu mua sắm</p>

            <form id="registerForm" class="register-form">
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

                <!-- Gender -->
                <div class="form-group">
                    <label for="gender">Giới tính</label>
                    <select id="gender" name="gender">
                        <option value="">Chọn giới tính</option>
                        <option value="male">Nam</option>
                        <option value="female">Nữ</option>
                        <option value="other">Khác</option>
                    </select>
                    <span class="error-message" id="genderError"></span>
                </div>

                <!-- Birth Date -->
                <div class="form-group">
                    <label for="birthDate">Ngày sinh</label>
                    <input 
                        type="date" 
                        id="birthDate" 
                        name="birthDate"
                    >
                    <span class="error-message" id="birthDateError"></span>
                </div>

                <!-- Address -->
                <div class="form-group">
                    <label for="address">Địa chỉ</label>
                    <textarea 
                        id="address" 
                        name="address" 
                        rows="3"
                        placeholder="Số nhà, đường, phường/xã, quận/huyện, tỉnh/thành phố"
                    ></textarea>
                    <span class="error-message" id="addressError"></span>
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
                Đã có tài khoản? <a href="dangnhap.html">Đăng nhập ngay</a>
            </div>
        </div>
    </div>

    <script src="dangky.js"></script>
</body>
</html>
