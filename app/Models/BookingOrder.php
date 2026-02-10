<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingOrder extends Model
{
    //
    protected $table = 'booking_order';
    protected $primaryKey = 'booking_id';
    public $timestamps = false; // Bảng cũ không có created_at/updated_at

    protected $fillable = ['booking_status', 'refund', 'arrival', 'rate_review'];
    // Cho phép lưu tất cả các cột (tránh lỗi Mass Assignment)
    protected $guarded = [];
}
