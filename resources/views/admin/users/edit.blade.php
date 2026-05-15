@extends('admin.layouts.app')

@section('title', 'Edit User | MyBlog')

@section('content')

  <div class="max-w-3xl mx-auto">

    <h2 class="text-3xl font-bold text-gray-700 mb-6">
      Edit User
    </h2>

    {{-- Validation Errors --}}
    @if ($errors->any())
      <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
        <ul class="list-disc list-inside space-y-1">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="space-y-6">
      @csrf
      @method('PUT')

      {{-- Name Read Only --}}
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">
          Name
        </label>

        <input type="text" value="{{ $user->name }}" readonly
          class="w-full bg-gray-100 border border-gray-300 rounded-lg px-4 py-3 cursor-not-allowed">
      </div>

      {{-- Email Read Only --}}
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">
          Email
        </label>

        <input type="email" value="{{ $user->email }}" readonly
          class="w-full bg-gray-100 border border-gray-300 rounded-lg px-4 py-3 cursor-not-allowed">
      </div>

      {{-- Role Select --}}
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">
          Role <span class="text-red-500">*</span>
        </label>

        <select name="role"
          class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-yellow-500 focus:outline-none">
          <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>
            User
          </option>

          <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>
            Admin
          </option>
        </select>
      </div>

      {{-- Submit --}}
      <div class="flex gap-3">
        <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-3 rounded-lg shadow">
          Update Role
        </button>

        <a href="{{ route('admin.users.index') }}"
          class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-6 py-3 rounded-lg">
          Cancel
        </a>
      </div>
    </form>

  </div>
@endsection
