<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\DateAndTimeController;
use App\Http\Controllers\Mail\MailController;
use App\Http\Controllers\Payment\AdminPaymentController;
use App\Http\Controllers\Payment\UserPaymentController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\User\HomeController;
use App\Http\Controllers\ValidationPracticeController;
use App\Services\GreetingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/test', [TestController::class, 'index'])
    ->middleware(['role:admin,user', 'first', 'second', 'third'])->name('middleware.test');

Route::get('/admin-payment', [AdminPaymentController::class, 'index']);
Route::get('/user-payment', [UserPaymentController::class, 'index']);

Route::get('/mail-test', [MailController::class, 'index']);

Route::get('/date-and-time', DateAndTimeController::class);

Route::get('/token', function (Illuminate\Http\Request $request) {

    $old_token = $request->session()->token();

    $request->session()->regenerateToken();

    $new_token = $request->session()->token();

    dd($old_token, $new_token);
});

Route::prefix('validation-playground')->group(function () {
    Route::get('/', [ValidationPracticeController::class, 'index'])
        ->name('validation.index');

    Route::post('/', [ValidationPracticeController::class, 'store'])
        ->name('validation.store');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('showLogin');
    Route::post('/login', [AuthController::class, 'login'])->name('login');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('showRegister');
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

    Route::controller(UserController::class)->group(function () {
        Route::get('/users', 'index')->name('users.index');
        Route::get('/users/{user}/edit', 'edit')->name('users.edit');
        Route::put('/users/{user}', 'update')->name('users.update');
        Route::delete('/users/{user}', 'destroy')->name('users.destroy');
    });

    // Route::resource('/posts', PostController::class);
    Route::controller(PostController::class)->group(function () {
        Route::get('/posts', 'index')->name('posts.index');
        Route::get('/posts/create', 'create')->name('posts.create');
        Route::post('/posts', 'store')->name('posts.store');
        Route::get('/posts/{post}', 'show')->name('posts.show');
        Route::get('/posts/{post}/edit', 'edit')->name('posts.edit');
        Route::put('/posts/{post}', 'update')->name('posts.update');
        Route::delete('/posts/{post}', 'destroy')->name('posts.destroy');
    });

    Route::controller(BlogController::class)->group(function () {
        Route::get('/blogs', 'index')->name('blogs.index');
        Route::post('/blogs', 'store')->name('blogs.store');
        Route::get('/blogs/create', 'create')->name('blogs.create');
        Route::get('/blogs/{slug}', 'show')->name('blogs.show');
        Route::get('/blogs/{id}/edit', 'edit')->name('blogs.edit');
        Route::put('/blogs/{id}', 'update')->name('blogs.update');
        Route::delete('/blogs/{id}', 'destroy')->name('blogs.destroy');
    });
});
