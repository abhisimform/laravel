<?php

use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\PostApiController;
use App\Http\Controllers\Api\UserApiController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthApiController::class, 'register']);
Route::post('/login', [AuthApiController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    Route::prefix('posts')->controller(PostApiController::class)->group(function () {
        Route::get('', 'index');
        Route::post('', 'store');
        Route::get('{post}', 'show');
        Route::put('{post}', 'update');
        Route::delete('{post}', 'destroy');
    });

    Route::prefix('users')->controller(UserApiController::class)->group(function () {
        Route::get('/', 'index');
        Route::get('{id}', 'show');
        Route::patch('{id}/role', 'changeRole');
        Route::delete('{id}', 'destroy');
    });

    // Route::post('/logout', [AuthApiController::class, 'logout']);
});
