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
    // Car::whereNotNull('name')
    //     ->chunkById(2, function($cars) {
    //     $cars->each(function($car) {
    //         $car->year = '2050';
    //         $car->save();
    //     }, $column = 'id');
    // });

    // Car::whereNotNull('name')
    //     ->lazyById(2, $column = 'id')
    //     ->each->update(['year' => '2070']);
    // 2

    Car::whereNotNull('name')->cursor()
        ->each->update(['year' => '2080']);


    return view('welcome');
});
