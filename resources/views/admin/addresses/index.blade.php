@extends('admin.layouts.app')

@section('title', 'Addresses | MyBlog')

@section('content')
  <div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold text-slate-700">
      All Addresses
    </h2>
  </div>

  @if (session('success'))
    <div class="mb-6 rounded-lg border border-green-400 bg-green-100 px-4 py-3 text-green-700">
      {{ session('success') }}
    </div>
  @endif

  <div class="admin-table-scroll">
    <table class="theme-table">
      <thead>
        <tr>
          <th class="text-left p-4">ID</th>
          <th class="text-left p-4">User</th>
          <th class="text-left p-4">Title</th>
          <th class="text-left p-4">City</th>
          <th class="text-left p-4">Country</th>
          <th class="text-left p-4">Default</th>
          <th class="text-left p-4">Created</th>
          <th class="text-left p-4">Actions</th>
        </tr>
      </thead>

      <tbody>
        @forelse ($addresses as $address)
          <tr>
            <td class="p-4">{{ $address->id }}</td>
            <td class="p-4">
              <div class="font-semibold text-slate-800">{{ $address->user->name }}</div>
              <div class="text-sm text-slate-500">{{ $address->user->email }}</div>
            </td>
            <td class="p-4">{{ $address->title ?: 'Saved Address' }}</td>
            <td class="p-4">{{ $address->city }}</td>
            <td class="p-4">{{ $address->country }}</td>
            <td class="p-4">
              {{ $address->is_default ? 'Yes' : 'No' }}
            </td>
            <td class="p-4 text-sm text-slate-500">
              {{ $address->created_at->format('d M Y') }}
            </td>
            <td class="p-4">
              <div class="flex gap-2">
                <a href="{{ route('admin.addresses.show', $address->id) }}"
                  class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded">
                  View
                </a>

                <a href="{{ route('admin.addresses.edit', $address->id) }}"
                  class="bg-gray-400 hover:bg-gray-500 text-white px-3 py-1 rounded">
                  Edit
                </a>

                <form action="{{ route('admin.addresses.destroy', $address->id) }}" method="POST"
                  onsubmit="return confirm('Are you sure you want to delete this address?')">
                  @csrf
                  @method('DELETE')

                  <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded">
                    Delete
                  </button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="8" class="p-6 text-center text-slate-500">No addresses found.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  @include('partials.pagination', ['paginator' => $addresses])
@endsection
