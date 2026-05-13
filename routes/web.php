<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Controller;
use App\Services\GreetingService;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('showLogin');;
    Route::post('/login', [AuthController::class, 'login'])->name('login');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('showRegister');;
    Route::post('/register', [AuthController::class, 'register'])->name('register');
});

Route::middleware('auth')->group(function () {
    Route::view('', 'layouts.dashboard');

    Route::get('/dashboard', function (GreetingService $greetingService) {

        $user = auth()->user();

        $greeting = $greetingService->getGreeting($user);

        return view('layouts.dashboard', compact('greeting'));
    })->name('user.dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {

    Route::get('', [AdminController::class, 'index']);
    Route::get('/dashboard', [AdminController::class, 'index'])
        ->name('dashboard');

    Route::resource('/posts', PostController::class);
});
