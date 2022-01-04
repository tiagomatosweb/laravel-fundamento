<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    $users = DB::table('users')
        ->whereIn('id', [1, 5])
        // ->whereNotIn('id', [1, 5])
        // ->orWhereIn('id', [8, 9])
        // ->orWhereNotIn('id', [8, 9])
        ->get();
    dd($users);

    return view('welcome');
});
