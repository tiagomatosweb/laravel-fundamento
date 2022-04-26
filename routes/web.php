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
    $car = Car::find(2);
    $car2 = $car->replicate();
    $car2->save();
    // Car::create([
    //     'name' => $car->name,
    //     'make' => $car->make,
    //     'model' => $car->model,
    //     'year' => $car->year,
    // ]);

    dd($car);

    return view('welcome');
});







