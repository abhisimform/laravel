@extends('admin.layouts.app')

@section('title', 'Posts | MyBlog')

@section('content')
  <div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold text-slate-700">
      All Posts
    </h2>

    <a href="{{ route('admin.posts.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
      + Create Post
    </a>
  </div>

  <div class="admin-table-scroll">
    <table class="theme-table">
      <thead>
        <tr>
          <th class="text-left p-4">ID</th>
          <th class="text-left p-4">Created By</th>
          <th class="text-left p-4">Title</th>
          <th class="text-left p-4">Body</th>
          <th class="text-left p-4">Created</th>
          <th class="text-left p-4">Actions</th>
        </tr>
      </thead>

      <tbody>
        @foreach ($posts as $post)
          <tr>
            <td class="p-4">{{ $post->id }}</td>

            <td class="p-4">{{ $post->user->name }}</td>

            <td class="p-4 font-semibold">
              {{ $post->title }}
            </td>

            <td class="p-4 text-slate-600">
              {{ Str::limit($post->body, 50) }}
            </td>

            <td class="p-4 text-sm text-slate-500">
              {{ $post->created_at->format('d M Y') }}
            </td>

            <td class="p-4">
              <div class="flex gap-2">
                <a href="{{ route('admin.posts.edit', $post->id) }}"
                  class="bg-gray-400 hover:bg-gray-500 text-white px-3 py-1 rounded">
                  Edit
                </a>

                <form action="{{ route('admin.posts.destroy', $post->id) }}" method="POST">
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

  @include('partials.pagination', ['paginator' => $posts])
@endsection
