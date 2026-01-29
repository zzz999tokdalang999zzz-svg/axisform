<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    // Hiển thị form đăng nhập
    public function showLoginForm()
    {
        // Redirect to home with query parameter to trigger login modal
        return redirect('/?show_modal=login');
    }

    // Hiển thị form đăng ký
    public function showRegisterForm()
    {
        // Redirect to home with query parameter to trigger register modal
        return redirect('/?show_modal=register');
    }

    // Xử lý đăng nhập
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|min:6',
        ], [
            'email.required' => 'Email không được để trống',
            'email.email' => 'Email không hợp lệ',
            'password.required' => 'Mật khẩu không được để trống',
            'password.min' => 'Mật khẩu phải có ít nhất 6 ký tự',
        ]);

        if ($validator->fails()) {
            // Check if AJAX request
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }
            return back()->withErrors($validator)->withInput();
        }

        $credentials = $request->only('email', 'password');
        $remember = $request->filled('remember');

        // Debug logging
        \Log::info('Login attempt', [
            'email' => $request->email,
            'remember' => $remember,
            'has_remember' => $request->has('remember'),
            'remember_value' => $request->input('remember')
        ]);

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            
            // Get user
            $user = Auth::user();
            
            // Save session explicitly
            $request->session()->put('auth.user_id', $user->id);
            $request->session()->save();
            
            \Log::info('Login successful', [
                'user_id' => $user->id,
                'session_id' => $request->session()->getId(),
                'remember' => $remember
            ]);
            
            // Nếu là admin → redirect về /admin dashboard
            if ($user->role === 'admin') {
                $redirectUrl = url('/admin');
            } else {
                // Customer → redirect về trang được chỉ định hoặc trang chủ
                $redirectUrl = $request->input('redirect', url('/'));
            }
            
            // Check if AJAX request
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Đăng nhập thành công!',
                    'redirect' => $redirectUrl,
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->full_name,
                        'email' => $user->email
                    ]
                ]);
            }
            
            // Normal form submission - redirect directly
            return redirect($redirectUrl)
                ->with('success', 'Đăng nhập thành công!')
                ->with('user_name', $user->full_name);
        }

        // Check if AJAX request
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'Email hoặc mật khẩu không chính xác'
            ], 422);
        }
        
        return back()->withErrors(['email' => 'Email hoặc mật khẩu không chính xác'])->withInput($request->only('email'));
    }

    // Xử lý đăng ký
    public function register(Request $request)
    {
        // Log request data for debugging
        \Log::info('Register request:', $request->all());
        
        $validator = Validator::make($request->all(), [
            'fullName' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'confirmPassword' => 'required|same:password',
            'phoneNumber' => 'required|string|max:20',
        ], [
            'fullName.required' => 'Họ tên không được để trống',
            'fullName.max' => 'Họ tên không được quá 100 ký tự',
            'email.required' => 'Email không được để trống',
            'email.email' => 'Email không hợp lệ',
            'email.unique' => 'Email đã được sử dụng',
            'password.required' => 'Mật khẩu không được để trống',
            'password.min' => 'Mật khẩu phải có ít nhất 6 ký tự',
            'confirmPassword.required' => 'Vui lòng xác nhận mật khẩu',
            'confirmPassword.same' => 'Mật khẩu xác nhận không khớp',
            'phoneNumber.required' => 'Số điện thoại không được để trống',
            'phoneNumber.max' => 'Số điện thoại không hợp lệ',
        ]);

        if ($validator->fails()) {
            \Log::error('Validation failed:', $validator->errors()->toArray());
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $user = User::create([
                'full_name' => $request->fullName,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'phone_number' => $request->phoneNumber,
                'gender' => null,
                'birth_date' => null,
                'address' => null,
            ]);
            
            \Log::info('User created successfully:', ['id' => $user->id, 'email' => $user->email]);

            // Lấy redirect URL hoặc về trang đăng nhập
            $redirectUrl = $request->input('redirect', route('login'));
            
            // Không auto login, redirect về trang đăng nhập (hoặc URL được chỉ định)
            return response()->json([
                'success' => true,
                'message' => 'Đăng ký thành công! Vui lòng đăng nhập.',
                'redirect' => $redirectUrl
            ]);
        } catch (\Exception $e) {
            \Log::error('Registration error:', ['message' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra. Vui lòng thử lại!'
            ], 500);
        }
    }

    // Xử lý đăng xuất
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/')->with('success', 'Đã đăng xuất thành công!');
    }

    // Forgot Password - Gửi email reset với OTP
    public function forgotPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
        ], [
            'email.required' => 'Email không được để trống',
            'email.email' => 'Email không hợp lệ',
            'email.exists' => 'Email không tồn tại trong hệ thống',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Xóa token cũ nếu có
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        // Tạo token mới và OTP (6 số)
        $token = Str::random(64);
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        
        DB::table('password_reset_tokens')->insert([
            'email' => $request->email,
            'token' => $token,
            'otp' => $otp,
            'created_at' => now()
        ]);

        // Tạo link reset password
        $resetLink = url('/reset-password?token=' . $token . '&email=' . urlencode($request->email));

        // Gửi email với OTP
        try {
            \Log::info('Sending password reset email with OTP:', [
                'email' => $request->email,
                'link' => $resetLink,
                'token' => $token,
                'otp' => $otp
            ]);

            Mail::send('emails.reset-password', [
                'resetLink' => $resetLink,
                'otp' => $otp
            ], function($message) use ($request) {
                $message->to($request->email);
                $message->subject('Mã OTP đặt lại mật khẩu - Axis & Form');
            });

            return response()->json([
                'success' => true,
                'message' => 'Link đặt lại mật khẩu đã được gửi đến email của bạn. Vui lòng kiểm tra hộp thư.'
            ]);
        } catch (\Exception $e) {
            \Log::error('Send email error:', ['message' => $e->getMessage()]);
            
            return response()->json([
                'success' => false,
                'message' => 'Không thể gửi email. Vui lòng thử lại sau.'
            ], 500);
        }
    }

    // Verify OTP
    public function verifyOTP(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'token' => 'required',
            'otp' => 'required|digits:6',
        ], [
            'email.required' => 'Email không được để trống',
            'token.required' => 'Token không hợp lệ',
            'otp.required' => 'Mã OTP không được để trống',
            'otp.digits' => 'Mã OTP phải có 6 số',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
                'message' => 'Dữ liệu không hợp lệ'
            ], 422);
        }

        // Kiểm tra token và OTP
        $resetToken = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->where('token', $request->token)
            ->first();

        if (!$resetToken) {
            return response()->json([
                'success' => false,
                'message' => 'Thông tin không hợp lệ'
            ], 422);
        }

        // Kiểm tra OTP
        if ($resetToken->otp !== $request->otp) {
            return response()->json([
                'success' => false,
                'message' => 'Mã OTP không chính xác'
            ], 422);
        }

        // Kiểm tra thời gian (5 phút)
        $createdAt = \Carbon\Carbon::parse($resetToken->created_at);
        if ($createdAt->addMinutes(5)->isPast()) {
            return response()->json([
                'success' => false,
                'message' => 'Mã OTP đã hết hạn. Vui lòng gửi lại.'
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => 'Xác minh OTP thành công'
        ]);
    }

    // Reset Password - Form
    public function showResetForm(Request $request)
    {
        $token = $request->query('token');
        $email = $request->query('email');

        // Kiểm tra token có hợp lệ không
        $resetToken = DB::table('password_reset_tokens')
            ->where('email', $email)
            ->where('token', $token)
            ->first();

        if (!$resetToken) {
            return redirect('/')->with('error', 'Link đặt lại mật khẩu không hợp lệ hoặc đã hết hạn.');
        }

        // Kiểm tra token đã quá 60 phút chưa
        $createdAt = \Carbon\Carbon::parse($resetToken->created_at);
        if ($createdAt->addMinutes(60)->isPast()) {
            DB::table('password_reset_tokens')->where('email', $email)->delete();
            return redirect('/')->with('error', 'Link đặt lại mật khẩu đã hết hạn.');
        }

        return view('auth.reset-password', compact('token', 'email'));
    }

    // Reset Password - Process
    public function resetPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
            'password' => 'required|min:6|confirmed',
            'token' => 'required'
        ], [
            'email.required' => 'Email không được để trống',
            'email.email' => 'Email không hợp lệ',
            'email.exists' => 'Email không tồn tại',
            'password.required' => 'Mật khẩu không được để trống',
            'password.min' => 'Mật khẩu phải có ít nhất 6 ký tự',
            'password.confirmed' => 'Mật khẩu xác nhận không khớp',
            'token.required' => 'Token không hợp lệ'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Kiểm tra token
        $resetToken = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->where('token', $request->token)
            ->first();

        if (!$resetToken) {
            return response()->json([
                'success' => false,
                'message' => 'Token không hợp lệ'
            ], 422);
        }

        // Kiểm tra thời gian token
        $createdAt = \Carbon\Carbon::parse($resetToken->created_at);
        if ($createdAt->addMinutes(60)->isPast()) {
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();
            return response()->json([
                'success' => false,
                'message' => 'Token đã hết hạn'
            ], 422);
        }

        // Cập nhật mật khẩu
        $user = User::where('email', $request->email)->first();
        $user->password = Hash::make($request->password);
        $user->save();

        // Xóa token
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Đặt lại mật khẩu thành công! Vui lòng đăng nhập.',
            'redirect' => url('/')
        ]);
    }
}
