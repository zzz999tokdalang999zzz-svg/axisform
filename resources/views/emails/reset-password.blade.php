<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt lại mật khẩu</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fa;
        }
        .email-container {
            max-width: 600px;
            margin: 40px auto;
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }
        .email-header {
            background: linear-gradient(135deg, #5dade2 0%, #3498db 100%);
            padding: 40px 30px;
            text-align: center;
        }
        .logo {
            width: 80px;
            height: 80px;
            margin-bottom: 16px;
        }
        .email-header h1 {
            color: white;
            font-size: 28px;
            font-weight: 700;
            margin: 0;
        }
        .email-body {
            padding: 40px 30px;
        }
        .greeting {
            font-size: 18px;
            color: #1a1a1a;
            margin-bottom: 16px;
            font-weight: 600;
        }
        .message {
            font-size: 15px;
            color: #666;
            line-height: 1.6;
            margin-bottom: 24px;
        }
        .reset-button {
            display: inline-block;
            padding: 16px 40px;
            background: linear-gradient(135deg, #5dade2 0%, #3498db 100%);
            color: white !important;
            text-decoration: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            margin: 20px 0;
            box-shadow: 0 4px 12px rgba(93, 173, 226, 0.3);
            transition: all 0.3s;
        }
        .reset-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(93, 173, 226, 0.4);
        }
        .button-container {
            text-align: center;
        }
        .alternative-link {
            margin-top: 24px;
            padding: 16px;
            background: #f8f9fa;
            border-radius: 8px;
            border-left: 4px solid #5dade2;
        }
        .alternative-link p {
            font-size: 13px;
            color: #666;
            margin: 0 0 8px 0;
        }
        .alternative-link a {
            color: #5dade2;
            word-break: break-all;
            font-size: 13px;
        }
        .warning {
            margin-top: 24px;
            padding: 16px;
            background: #fff3cd;
            border-radius: 8px;
            border-left: 4px solid #ffc107;
        }
        .warning p {
            font-size: 14px;
            color: #856404;
            margin: 0;
            line-height: 1.5;
        }
        .email-footer {
            background: #f8f9fa;
            padding: 30px;
            text-align: center;
            border-top: 1px solid #e5e5e5;
        }
        .email-footer p {
            font-size: 13px;
            color: #999;
            margin: 8px 0;
            line-height: 1.5;
        }
        .email-footer a {
            color: #5dade2;
            text-decoration: none;
        }
        .social-links {
            margin-top: 16px;
        }
        .social-links a {
            display: inline-block;
            margin: 0 8px;
            color: #999;
            text-decoration: none;
            font-size: 20px;
        }
        .otp-box {
            margin: 30px 0;
            padding: 30px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 16px;
            text-align: center;
        }
        .otp-label {
            color: white;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .otp-code {
            font-size: 48px;
            font-weight: 800;
            color: white;
            letter-spacing: 8px;
            font-family: 'Courier New', monospace;
            text-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }
        .otp-expire {
            color: rgba(255,255,255,0.9);
            font-size: 13px;
            margin-top: 12px;
        }
        @media only screen and (max-width: 600px) {
            .email-container {
                margin: 20px;
            }
            .email-header, .email-body, .email-footer {
                padding: 30px 20px;
            }
            .email-header h1 {
                font-size: 24px;
            }
            .reset-button {
                display: block;
                padding: 14px 24px;
            }
            .otp-code {
                font-size: 36px;
                letter-spacing: 6px;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="email-header">
            <img src="{{ asset('img/logoweb011.png') }}" alt="Axis & Form" class="logo">
            <h1>Mã OTP đặt lại mật khẩu</h1>
        </div>

        <!-- Body -->
        <div class="email-body">
            <div class="greeting">Xin chào!</div>
            
            <div class="message">
                Bạn nhận được email này vì chúng tôi đã nhận được yêu cầu đặt lại mật khẩu cho tài khoản của bạn.
            </div>

            <!-- OTP Box -->
            <div class="otp-box">
                <div class="otp-label">Mã OTP của bạn</div>
                <div class="otp-code">{{ $otp }}</div>
                <div class="otp-expire">Có hiệu lực trong 5 phút</div>
            </div>

            <div class="message">
                Hoặc click vào nút bên dưới để tiếp tục:
            </div>

            <div class="button-container">
                <a href="{{ $resetLink }}" class="reset-button">Đặt lại mật khẩu</a>
            </div>

            <div class="message" style="margin-top: 24px;">
                Link này sẽ hết hạn sau <strong>60 phút</strong>.
            </div>

            <!-- Alternative Link -->
            <div class="alternative-link">
                <p><strong>Nếu nút không hoạt động, copy link này vào trình duyệt:</strong></p>
                <a href="{{ $resetLink }}">{{ $resetLink }}</a>
            </div>

            <!-- Warning -->
            <div class="warning">
                <p>
                    ⚠️ <strong>Lưu ý:</strong> Nếu bạn không yêu cầu đặt lại mật khẩu, vui lòng bỏ qua email này. 
                    Không cần thực hiện bất kỳ hành động nào.
                </p>
            </div>
        </div>

        <!-- Footer -->
        <div class="email-footer">
            <p><strong>Axis & Form</strong></p>
            <p>Nội thất cao cấp - Thiết kế & Thi công</p>
            <p>Email: support@axisandform.com | Hotline: 1900-xxxx</p>
            <p>Địa chỉ: 123 Đường ABC, Quận XYZ, TP.HCM</p>
            
            <div class="social-links">
                <a href="#">📘</a>
                <a href="#">📷</a>
                <a href="#">🐦</a>
            </div>

            <p style="margin-top: 20px;">
                © {{ date('Y') }} Axis & Form. All rights reserved.
            </p>
            
            <p style="font-size: 11px; color: #ccc; margin-top: 16px;">
                Email này được gửi tự động. Vui lòng không trả lời email này.
            </p>
        </div>
    </div>
</body>
</html>
