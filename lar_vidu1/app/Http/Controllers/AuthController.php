<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /** Form Đăng ký */
    public function showRegister()
    {
        return view('auth.register');
    }

    /** Xử lý Đăng ký + gửi email xác thực */
    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required','string','max:255'],
            'email'    => ['required','email','max:255','unique:users,email'],
            'password' => ['required','string','min:6','confirmed'], // cần input name="password_confirmation"
        ]);

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'role'     => 'customer',
        ]);

        // đăng nhập ngay để có auth()->user()
        Auth::login($user);

        // gửi mail xác thực (User implements MustVerifyEmail)
        $user->sendEmailVerificationNotification();

        // chuyển đến trang nhắc xác thực
        return redirect()->route('verification.notice')
            ->with('success', 'Vui lòng kiểm tra email để xác thực tài khoản.');
    }

    /** Form Đăng nhập */
    public function showLogin()
    {
        return view('auth.login');
    }

    /** Xử lý Đăng nhập (chặn nếu chưa verify) */
    public function login(Request $request)
    {
        $creds = $request->validate([
            'email'    => ['required','email'],
            'password' => ['required','string'],
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($creds, $remember)) {
            $request->session()->regenerate();

            // chưa xác thực email -> chuyển sang trang verify
            if (! Auth::user()->hasVerifiedEmail()) {
                return redirect()->route('verification.notice')
                    ->with('success', 'Tài khoản chưa xác thực. Vui lòng kiểm tra email.');
            }

            // đã xác thực: điều hướng theo role
            return Auth::user()->role === 'admin'
                ? redirect()->route('admin.dashboard')->with('success','Xin chào Admin!')
                : redirect()->route('home')->with('success','Đăng nhập thành công!');
        }

        return back()->withErrors(['email' => 'Email hoặc mật khẩu không đúng'])->withInput();
    }

    /** Đăng xuất */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success','Đã đăng xuất.');
    }
}
