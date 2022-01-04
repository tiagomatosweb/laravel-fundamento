<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    // $users = DB::table('users')->insert([
    //     'name' => 'Jon Snow',
    //     'email' => 'jon@snow.com',
    //     'password' => '123456'
    // ]);

    // $users = DB::table('users')->insert([
    //     [
    //         'name' => 'Jon Snow1',
    //         'email' => 'jon1@snow.com',
    //         'password' => '123456'
    //     ],
    //     [
    //         'name' => 'Jon Snow2',
    //         'email' => 'jon2@snow.com',
    //         'password' => '123456'
    //     ]
    // ]);

    // $users = DB::table('users')->insertOrIgnore([
    //     [
    //         'name' => 'Jon Snow1',
    //         'email' => 'jon1@snow.com',
    //         'password' => '123456'
    //     ],
    //     [
    //         'name' => 'Jon Snow3',
    //         'email' => 'jon3@snow.com',
    //         'password' => '123456'
    //     ]
    // ]);

    dd($users);

    return view('welcome');
});
