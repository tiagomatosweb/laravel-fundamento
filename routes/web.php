<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    // $users = DB::table('users')->get();
    // dd($users);

    // $user = DB::table('users')->find(5);
    // dd($user);

    // $user = DB::table('users')->first();
    // dd($user);

    $user = DB::table('users')->where('email', 'belle.ortiz@example.net')->first();
    dd($user->email);

    return view('welcome');
});
