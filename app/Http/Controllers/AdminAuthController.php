<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthController extends Controller
{
    // 1. Hiện Form đăng nhập
    public function showLogin()
    {
        // Nếu đã đăng nhập rồi thì đá sang Dashboard luôn
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    // 2. Xử lý logic đăng nhập
    public function login(Request $request)
    {
        $request->validate([
            'admin_name' => 'required',
            'password'   => 'required',
        ]);

        // Thử đăng nhập
        if (Auth::guard('admin')->attempt([
            'admin_name' => $request->admin_name,
            'password' => $request->password
        ])) {
            return redirect()->route('admin.dashboard');
        }

        // Thất bại
        return back()->with('error', 'Sai tài khoản hoặc mật khẩu!');
    }

    // 3. Đăng xuất
    public function logout()
    {
        Auth::guard('admin')->logout();
        return redirect()->route('admin.login');
    }
}