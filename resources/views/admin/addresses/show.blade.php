@extends('admin.layouts.app')

@section('title', 'Address Details | MyBlog')

@section('content')
  <div class="max-w-4xl mx-auto">
    <div class="flex items-start justify-between gap-4 mb-6">
      <div>
        <h2 class="text-3xl font-bold text-gray-700">
          {{ $address->title ?: 'Address Details' }}
        </h2>
        <p class="text-sm text-gray-500 mt-2">
          Belongs to {{ $address->user->name }} ({{ $address->user->email }})
        </p>
      </div>

      @if ($address->is_default)
        <span class="bg-blue-100 text-blue-700 text-xs font-medium px-3 py-1 rounded-full">
          Default
        </span>
      @endif
    </div>

    <div class="bg-gray-50 rounded-xl p-6 space-y-3 text-gray-700">
      <p><span class="font-medium">Full Name:</span> {{ $address->full_name }}</p>
      <p><span class="font-medium">Phone:</span> {{ $address->phone }}</p>
      <p><span class="font-medium">Address Line 1:</span> {{ $address->address_line_1 }}</p>
      @if ($address->address_line_2)
        <p><span class="font-medium">Address Line 2:</span> {{ $address->address_line_2 }}</p>
      @endif
      <p><span class="font-medium">City:</span> {{ $address->city }}</p>
      <p><span class="font-medium">State:</span> {{ $address->state }}</p>
      <p><span class="font-medium">Country:</span> {{ $address->country }}</p>
      <p><span class="font-medium">Postal Code:</span> {{ $address->postal_code }}</p>
      <p><span class="font-medium">Created:</span> {{ $address->created_at->format('d M Y, h:i A') }}</p>
      <p><span class="font-medium">Updated:</span> {{ $address->updated_at->format('d M Y, h:i A') }}</p>
    </div>

    <div class="flex gap-3 mt-6">
      <a href="{{ route('admin.addresses.edit', $address->id) }}"
        class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-3 rounded-lg">
        Edit Address
      </a>

      <a href="{{ route('admin.addresses.index') }}"
        class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-6 py-3 rounded-lg">
        Back
      </a>
    </div>
  </div>
@endsection
