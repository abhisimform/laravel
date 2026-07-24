<?php

use App\Events\TestEvent;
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
use App\Models\Address;
use App\Models\User;
use App\Services\GreetingService;
use Illuminate\Http\Request;
use Illuminate\Support\Benchmark;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Uri;
use Illuminate\Support\Facades\Gate;
use App\Models\Event as ModelsEvent;

Gate::define('access-admin-panel', function ($user) {
    return $user['role'] === 'admin';
});

Gate::define('view-reports', function ($user) {
    return in_array($user['role'], ['admin', 'manager']);
});

// super-admin can do everything
Gate::before(function ($user, $ability) {
    if ($user['role'] === 'super-admin')
        return true;

    return null;
});

Gate::define('admin', function ($user) {
    return $user['role'] === 'admin';
});


// Route::get('/gate/is-admin-allow-him', function () {

//     $user = auth()->user();
//     // dd($user, 1);
//     if (Gate::forUser($user)->allows('admin')) {
//         return "{$user['name']} can access admin panel";
//     }

//     return "{$user['name']} cannot access admin panel";
// });

Route::get('/gate/{userId}', function ($userId) {
    $user = auth()->user();
    // dd($user);
    // $user = $users[$userId];
    // dd($user, $userId);

    // if (Gate::forUser($user)->allows('access-admin-panel')) {
    //     return "{$user['name']} can access admin panel";
    // }

    if (Gate::authorize('admin')) {
        // return "{$user['name']} can view reports";
    }

    // return "{$user['name']} cannot access admin panel";
});

Gate::after(function ($user, $ability, $result) {
    dd("$ability => $result");
});



Route::get('/http', function () {
    $res = Http::get('http://google.com');

    // $res1 =
    Http::dd()->withUrlParameters([
        'endpoint' => 'https://laravel.com',
        'page' => 'docs',
        'version' => '13.x',
        'topic' => 'validation',
    ])->get('{+endpoint}/{page}/{version}/{topic}');

    // dd($res1);
});

Route::get('/uri', function (Request $request) {
    $uri = Uri::of('https://example.com/path');
    $uri = Uri::to('/dashboard');
    $uri = Uri::route('middleware.test', ['user' => 1]);
    $uri = Uri::signedRoute('middleware.test', ['user' => 1]);
    $uri = Uri::temporarySignedRoute('middleware.test', now()->plus(minutes: 5));
    $uri = Uri::action([UserController::class, 'index']);

    $uri = $request->uri();

    $uri = Uri::of('https://example.com')
        ->withScheme('http')
        ->withHost('test.com')
        ->withPort(8000)
        ->withPath('/users')
        ->withQuery(['page' => 2])
        ->withFragment('section-1');
    dd($uri);
});

Route::get('/benchmark', function () {
    // Benchmark::dd(fn() => User::find(1)); // 0.1 ms

    Benchmark::dd([
        'Scenario 2' => fn() => User::all()->count(), // 20.0 ms
        'Scenario 1' => fn() => User::count(), // 0.5 ms
    ]);
});

Route::get('/storage', function () {
    // Storage::put('test.txt', 'Hello1');
    $content = Storage::get('test.txt');
    $url = Storage::url('test.txt');
    $time = Storage::lastModified('test.txt');

    dd($content, $url, $time);
    dd($content, Storage::exists('test.txt'), Storage::delete('test.txt'), Storage::exists('test.txt'));
});

Route::get('/cache', function () {

    // 1. Initialize the key if it doesn't exist (set to 0 for 4 hours)
    Cache::add('page_views', 0, now()->plus(hours: 4));

    // 2. Increment the value by 1
    Cache::increment('page_views'); // Value is now 1

    // 3. Increment the value by a specific custom amount
    Cache::increment('page_views', 5); // Value is now 6

    // 4. Decrement the value by 1
    Cache::decrement('page_views'); // Value is now 5

    // 5. Decrement the value by a specific custom amount
    Cache::decrement('page_views', 2); // Value is now 3

    // Cache::set('flg', 0);
    // Cache::forget('users');
    $flg = Cache::get('flg', 1);

    if (2 == 1) {
        Cache::remember('users', 5, function () {
            return User::all();
        });
        // dd(1);
    }

    dd(Cache::get('users'), Cache::get('flg'));
});

Route::get('/form-test', [TestController::class, 'form']);
Route::post('/form-post', [TestController::class, 'store'])->name('form.post');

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


Route::get('/test-broadcast', function () {
    event(new TestEvent());
    return "sent";
});

Route::get('/cu', function () {
    $user = Auth::user();
    dd($user, Auth::check());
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

Route::get('/abcd', function () {
    // dd(User::find(2)->addresses());
    // $user  = User::find(2)->addresses;
    $user  = User::find(2)->with('addresses')->get();
    // print_r($user);
});

Route::get('/db', function () {
    // dump(User::where('email', 'admin@example.com')->pluck('email', 'name', 'id'));
    // User::where('email', 'admin@example.com')->get('id', 'id');
    // User::where('email', 'admin@example.com')->where('id', 1)->get('email');

    // dump(User::select('email')->whereNot('email', 'admin@example.com')->whereNot('id', 1)->get());
    // dump(User::where('email', 'admin@example.com')->exists());

    // dump(User::with('posts')->with('addresses')->get());

    // DB::table('users')->orderBy('id')->chunk(200, function (Collection $users) {
    //     dump($users);

    //     return true;
    // });  


    dump([
        DB::select("
            SELECT users.name,
                addresses.full_name
            FROM users
            JOIN addresses
            ON users.id = addresses.user_id
        "),
        DB::select(
            "SELECT * FROM users"
        )
    ]);


    $user = User::find(2);
    echo $user->name;
    $user->name = 'Abhi Andani1';
    echo $user->name;
    $user->save();
});


Route::get('/relationship', function () {
    
    $user = User::find(2)->add;
    dump($user);
    $user = User::find(2)->with('add');
    dump($user);

    $address = Address::with('user')->where('user_id', '<', '2')->get();
    dump($address);
    
    $address = Address::all();
    dump($address);
    
});

Route::get('/test123', function () {

    $query = Delivery::query()
        ->select([
            'deliveries.*',
            'users.name as resident_name',
            'flats.wing as flat_wing',
            'flats.floor as flat_floor',
            'flats.flat_number',
            'flats.society_id',
            
            'societies.name as society_name',
        ])
        ->leftJoin('residents', 'deliveries.resident_id', '=', 'residents.id')
        ->leftJoin('users', 'residents.user_id', '=', 'users.id')
        ->leftJoin('flats', 'deliveries.flat_id', '=', 'flats.id')
        ->leftJoin('societies', 'flats.society_id', '=', 'societies.id');

    $user = User::find(1);
    // dd($user);

    if (! $user->isSuperAdmin()) {
        if ($user->isResident()) {
            $query->where('deliveries.flat_id', $user->resident->flat_id);
        } else {
            $query->where('flats.society_id', $user->society_id);
        }
    }

    dd($query, $query->toSql(), $query->toRawSql());
});