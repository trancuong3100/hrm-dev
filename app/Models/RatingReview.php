<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RatingReview extends Model
{
    //
    // 1. Khai báo tên bảng chính xác trong Database của bạn
    protected $table = 'rating_review'; // <--- Thêm dòng này

    // 2. Vì bảng cũ của bạn dùng cột 'sr_no' làm khóa chính (thay vì 'id'), bạn nên khai báo luôn để tránh lỗi sau này
    protected $primaryKey = 'sr_no';

    // 3. Tắt tính năng tự động update thời gian của Laravel (created_at, updated_at) nếu bảng cũ không có
    public $timestamps = false;

    // ... (Các quan hệ user, room giữ nguyên)
    public function user()
    {
        return $this->belongsTo(UserCred::class, 'user_id', 'id');
    }

    public function room()
    {
        return $this->belongsTo(Room::class, 'room_id', 'id');
    }
}
