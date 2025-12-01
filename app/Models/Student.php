<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Student extends Authenticatable
{
    use HasApiTokens;

    protected $table = "students";

    protected $fillable = [
        "username",
        "password",
        "full_name",
        "campus",
    ];

    protected $hidden = ["password"];
}
