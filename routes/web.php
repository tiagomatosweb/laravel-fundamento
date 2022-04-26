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
    // $car = Car::firstOrCreate(
    //     ['name' => 'Test2'],
    //     ['make' => 'BMW', 'model' => 'M3', 'year' =>  '2022']
    // );

    $car = Car::firstOrNew(
        ['name' => 'Test3'],
        ['make' => 'BMW', 'model' => 'M3', 'year' =>  '2022']
    );

    dd($car);


    return view('welcome');
});







