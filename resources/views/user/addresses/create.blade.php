@extends('layouts.app')

@section('title', 'Add Address | MyBlog')

@section('content')
  <div class="max-w-4xl mx-auto bg-white rounded-xl shadow-sm p-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">
      Add Address
    </h1>

    <form action="{{ route('addresses.store') }}" method="POST" class="space-y-6">
      @csrf

      @include('user.addresses.form')

      <div class="flex gap-3">
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg">
          Save Address
        </button>

        <a href="{{ route('addresses.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-3 rounded-lg">
          Cancel
        </a>
      </div>
    </form>
  </div>
@endsection
