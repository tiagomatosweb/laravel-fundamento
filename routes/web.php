<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// users/{user}/comments
// users/{user}/comments/{comment}
// comments/{comment}
Route::resource('users.comments', UserController::class)->shallow();
