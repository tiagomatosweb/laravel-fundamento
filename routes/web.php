<?php

use Illuminate\Support\Facades\Route;

Route::get('user/{user}', function(\Illuminate\Http\Request $request) {
    // dd($request);
    // dd($request->input('token'));
    // dd($request->input('curso', 'Laravel'));
    // dd($request->input('product.versao'));
    // dd($request->input());

    // dd($request->query('product'));
    // dd($request->query('curso', 'Laravel'));
    // dd($request->query());

    // dd($request->token);
    // dd($request->only('token'));
    // dd($request->except('product'));
})->name('user');


