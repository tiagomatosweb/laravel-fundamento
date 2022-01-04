<?php

use Illuminate\Support\Facades\Route;

Route::get('test', function() {
    return 'Test';
})->middleware('signed');

Route::middleware('signed')->group(function() {
    Route::get('user', function() {
        return 'Hello world!';
    })->name('users');

    Route::get('user/{id}', function($id) {
        return 'Hello world!' . $id;
    })->name('user');
});

Route::fallback(function() {
    return view('welcome');
});
