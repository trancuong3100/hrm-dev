<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable; // Quan trọng
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use Notifiable;

    protected $table = 'admins';
    protected $primaryKey = 'id';
    
    protected $fillable = [
        'admin_name', 'password',
    ];

    protected $hidden = [
        'password',
    ];
}