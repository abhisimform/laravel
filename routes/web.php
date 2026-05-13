<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\User\HomeController;
use App\Services\GreetingService;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('showLogin');;
    Route::post('/login', [AuthController::class, 'login'])->name('login');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('showRegister');;
    Route::post('/register', [AuthController::class, 'register'])->name('register');
});

Route::middleware('auth')->group(function () {
       
    Route::get('', [HomeController::class, 'index'])->name('user.home');
    Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');
    
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {

    Route::get('', [AdminController::class, 'index']);
    Route::get('/dashboard', [AdminController::class, 'index'])
        ->name('dashboard');

    Route::resource('/posts', PostController::class);
});
