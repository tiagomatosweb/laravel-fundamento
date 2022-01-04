<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::apiResource('users', UserController::class);
Route::apiResources([
    'users' => UserController::class,
    'posts' => UserController::class,
]);
