@extends('layouts.app')

@section('title', 'My Addresses | MyBlog')

@section('content')
  <div class="flex justify-between items-center mb-8">
    <div>
      <h1 class="text-3xl font-bold text-gray-800">
        My Addresses
      </h1>
      <p class="mt-2 text-sm text-gray-500">
        Manage your saved delivery and billing addresses.
      </p>
    </div>

    <a href="{{ route('addresses.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
      + Add Address
    </a>
  </div>

  @if (session('success'))
    <div class="mb-6 rounded-lg border border-green-400 bg-green-100 px-4 py-3 text-green-700">
      {{ session('success') }}
    </div>
  @endif

  @if ($addresses->count() > 0)
    <div class="grid md:grid-cols-2 gap-6">
      @foreach ($addresses as $address)
        <div class="theme-card p-6">
          <div class="flex items-start justify-between gap-4 mb-4">
            <div>
              <h2 class="text-lg font-semibold text-gray-800">
                {{ $address->title ?: 'Saved Address' }}
              </h2>
              <p class="text-sm text-gray-500">
                {{ $address->full_name }}
              </p>
            </div>

            @if ($address->is_default)
              <span class="bg-blue-100 text-blue-700 text-xs font-medium px-3 py-1 rounded-full">
                Default
              </span>
            @endif
          </div>

          <div class="space-y-1 text-sm text-gray-600">
            <p>{{ $address->phone }}</p>
            <p>{{ $address->address_line_1 }}</p>
            @if ($address->address_line_2)
              <p>{{ $address->address_line_2 }}</p>
            @endif
            <p>{{ $address->city }}, {{ $address->state }}</p>
            <p>{{ $address->country }} - {{ $address->postal_code }}</p>
          </div>

          <div class="flex flex-wrap gap-2 mt-6">
            <a href="{{ route('addresses.show', $address->id) }}"
              class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-lg text-sm">
              View
            </a>

            <a href="{{ route('addresses.edit', $address->id) }}"
              class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg text-sm">
              Edit
            </a>

            <form action="{{ route('addresses.destroy', $address->id) }}" method="POST"
              onsubmit="return confirm('Are you sure you want to delete this address?')">
              @csrf
              @method('DELETE')

              <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm">
                Delete
              </button>
            </form>
          </div>
        </div>
      @endforeach
    </div>

    @include('partials.pagination', ['paginator' => $addresses])
  @else
    <div class="theme-card p-10 text-center text-gray-500">
      No addresses added yet.
    </div>
  @endif
@endsection
