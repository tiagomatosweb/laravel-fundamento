<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    $users = DB::table('users')
        ->join('posts', function($join) {
            $join->on('users.id', '=', 'posts.user_id')
                ->where('posts.user_id', '>', 8);
        })
        ->get();
    dd($users);

    return view('welcome');
});
