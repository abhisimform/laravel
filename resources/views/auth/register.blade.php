@extends('layouts.auth')

@section('title', 'Register | MyBlog')

@section('heading', 'Create your account')

@section('content')

  <form action="{{ route('register') }}" method="POST" class="space-y-5">

    @csrf

    {{-- Name --}}
    <div>
      <label class="block text-sm font-medium text-gray-700 mb-2">
        Name <span class="text-red-500">*</span>
      </label>

      <input type="text" name="name" value="{{ old('name') }}" placeholder="Enter your name"
        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-green-500 focus:outline-none">

      @error('name')
        <p class="text-red-500 text-sm mt-2">
          {{ $message }}
        </p>
      @enderror
    </div>

    {{-- Email --}}
    <div>
      <label class="block text-sm font-medium text-gray-700 mb-2">
        Email <span class="text-red-500">*</span>
      </label>

      <input type="email" name="email" value="{{ old('email') }}" placeholder="Enter your email"
        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-green-500 focus:outline-none">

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

      <input type="password" name="password" placeholder="Enter your password"
        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-green-500 focus:outline-none">

      @error('password')
        <p class="text-red-500 text-sm mt-2">
          {{ $message }}
        </p>
      @enderror
    </div>

    {{-- Confirm Password --}}
    <div>
      <label class="block text-sm font-medium text-gray-700 mb-2">
        Confirm Password <span class="text-red-500">*</span>
      </label>

      <input type="password" name="password_confirmation" placeholder="Confirm your password"
        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-green-500 focus:outline-none">
    </div>

    {{-- Button --}}
    <button type="submit"
      class="w-full bg-green-600 hover:bg-green-700 text-white py-3 rounded-lg font-medium transition">
      Register
    </button>
  </form>

  <p class="text-center text-sm text-gray-600 mt-6">
    Already have an account?

    <a href="{{ route('showLogin') }}" class="text-blue-600 hover:underline font-medium">
      Login
    </a>
  </p>

@endsection
