<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckToken
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next, $role)
    {
        if ($role === 'admin') {
            dd('checkToken para admin');
        } else if ($role === 'editor') {
            dd('checkToken para editor');
        }

        return $next($request);
    }
}
