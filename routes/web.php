<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    $users = DB::table('users')
        // ->whereColumn('created_at', 'updated_at')
        // ->orWhereColumn('updated_at', '>', 'created_at')
        ->whereColumn('updated_at', '>', 'created_at')
        ->get();
    dd($users);

    return view('welcome');
});
