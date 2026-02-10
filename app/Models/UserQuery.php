<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserQuery extends Model
{
    protected $table = 'user_queries'; // Tên bảng
    public $timestamps = false; // Nếu bảng này không có cột created_at/updated_at thì tắt đi

    protected $fillable = [
        'name',
        'email',
        'subject',
        'message',
        'seen', // Thường có cột này để admin đánh dấu đã xem
    ];
}