<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;

class GoogleAuthController extends Controller
{
    /**
     * Redirect to Google OAuth page
     */
    public function redirectToGoogle()
    {
        return Socialite::driver('google')
            ->with(['prompt' => 'select_account'])
            ->redirect();
    }

    /**
     * Handle Google OAuth callback
     */
    public function handleGoogleCallback()
    {
        try {
            // Configure Guzzle to use certificate bundle for SSL
            $guzzle = new \GuzzleHttp\Client([
                'verify' => base_path('cacert.pem')
            ]);
            
            $googleUser = Socialite::driver('google')
                ->setHttpClient($guzzle)
                ->stateless()
                ->user();
            
            // Tìm user theo google_id hoặc email
            $user = User::where('google_id', $googleUser->getId())
                       ->orWhere('email', $googleUser->getEmail())
                       ->first();

            if ($user) {
                // User đã tồn tại - cập nhật thông tin Google
                $user->update([
                    'google_id' => $googleUser->getId(),
                    'avatar' => $googleUser->getAvatar(),
                ]);
            } else {
                // Tạo user mới từ Google account
                $user = User::create([
                    'google_id' => $googleUser->getId(),
                    'full_name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'avatar' => $googleUser->getAvatar(),
                    'username' => $this->generateUniqueUsername($googleUser->getEmail()),
                    'role' => 'customer',
                    'is_eligible_for_role_request' => true,
                    'email_verified_at' => now(),
                    'password' => null, // Không cần password cho Google login
                ]);
            }

            // Đăng nhập user
            Auth::login($user, true); // true = remember me
            
            // Lưu session
            request()->session()->regenerate();
            
            \Log::info('Google login successful', [
                'user_id' => $user->id,
                'email' => $user->email,
                'google_id' => $user->google_id
            ]);

            // Redirect về trang chủ với thông báo thành công
            return redirect('/')
                ->with('success', 'Đăng nhập thành công với Google!');
                
        } catch (\Exception $e) {
            \Log::error('Google login error: ' . $e->getMessage());
            
            return redirect('/login')
                ->with('error', 'Đăng nhập Google thất bại. Vui lòng thử lại.');
        }
    }

    /**
     * Generate unique username from email
     */
    private function generateUniqueUsername($email)
    {
        $username = explode('@', $email)[0];
        $username = preg_replace('/[^a-zA-Z0-9]/', '', $username);
        
        // Kiểm tra username đã tồn tại chưa
        $originalUsername = $username;
        $counter = 1;
        
        while (User::where('username', $username)->exists()) {
            $username = $originalUsername . $counter;
            $counter++;
        }
        
        return strtolower($username);
    }
}
