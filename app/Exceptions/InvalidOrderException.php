<?php

namespace App\Exceptions;

use Exception;

class InvalidOrderException extends Exception
{
    public function report()
    {
        // dd('report');
    }

    public function render()
    {
        return response()->view('errors.invalid-order', [], 500);
    }
}
