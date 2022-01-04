<?php

use Illuminate\Support\Facades\Route;

Route::get('user/{user}', function(\Illuminate\Http\Request $request) {
    // dd($request);
    // if ($request->has('token')) {
    //     dd('token existe');
    // }

    // if ($request->has(['token', 'curso'])) {
    //     dd('token e curso existem');
    // }

    // $request->whenHas('token', function ($input) {
    //     dd('Faça alguma coisa', $input);
    // });

    // if ($request->hasAny(['token', 'curso'])) {
    //     dd('Faça alguma coisa');
    // }

    // if ($request->filled('curso')) {
    //     dd('Faça alguma coisa');
    // }

    // $request->whenFilled('curso', function ($input) {
    //     dd('Faça alguma coisa');
    // });
    // if ($request->missing('token')) {
    //     dd('Token está faltando');
    // }
})->name('user');


