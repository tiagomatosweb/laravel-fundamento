<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    $users = DB::table('users')
        ->where('id', 1)
        ->update([
            'name' => 'Jon Snow100',
            'email' => 'email@email.com'
        ]);

    dd($users);

    return view('welcome');
});
