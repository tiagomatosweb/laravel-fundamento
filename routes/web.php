<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/', function() {
    return view('welcome');
});

Route::get('admin', function() {
    dd('admin');
})->middleware('myApp');

Route::middleware(['myApp'])->group(function() {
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
