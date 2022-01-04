<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    // $users = DB::table('users')
    //     ->limit(2)
    //     ->get();
    // dd($users);

    // $users = DB::table('users')
    //     ->orderByDesc('name')
    //     ->limit(2)
    //     ->get();
    // dd($users);

    $users = DB::table('users')
        ->offset(1)
        ->limit(2)
        ->get();
    dd($users);
    return view('welcome');
});
