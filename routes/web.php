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
    $car = Car::with('user')->find(2);
    dd($car->toarray());
    // $user = User::find(1);
    // $user->car()->delete();
    // dd($user->car, $user->toArray());

    return view('welcome');
});
