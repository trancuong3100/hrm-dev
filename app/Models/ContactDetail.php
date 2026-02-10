<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactDetail extends Model
{
    //
    // Tên bảng chứa thông tin liên hệ trong Database
    protected $table = 'contact_details'; 
    
    // Tắt tính năng tự động cập nhật thời gian của Laravel
    public $timestamps = false;
}
