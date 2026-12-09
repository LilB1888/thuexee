<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Hiển thị trang đăng nhập
     */
    public function showLogin()
    {
        if (Auth::check()) {
            return Auth::user()->role === 'admin'
                ? redirect()->route('admin.dashboard')
                : redirect()->route('customer.dashboard');
        }

        return view('auth.login');
    }

    /**
     * Xử lý đăng nhập (hỗ trợ cả Email hoặc Số điện thoại)
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'string'],
            'password' => ['required'],
        ], [
            'email.required' => 'Vui lòng nhập Email hoặc Số điện thoại.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
        ]);

        $identifier = trim($request->input('email'));
        $field = filter_var($identifier, FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';

        $credentials = [
            $field => $identifier,
            'password' => $request->input('password'),
        ];

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            if (Auth::user()->role === 'admin') {
                return redirect()
                    ->route('admin.dashboard')
                    ->with('success', 'Đăng nhập Admin thành công.');
            }

            return redirect()
                ->route('customer.dashboard')
                ->with('success', 'Đăng nhập thành công.');
        }

        return back()
            ->withErrors([
                'email' => 'Email/Số điện thoại hoặc mật khẩu không chính xác.',
            ])
            ->withInput($request->only('email'));
    }

    /**
     * Hiển thị trang đăng ký
     */
    public function showRegister()
    {
        if (Auth::check()) {
            return Auth::user()->role === 'admin'
                ? redirect()->route('admin.dashboard')
                : redirect()->route('customer.dashboard');
        }

        return view('auth.register');
    }

    /**
     * Xử lý đăng ký
     */
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'email', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20', 'unique:users,phone'],
            'password' => ['required', 'min:6', 'confirmed'],
        ], [
            'name.required' => 'Vui lòng nhập họ tên.',
            'name.min' => 'Họ tên phải có ít nhất 2 ký tự.',

            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email không đúng định dạng.',
            'email.unique' => 'Email này đã được đăng ký.',

            'phone.unique' => 'Số điện thoại này đã được sử dụng.',

            'password.required' => 'Vui lòng nhập mật khẩu.',
            'password.min' => 'Mật khẩu phải có ít nhất 6 ký tự.',
            'password.confirmed' => 'Xác nhận mật khẩu không khớp.',
        ]);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'password' => Hash::make($data['password']),
            'role' => 'customer',
        ]);

        return redirect()
            ->route('login')
            ->with('success', 'Đăng ký thành công. Vui lòng đăng nhập.');
    }

    /**
     * Hiển thị form quên mật khẩu (nhập email hoặc số điện thoại)
     */
    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    /**
     * Xác thực email hoặc số điện thoại khi quên mật khẩu
     */
    public function verifyForgotPassword(Request $request)
    {
        $request->validate([
            'identifier' => ['required', 'string'],
        ], [
            'identifier.required' => 'Vui lòng nhập Email hoặc Số điện thoại của bạn.',
        ]);

        $identifier = trim($request->input('identifier'));

        $user = User::where('email', $identifier)
            ->orWhere('phone', $identifier)
            ->first();

        if (! $user) {
            return back()
                ->withErrors([
                    'identifier' => 'Không tìm thấy tài khoản tương ứng với Email hoặc Số điện thoại này.',
                ])
                ->withInput();
        }

        // Lưu user_id vào session để xác nhận bước đổi mật khẩu
        $request->session()->put('password_reset_user_id', $user->id);

        return redirect()->route('password.reset');
    }

    /**
     * Hiển thị trang đặt lại mật khẩu mới
     */
    public function showResetPassword(Request $request)
    {
        if (! $request->session()->has('password_reset_user_id')) {
            return redirect()
                ->route('password.request')
                ->with('error', 'Vui lòng xác thực Email hoặc Số điện thoại trước.');
        }

        $user = User::find($request->session()->get('password_reset_user_id'));

        if (! $user) {
            $request->session()->forget('password_reset_user_id');

            return redirect()->route('password.request');
        }

        return view('auth.reset-password', compact('user'));
    }

    /**
     * Lưu mật khẩu mới
     */
    public function resetPassword(Request $request)
    {
        if (! $request->session()->has('password_reset_user_id')) {
            return redirect()
                ->route('password.request')
                ->with('error', 'Phiên đặt lại mật khẩu đã hết hạn.');
        }

        $request->validate([
            'password' => ['required', 'min:6', 'confirmed'],
        ], [
            'password.required' => 'Vui lòng nhập mật khẩu mới.',
            'password.min' => 'Mật khẩu phải có ít nhất 6 ký tự.',
            'password.confirmed' => 'Xác nhận mật khẩu mới không khớp.',
        ]);

        $user = User::findOrFail($request->session()->get('password_reset_user_id'));

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        $request->session()->forget('password_reset_user_id');

        return redirect()
            ->route('login')
            ->with('success', 'Đặt lại mật khẩu thành công! Bạn có thể đăng nhập ngay với mật khẩu mới.');
    }

    /**
     * Đăng xuất
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Đã đăng xuất.');
    }
}
