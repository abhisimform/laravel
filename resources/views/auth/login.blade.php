@extends('layouts.auth')

@section('title', 'Login | MyBlog')

@section('heading', 'Login to your account')

@section('content')

  @if (session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
      {{ session('success') }}
    </div>
  @endif

  <form action="{{ route('login') }}" method="POST" class="space-y-5">

    @csrf

    {{-- Email --}}
    <div>
      <label class="block text-sm font-medium text-gray-700 mb-2">
        Email <span class="text-red-500">*</span>
      </label>

      <input type="email" name="email" value="{{ old('email') }}" placeholder="Enter your email"
        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">

      @error('email')
        <p class="text-red-500 text-sm mt-2">
          {{ $message }}
        </p>
      @enderror
    </div>

    {{-- Password --}}
    <div>
      <label class="block text-sm font-medium text-gray-700 mb-2">
        Password <span class="text-red-500">*</span>
      </label>

      <input type="password" name="password" placeholder="Enter your password" autocomplete="off"
        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">

      @error('password')
        <p class="text-red-500 text-sm mt-2">
          {{ $message }}
        </p>
      @enderror
    </div>

    {{-- Button --}}
    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-lg font-medium transition">
      Login
    </button>

  </form>

  <p class="text-center text-sm text-gray-600 mt-6">
    Don't have an account?

    <a href="{{ route('showRegister') }}" class="text-blue-600 hover:underline font-medium">
      Register
    </a>
  </p>

@endsection
