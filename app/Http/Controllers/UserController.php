<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        dd('x');
    }

    public function show(Request $request, $id)
    {
        dd($request->query('firstname'), $id);
        // dd('show', $id);
    }
}
