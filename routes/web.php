<?php

use Illuminate\Support\Facades\Route;

Route::domain('{user}.cursolaravelpro.test')->group(function() {
    Route::get('{id}', function($user, $id) {
        return $user . ' - ' .  $id;
    });
});
