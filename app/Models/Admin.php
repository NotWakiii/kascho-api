<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable; 
use Laravel\Sanctum\HasApiTokens;                     
use Illuminate\Notifications\Notifiable;              

class Admin extends Authenticatable
{
    use HasApiTokens, Notifiable;                  

    protected $table = 'admins';
    public $timestamps = false;

    protected $fillable = [
        'username',
        'password',
        'full_name',
    ];

    protected $hidden = ['password'];
}
