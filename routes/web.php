<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    $users = DB::table('users')
        ->select('name as user_name', 'email')
        ->get();
    dd($users);
    return view('welcome');
});
