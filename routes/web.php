<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    $users = DB::table('users')
        ->where('email', 'liana80@example.org')
        ->delete();

    dd($users);

    return view('welcome');
});
