<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    $users = DB::table('users')
        ->paginate(2);

    return view('users', [
        'users' => $users,
    ]);
});
