<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    $users = DB::table('users')->upsert([
        ['name' => 'Jon Snow', 'email' => 'jon@snow.com', 'password' => '12345', 'remember_token' => '123'],
        ['name' => 'Eleanora Kub', 'email' => 'fahey.reymundo@example.net', 'password' => '12345', 'remember_token' => 'abc']
    ], ['name', 'email'], ['remember_token']);

    // Exemplo da documentação do Laravel
    // DB::table('flights')->upsert([
    //     ['departure' => 'Oakland', 'destination' => 'San Diego', 'price' => 99],
    //     ['departure' => 'Chicago', 'destination' => 'New York', 'price' => 150]
    // ], ['departure', 'destination'], ['price']);

    dd($users);

    return view('welcome');
});
