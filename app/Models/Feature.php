<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feature extends Model
{
    //
    // Khai báo tên bảng trong CSDL (theo code cũ của bạn là 'features')
    protected $table = 'features';
    
    // Nếu bảng cũ không có cột created_at, updated_at thì thêm dòng này:
    public $timestamps = false;
}
