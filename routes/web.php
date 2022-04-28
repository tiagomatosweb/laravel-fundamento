<?php

use App\Models\Car;
use App\Models\User;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    $car = Car::find(2);
    dd($car->user->toarray());
    // $user = User::find(1);
    // $user->cars()->create([
    //     'name' => 'Meu novo carro!'
    // ]);

    // $user->cars()->saveMany([
    //     new Car(['name' => 'Carro1']),
    //     new Car(['name' => 'Carro2']),
    //     new Car(['name' => 'Carro3']),
    // ]);

    // dd($user->cars->toArray());
    // dd($user->toArray());

    return view('welcome');
});
