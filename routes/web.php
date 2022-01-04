<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function(\Illuminate\Http\Request $request) {
    dd($request);
});

