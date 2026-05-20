<?php

use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
  return "Admin Home Page";
});

Route::get('/dashboard', function () {
  return "Admin Dashboard";
});

Route::get('/abcd/{user}', function (User $user) {
  dd($user, $user->email, 1);
});

// Route::get('/users/{user}', function (User $user) {
//   dd($user, $user->email);
// });

// Route::get('/users/{user}', function (Request $request, $id) {
//   $user = User::find($id);
//   dd($user, $user->email);
// });

Route::get('/user/{name}', function (string $name) {
  return "This is valid name: " . $name;
})->where('name', '[A-Za-z]+');

Route::get('/category/{category}', function (string $category) {
  return "This is valid category: " . $category;
})->whereIn('category', ['movie', 'song', 'painting']);
