<?php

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
    // $data = [
    //     'name' => 'Audi A1',
    //     'make' => 'Audi',
    //     'model' => 'A1',
    //     'year' => '2022'
    // ];
    // \App\Models\Car::create($data);

    $car = new \App\Models\Car();
    $car->name = 'Audi A1';
    $car->make = 'Audi';
    $car->model = 'A1';
    $car->year = '2022';
    $car->save();
    dd($car);


    return view('welcome');



});
