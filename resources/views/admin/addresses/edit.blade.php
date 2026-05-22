@extends('admin.layouts.app')

@section('title', 'Edit Address | MyBlog')

@section('content')
  <div class="max-w-4xl mx-auto">
    <h2 class="text-3xl font-bold text-gray-700 mb-6">
      Edit Address
    </h2>

    <form action="{{ route('admin.addresses.update', $address->id) }}" method="POST" class="space-y-6">
      @csrf
      @method('PUT')

      @include('admin.addresses.form', ['address' => $address])

      <div class="flex gap-3">
        <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-3 rounded-lg shadow">
          Update Address
        </button>

        <a href="{{ route('admin.addresses.index') }}"
          class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-6 py-3 rounded-lg">
          Cancel
        </a>
      </div>
    </form>
  </div>
@endsection
