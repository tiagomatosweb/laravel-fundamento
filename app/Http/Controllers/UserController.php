<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $view = view('user.index');

        // Lógica 1 if else
        $view->with(['user' => 'Jon Snow']);

        // Lógica 2 if else
        $view->with(['user2' => 'Arya Stark']);

        // Terminou a lógica
        return $view;

        // return view('user.index')->with([
        //     'user' => 'Jon Snow',
        // ]);
        // return view('user.index', [
        //     'user' => 'Jon Snow',
        // ]);
    }
}
