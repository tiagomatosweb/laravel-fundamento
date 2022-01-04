<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/', function() {
    return view('welcome');
});

Route::middleware('userAgent')->group(function() {
    Route::get('users', function() {
        dd('users');
    });

    Route::get('posts', function() {
        dd('posts');
    });

    Route::get('services', function() {
        dd('services');
    })->withoutMiddleware('userAgent');
});
