<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    $users = DB::table('users')
        ->where('id', 2)
        ->decrement('rate', 5);

    dd($users);

    return view('welcome');
});
