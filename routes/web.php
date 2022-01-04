<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    // SELECT * FROM users WHERE name = 'x' OR name = 'y'
    // SELECT * FROM users WHERE name = 'x' OR (name = 'y' AND id = '1')
    $users = DB::table('users')
        ->where('name', 'Tressie Zulauf')
        // ->where(function($query) {})
        ->orWhere(function($query) {
            $query->where('name', 'Nasir Thompson');
        })
        ->get();
    dd($users);

    return view('welcome');
});
