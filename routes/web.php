<?php

use Illuminate\Support\Facades\Route;

Route::get('/login', function () {
    return response()->json([
        'status' => 'error',
        'message' => 'Login required'
    ], 401);
})->name('login');
