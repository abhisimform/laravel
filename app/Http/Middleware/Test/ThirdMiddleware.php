<?php

namespace App\Http\Middleware\Test;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ThirdMiddleware
{
    public function handle($request, Closure $next)
    {
        echo "Entering ThirdMiddleware <br>";

        $response = $next($request);

        echo "Leaving ThirdMiddleware <br>";

        return $response;
    }
}
