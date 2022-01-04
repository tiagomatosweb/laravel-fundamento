<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    $users = DB::table('users')
        ->whereNull('created_at')
        ->orWhereNull('updated_at')
        ->get();
    dd($users);

    return view('welcome');
});
