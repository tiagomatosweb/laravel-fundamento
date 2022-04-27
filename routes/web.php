<?php

use App\Models\Car;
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
    Car::create([
        'name' => 'teste evento'
    ]);

    // $cars = Car::all();
    $cars = Car::carOfTheYear()->get();
    dd($cars->toArray());

    return view('welcome');
});







