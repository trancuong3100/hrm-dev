<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserCred;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    // ==========================================
    // PHẦN 1: ĐĂNG KÝ - ĐĂNG NHẬP - ĐĂNG XUẤT
    // ==========================================

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:user_cred,email',
            'phonenum' => 'required|numeric|unique:user_cred,phonenum',
            'password' => 'required|min:5|confirmed',
        ], [
            'email.unique' => 'Email này đã được đăng ký!',
            'phonenum.unique' => 'Số điện thoại này đã được đăng ký!',
            'password.confirmed' => 'Mật khẩu xác nhận không khớp!'
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'message' => $validator->errors()->first()]);
        }

        $user = new UserCred();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->phonenum = $request->phonenum;
        $user->address = $request->address;
        $user->pincode = $request->pincode;
        $user->dob = $request->dob;
        $user->profile = 'default.svg'; 
        $user->password = Hash::make($request->password);
        $user->is_verified = 1;
        $user->status = 1;
        $user->save();

        return response()->json(['status' => 'success']);
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email_mob' => 'required',
            'password' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'message' => 'Vui lòng nhập đủ thông tin!']);
        }

        $fieldType = filter_var($request->email_mob, FILTER_VALIDATE_EMAIL) ? 'email' : 'phonenum';

        if (Auth::attempt([$fieldType => $request->email_mob, 'password' => $request->password])) {
            $request->session()->regenerate();
            return response()->json(['status' => 'success']);
        }

        return response()->json(['status' => 'error', 'message' => 'Tài khoản hoặc mật khẩu không đúng!']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('index');
    }

    // ==========================================
    // PHẦN 2: QUẢN LÝ HỒ SƠ CÁ NHÂN (PROFILE)
    // ==========================================

    // 1. Hiển thị trang hồ sơ (Hàm này bị trùng nên gây lỗi, giờ giữ lại 1 cái này thôi)
    public function profile()
    {
        return view('profile');
    }

    // 2. Cập nhật thông tin cơ bản
    public function updateInfo(Request $request)
    {
        $user = Auth::user();

        // Kiểm tra SĐT trùng (trừ chính mình ra)
        $exists = UserCred::where('phonenum', $request->phonenum)
                          ->where('id', '!=', $user->id)
                          ->exists();

        if ($exists) {
            return response()->json(['status' => 'error', 'message' => 'Số điện thoại đã được sử dụng bởi tài khoản khác!']);
        }

        $user->name = $request->name;
        $user->phonenum = $request->phonenum;
        $user->dob = $request->dob;
        $user->pincode = $request->pincode;
        $user->address = $request->address;
        $user->save();

        return response()->json(['status' => 'success', 'message' => 'Cập nhật thông tin thành công!']);
    }

    // 3. Cập nhật ảnh đại diện
    public function updatePicture(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'profile' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'message' => 'File ảnh không hợp lệ hoặc quá lớn!']);
        }

        $user = Auth::user();
        $file = $request->file('profile');
        
        // Xóa ảnh cũ nếu không phải default
        if ($user->profile != 'default.svg' && file_exists(public_path('images/users/' . $user->profile))) {
            unlink(public_path('images/users/' . $user->profile));
        }

        $filename = 'IMG_' . time() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('images/users/'), $filename);

        $user->profile = $filename;
        $user->save();

        return response()->json(['status' => 'success', 'message' => 'Cập nhật ảnh đại diện thành công!']);
    }

    // 4. Đổi mật khẩu
    public function updatePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'new_pass' => 'required|min:5',
            'confirm_pass' => 'required|same:new_pass',
        ], [
            'confirm_pass.same' => 'Mật khẩu xác nhận không khớp!'
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'message' => $validator->errors()->first()]);
        }

        $user = Auth::user();
        $user->password = Hash::make($request->new_pass);
        $user->save();

        return response()->json(['status' => 'success', 'message' => 'Đổi mật khẩu thành công!']);
    }

    // 5. Trang lịch sử đặt phòng (Placeholder - Để tránh lỗi Route bookings)
    public function bookings() {
        return view('bookings'); 
    }
}