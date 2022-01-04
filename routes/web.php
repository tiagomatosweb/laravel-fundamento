<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    $users = DB::table('users')
        ->whereNotBetween('created_at', ['2021-01-01', '2021-05-01'])
        ->get();
    dd($users);

    return view('welcome');
});
