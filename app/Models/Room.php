<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
// Đảm bảo dòng này có để gọi Model RatingReview
use App\Models\RatingReview; 

class Room extends Model
{
    protected $table = 'rooms';
    public $timestamps = false;

    public function images()
    {
        return $this->hasMany(RoomImage::class, 'room_id', 'id');
    }

    public function facilities()
    {
        return $this->belongsToMany(Facility::class, 'room_facilities', 'room_id', 'facilities_id');
    }

    public function features()
    {
        return $this->belongsToMany(Feature::class, 'room_features', 'room_id', 'features_id');
    }

    // --- THÊM ĐOẠN NÀY VÀO ---
    // Quan hệ: 1 Phòng có nhiều Đánh giá (RatingReview)
    public function ratings()
    {
        return $this->hasMany(RatingReview::class, 'room_id', 'id');
    }
    // --------------------------

    public function getThumbnailAttribute()
    {
        $thumb = $this->images->where('thumb', 1)->first();
        if (!$thumb) {
            $thumb = $this->images->first();
        }
        return $thumb ? $thumb->image : 'thumbnail.jpg';
    }
}