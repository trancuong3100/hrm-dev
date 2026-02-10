<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class BookingDetail extends Model
{
    protected $table = 'booking_details';
    protected $primaryKey = 'sr_no'; 
    public $timestamps = false;
protected $fillable = ['room_no'];
    protected $guarded = [];
}