<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    // $user = DB::table('users')
    //     ->where('email', 'sophia11@example.org')
    //     ->exists();
    // dd($user);

    $user = DB::table('users')
        ->where('email', 'askdjhaslkjd@example.org')
        ->doesntExist();
    dd($user);
    return view('welcome');
});
