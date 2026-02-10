<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable; // Kế thừa từ class này để sau này làm đăng nhập

class UserCred extends Authenticatable
{
    use HasFactory;

    // 1. Khai báo tên bảng chính xác (số ít)
    protected $table = 'user_cred';

    // 2. Tắt timestamp nếu bảng cũ không có created_at, updated_at
    public $timestamps = false;

    // 3. Khai báo các cột được phép gán dữ liệu (để dùng Booking::create sau này)
    protected $fillable = [
        'name',
        'email',
        'address',
        'phonenum',
        'pincode',
        'dob',
        'profile',
        'password',
        'is_verified',
        'token',
        't_expire',
        'status',
        'datentime',
    ];
}