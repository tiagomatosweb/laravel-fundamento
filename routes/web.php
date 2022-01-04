<?php

use Illuminate\Support\Facades\Route;


Route::get('users', function() {
    return 'Hello world!';
})->name('users');
