<?php

namespace App\Http\Middleware\Test;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecondMiddleware
{
    public function handle($request, Closure $next)
    {
        echo "Entering SecondMiddleware <br>";

        $response = $next($request);

        echo "Leaving SecondMiddleware <br>";

        return $response;
    }
}
