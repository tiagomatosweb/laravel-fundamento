<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    $users = DB::table('users')->insertGetId([
        'name' => 'Jon Snow6',
        'email' => 'jon6@snow.com',
        'password' => '123456'
    ]);

    dd($users);

    return view('welcome');
});
