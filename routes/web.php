<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    // $users = DB::table('users')
    //     // ->orderBy('name', 'desc')
    //     ->orderByDesc('name')
    //     ->get();
    // dd($users);

    // $users = DB::table('users')
    //     ->inRandomOrder()
    //     ->first();
    // dd($users);

    // $users = DB::table('users')
    //     // ->latest()
    //     ->oldest()
    //     ->get();
    // dd($users);

    $users = DB::table('users')
        ->oldest('name')
        ->get();
    dd($users);
    return view('welcome');
});
