<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        channels: __DIR__ . '/../routes/channels.php',
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
        then: function () { // Routing Customization
            // Route::middleware('web')
            // Route::middleware(['auth', 'admin'])
            Route::prefix('admin1')
                ->middleware([\Illuminate\Routing\Middleware\SubstituteBindings::class])
                ->group(base_path('routes/admin.php'));

            Route::middleware('web')->group(base_path('routes/cache-lock.php'));

            Route::middleware('web')->group(base_path('routes/pagination.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
            'role' => \App\Http\Middleware\RoleMiddleware::class,
            'first' => \App\Http\Middleware\Test\FirstMiddleware::class,
            'second' => \App\Http\Middleware\Test\SecondMiddleware::class,
            'third' => \App\Http\Middleware\Test\ThirdMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
