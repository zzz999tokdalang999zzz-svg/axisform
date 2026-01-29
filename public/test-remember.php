<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Remember Me</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .info-box {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .info-box h2 {
            margin-top: 0;
            color: #333;
        }
        .cookie-item {
            padding: 10px;
            background: #f9f9f9;
            border-left: 3px solid #5dade2;
            margin: 10px 0;
        }
        .cookie-name {
            font-weight: bold;
            color: #5dade2;
        }
        .cookie-value {
            font-family: monospace;
            font-size: 12px;
            color: #666;
            word-break: break-all;
        }
        .status {
            padding: 5px 10px;
            border-radius: 4px;
            display: inline-block;
            font-weight: bold;
        }
        .status.yes {
            background: #d4edda;
            color: #155724;
        }
        .status.no {
            background: #f8d7da;
            color: #721c24;
        }
        button {
            background: #5dade2;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }
        button:hover {
            background: #3498db;
        }
    </style>
</head>
<body>
    <div class="info-box">
        <h2>🔐 Kiểm tra Remember Me</h2>
        
        <?php
        session_start();
        require __DIR__.'/vendor/autoload.php';
        $app = require_once __DIR__.'/bootstrap/app.php';
        $kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
        $response = $kernel->handle(
            $request = Illuminate\Http\Request::capture()
        );
        
        $isLoggedIn = Auth::check();
        $user = Auth::user();
        ?>
        
        <p><strong>Trạng thái đăng nhập:</strong> 
            <span class="status <?php echo $isLoggedIn ? 'yes' : 'no'; ?>">
                <?php echo $isLoggedIn ? 'ĐÃ ĐĂNG NHẬP' : 'CHƯA ĐĂNG NHẬP'; ?>
            </span>
        </p>
        
        <?php if ($isLoggedIn): ?>
            <p><strong>User:</strong> <?php echo $user->email; ?> (ID: <?php echo $user->id; ?>)</p>
            <p><strong>Remember Token trong DB:</strong> 
                <span class="status <?php echo $user->remember_token ? 'yes' : 'no'; ?>">
                    <?php echo $user->remember_token ? 'CÓ' : 'KHÔNG'; ?>
                </span>
            </p>
        <?php endif; ?>
    </div>
    
    <div class="info-box">
        <h2>🍪 Cookies hiện tại</h2>
        <?php
        $cookies = $_COOKIE;
        $hasRememberCookie = false;
        
        if (empty($cookies)) {
            echo '<p>Không có cookie nào!</p>';
        } else {
            foreach ($cookies as $name => $value) {
                echo '<div class="cookie-item">';
                echo '<div class="cookie-name">' . htmlspecialchars($name) . '</div>';
                
                if (str_contains($name, 'remember')) {
                    $hasRememberCookie = true;
                    echo '<div class="cookie-value" style="color: green;"><strong>✓ REMEMBER COOKIE!</strong><br>' . htmlspecialchars(substr($value, 0, 50)) . '...</div>';
                } else {
                    echo '<div class="cookie-value">' . htmlspecialchars(substr($value, 0, 50)) . (strlen($value) > 50 ? '...' : '') . '</div>';
                }
                
                echo '</div>';
            }
        }
        ?>
        
        <p style="margin-top: 20px;">
            <strong>Remember Cookie:</strong>
            <span class="status <?php echo $hasRememberCookie ? 'yes' : 'no'; ?>">
                <?php echo $hasRememberCookie ? 'TỒN TẠI' : 'KHÔNG CÓ'; ?>
            </span>
        </p>
    </div>
    
    <div class="info-box">
        <h2>📋 Hướng dẫn test Remember Me</h2>
        <ol>
            <li>Đăng nhập với checkbox "Remember me" được TICK</li>
            <li>Làm mới trang này và kiểm tra có remember cookie</li>
            <li>ĐÓNG TẤT CẢ TAB và trình duyệt HOÀN TOÀN</li>
            <li>Mở lại trình duyệt và vào trang này</li>
            <li>Nếu remember me hoạt động → vẫn thấy "ĐÃ ĐĂNG NHẬP"</li>
        </ol>
        
        <button onclick="location.reload()">🔄 Làm mới trang</button>
        <button onclick="location.href='<?php echo url('/'); ?>'">🏠 Về trang chủ</button>
        <?php if ($isLoggedIn): ?>
            <button onclick="if(confirm('Bạn có chắc muốn đăng xuất?')) location.href='<?php echo url('/logout'); ?>'">🚪 Đăng xuất</button>
        <?php endif; ?>
    </div>
</body>
</html>
