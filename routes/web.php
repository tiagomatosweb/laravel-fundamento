<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    $users = DB::table('users')
        // ->whereDate('created_at','2021-02-05')
        //     ->whereDay('created_at', '03')
        //     ->whereMonth('created_at', '02')
        //     ->whereYear('created_at', '2020')
            ->whereYear('created_at', '2020')
            ->whereMonth('created_at', '04')
            // ->whereTime('created_at', '14:02:11')
        ->get();
    dd($users);

    return view('welcome');
});
