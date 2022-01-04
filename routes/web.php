<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::resources([
    'users' => UserController::class,
    'posts' => UserController::class,
]);
