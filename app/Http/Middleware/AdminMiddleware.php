<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
{
    // SỬA: Thêm guard('admin') vào trước check()
    if (!Auth::guard('admin')->check()) {
        
        // Chưa đăng nhập Admin thì đá về trang login admin
        return redirect()->route('admin.login')->with('error', 'Vui lòng đăng nhập quản trị!'); 
    }

    return $next($request);
}
}