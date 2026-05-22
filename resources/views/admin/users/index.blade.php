@extends('admin.layouts.app')

@section('title', 'Users | MyBlog')

@section('content')
  <div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold text-slate-700">
      All Users
    </h2>
  </div>

  <div class="admin-table-scroll">
    <table class="theme-table">
      <thead>
        <tr>
          <th class="text-left p-4">ID</th>
          <th class="text-left p-4">Name</th>
          <th class="text-left p-4">Email</th>
          <th class="text-left p-4">Role</th>
          <th class="text-left p-4">Created At</th>
          <th class="text-left p-4">Updated At</th>
          <th class="text-left p-4">Actions</th>
        </tr>
      </thead>

      <tbody>
        @foreach ($users as $user)
          <tr>

            <td class="p-4">{{ $user->id }}</td>

            <td class="p-4">{{ $user->name }}</td>

            <td class="p-4">{{ $user->email }}</td>

            <td class="p-4 font-semibold capitalize">
              {{ $user->role }}
            </td>

            {{-- Created At --}}
            <td class="p-4 text-sm text-slate-500">
              {{ $user->created_at->format('d M Y, h:i A') }}
            </td>

            {{-- Updated At --}}
            <td class="p-4 text-sm text-slate-500">
              {{ $user->updated_at->format('d M Y, h:i A') }}
            </td>

            <td class="p-4">
              <div class="flex gap-2">

                <a href="{{ route('admin.users.edit', $user->id) }}"
                  class="bg-gray-400 hover:bg-gray-500 text-white px-3 py-1 rounded">
                  Edit
                </a>

                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST"
                  onsubmit="return confirm('Are you sure you want to delete this user?')">
                  @csrf
                  @method('DELETE')

                  <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded">
                    Delete
                  </button>
                </form>

              </div>
            </td>

          </tr>
        @endforeach
      </tbody>
    </table>

  </div>

  @include('partials.pagination', ['paginator' => $users])
@endsection
