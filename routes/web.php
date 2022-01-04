<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {

    $users = DB::table('users')
        // ->where('name', 'like', 'Dr.%')
        ->where([
            ['name', 'like', 'Dr.%'],
            ['id', 1],
        ])
        ->get();
    dd($users);

    return view('welcome');
});
