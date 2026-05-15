<?php

namespace App\Http\Middleware\Test;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class FirstMiddleware
{
    public function handle($request, Closure $next)
    {
        echo "Entering FirstMiddleware <br>";

        $request->merge([
            'data' => 'added with first middleware'
        ]);

        $response = $next($request);

        $response->header('X-Custom', 'Hello');
        dd($response);

        echo "Leaving FirstMiddleware <br>";

        return $response;
    }
}
