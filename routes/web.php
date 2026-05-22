<?php

use App\Http\Controllers\Admin\AddressesController as AdminAddressesController;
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
use App\Http\Controllers\User\AddressesController as UserAddressesController;
use App\Http\Controllers\User\HomeController;
use App\Http\Controllers\User\PostController as UserPostController;
use App\Http\Controllers\ValidationPracticeController;
use App\Services\GreetingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/test', [TestController::class, 'index'])
    ->middleware(['role:admin,user', 'first', 'second', 'third'])->name('middleware.test');

Route::get('/admin-payment', [AdminPaymentController::class, 'index']);
Route::get('/user-payment', [UserPaymentController::class, 'index']);

Route::get('/mail-test', [MailController::class, 'index']);
Route::get('/abc123', function () {
    return response()->json([
        'success' => false,
        'message' => 'Invalid credentials.',
    ], 401);
});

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













////////////////////////////////// Main Routes

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('showLogin');
    Route::post('/login', [AuthController::class, 'login'])->name('login');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('showRegister');
    Route::post('/register', [AuthController::class, 'register'])->name('register');
});

Route::middleware('auth')->group(function () {

    Route::get('', [HomeController::class, 'index'])->name('user.home');
    Route::get('/posts/{post}', [UserPostController::class, 'show'])->name('posts.show');

    Route::prefix('my-posts')->name('user.posts.')->controller(UserPostController::class)->group(function () {
        Route::get('', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('', 'store')->name('store');
        Route::get('/{post}/edit', 'edit')->name('edit');
        Route::put('/{post}', 'update')->name('update');
        Route::delete('/{post}', 'destroy')->name('destroy');
    });

    Route::resource('addresses', UserAddressesController::class);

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
    Route::prefix('posts')->controller(PostController::class)->group(function () {
        Route::get('', 'index')->name('posts.index');
        Route::get('/create', 'create')->name('posts.create');
        Route::post('', 'store')->name('posts.store');
        Route::get('/{post}', 'show')->name('posts.show');
        Route::get('/{post}/edit', 'edit')->name('posts.edit');
        Route::put('/{post}', 'update')->name('posts.update');
        Route::delete('/{post}', 'destroy')->name('posts.destroy');
    });

    Route::prefix('blogs')->controller(BlogController::class)->group(function () {
        Route::get('', 'index')->name('blogs.index');
        Route::post('', 'store')->name('blogs.store');
        Route::get('/create', 'create')->name('blogs.create');
        Route::get('/{slug}', 'show')->name('blogs.show');
        Route::get('/{id}/edit', 'edit')->name('blogs.edit');
        Route::put('/{id}', 'update')->name('blogs.update');
        Route::delete('/{id}', 'destroy')->name('blogs.destroy');
    });

    Route::prefix('addresses')->controller(AdminAddressesController::class)->group(function () {
        Route::get('', 'index')->name('addresses.index');
        Route::get('/{address}', 'show')->name('addresses.show');
        Route::get('/{address}/edit', 'edit')->name('addresses.edit');
        Route::put('/{address}', 'update')->name('addresses.update');
        Route::delete('/{address}', 'destroy')->name('addresses.destroy');
    });
});
