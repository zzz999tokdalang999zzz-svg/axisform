<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang chủ - Interior Shop</title>
    <style>
        /* Force sticky header */
        .header {
            position: sticky !important;
            top: 0 !important;
            z-index: 9999 !important;
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            max-width: 600px;
            width: 90%;
        }
        h1 {
            color: #333;
            margin-bottom: 20px;
            text-align: center;
        }
        .welcome-message {
            background: #f0f7ff;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            border-left: 4px solid #667eea;
        }
        .user-info {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .user-info p {
            margin: 10px 0;
            color: #555;
        }
        .user-info strong {
            color: #333;
            display: inline-block;
            min-width: 120px;
        }
        .btn-group {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }
        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-block;
        }
        .btn-primary {
            background: #667eea;
            color: white;
        }
        .btn-primary:hover {
            background: #5568d3;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        .btn-secondary:hover {
            background: #5a6268;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(108, 117, 125, 0.4);
        }
        .btn-danger {
            background: #dc3545;
            color: white;
        }
        .btn-danger:hover {
            background: #c82333;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(220, 53, 69, 0.4);
        }
        .guest-message {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
        }
    </style>
</head>
<body>
    <div class="container">
        @auth
            <div class="welcome-message">
                <h1>🎉 Xin chào, {{ Auth::user()->full_name }}!</h1>
                <p style="text-align: center; color: #666; margin-top: 10px;">
                    Chào mừng bạn quay trở lại Interior Shop
                </p>
            </div>

            <div class="user-info">
                <h3 style="margin-bottom: 15px; color: #667eea;">📋 Thông tin tài khoản</h3>
                <p><strong>Họ tên:</strong> {{ Auth::user()->full_name }}</p>
                <p><strong>Email:</strong> {{ Auth::user()->email }}</p>
                <p><strong>Số điện thoại:</strong> {{ Auth::user()->phone_number }}</p>
                
                @if(Auth::user()->gender)
                    <p><strong>Giới tính:</strong> 
                        @if(Auth::user()->gender == 'male') Nam
                        @elseif(Auth::user()->gender == 'female') Nữ
                        @else Khác
                        @endif
                    </p>
                @endif
                
                @if(Auth::user()->birth_date)
                    <p><strong>Ngày sinh:</strong> {{ Auth::user()->birth_date->format('d/m/Y') }}</p>
                @endif
                
                @if(Auth::user()->address)
                    <p><strong>Địa chỉ:</strong> {{ Auth::user()->address }}</p>
                @endif
                
                <p><strong>Ngày tạo:</strong> {{ Auth::user()->created_at->format('d/m/Y H:i') }}</p>
            </div>

            <div class="btn-group">
                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn-danger">Đăng xuất</button>
                </form>
            </div>
        @else
            <h1>👋 Chào mừng đến Interior Shop</h1>
            
            <div class="guest-message">
                <p>Vui lòng đăng nhập hoặc đăng ký để tiếp tục</p>
            </div>

            <div class="btn-group">
                <a href="{{ route('login') }}" class="btn btn-primary">Đăng nhập</a>
                <a href="{{ route('register') }}" class="btn btn-secondary">Đăng ký</a>
            </div>
        @endauth
    </div>
</body>
</html>
