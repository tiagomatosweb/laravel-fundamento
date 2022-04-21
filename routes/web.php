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
    // $cars = Car::whereNotNull('name')->update(['year' => '2022']);
    // dd($cars);
    $fields = [
        'name' => 'Audi A3',
        'make' => 'Audi',
        'model' => 'Audi A3',
        'year' => '2023'
    ];

    $car = Car::find(1);
    $car->fill($fields);
    // $car->name = $fields['name'];
    // $car->make = $fields['make'];
    // $car->model = $fields['model'];
    // $car->year = $fields['year'];
    $car->save();
    dd($car->toArray());


    return view('welcome');



});
