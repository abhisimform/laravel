<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {

        if (!auth()->check()) {
            // abort(401, 'Please login first');
            return redirect()->route('showLogin');
        }

        if (!auth()->user()->isAdmin()) {
            // abort(403, 'Unauthorized Access');
            return redirect()->route('showLogin');
        }

        return $next($request);
    }
}
