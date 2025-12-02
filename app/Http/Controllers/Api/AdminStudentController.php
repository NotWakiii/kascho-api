<?php

namespace App\Http\Controllers\Api;  

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student; 

class AdminStudentController extends Controller
{
    public function index()
    {
        // ✅ return only safe fields
        return Student::select('id', 'username', 'full_name', 'campus')
            ->orderBy('id', 'asc')
            ->get();
    }
}
