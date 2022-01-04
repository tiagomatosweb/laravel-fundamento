<?php

namespace App\Exceptions;

use Exception;

class InvalidProductException extends Exception
{
    public function render()
    {
        return response()->json(['error' => 'InvalidProductException']);
    }
}
