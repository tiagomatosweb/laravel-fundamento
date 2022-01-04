<?php

use Illuminate\Support\Facades\Route;


Route::view('/welcome', 'welcome', [
    'title' => 'Hello World',
]);
Route::get('/', function () {
    return view('welcome');
});
