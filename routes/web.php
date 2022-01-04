<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::resource('usuarios', UserController::class);
Route::get('usuarios/posts', [UserController::class, 'posts'])->name('usuarios.posts');
