<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;


Route::get('/', function (\Illuminate\Http\Request $request) {
    $name = $request->name;
    $users = DB::table('users')
        ->when(!empty($name), function($query) use ($name) {
            $query->where('name', 'LIKE', '%' . $name . '%');
        })
        ->get();

    dd($users);

    return view('welcome');
});
