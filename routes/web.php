<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    $users = DB::table('users')
        ->updateOrInsert(
            ['name' => 'Jon Snow', 'email' => 'jon@snow.com'],
            ['remember_token' => '123', 'password' => '1234']
        );

    dd($users);

    return view('welcome');
});
