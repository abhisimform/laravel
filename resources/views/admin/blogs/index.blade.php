@extends('admin.layouts.app')

@section('title', 'Blogs | MyBlog')

@section('content')

  <div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold text-slate-700">
      All Blogs
    </h2>

    <a href="{{ route('admin.blogs.create') }}"
      class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition">
      + Create Blog
    </a>
  </div>

  @if ($blogs->count())

    <div class="admin-table-scroll">

      <table class="theme-table text-left">
        <thead class="uppercase text-xs">
          <tr>
            <th class="p-4">ID</th>
            <th class="p-4">Title</th>
            <th class="p-4">Slug</th>
            <th class="p-4">Content</th>
            <th class="p-4">Status</th>
            <th class="p-4">Published At</th>
            <th class="p-4">Created At</th>
            <th class="p-4">Actions</th>
          </tr>
        </thead>

        <tbody>
          @foreach ($blogs as $blog)
            <tr>

              <td class="p-4">
                {{ $blog->id }}
              </td>

              <td class="p-4 font-medium text-slate-800">
                {{ $blog->title }}
              </td>

              <td class="p-4 text-slate-500">
                {{ $blog->slug }}
              </td>

              <td class="p-4">
                {{ Str::limit($blog->content, 50) }}
              </td>

              <td class="p-4">

                @if ($blog->is_published)
                  <span class="bg-green-100 text-green-700 text-xs font-semibold px-3 py-1 rounded-full">
                    Published
                  </span>
                @else
                  <span class="bg-red-100 text-red-700 text-xs font-semibold px-3 py-1 rounded-full">
                    Draft
                  </span>
                @endif

              </td>

              <td class="p-4 text-sm text-slate-500">
                {{ $blog->published_at ?? 'Not set' }}
              </td>

              <td class="p-4 text-sm text-slate-500">
                {{ $blog->created_at->format('d M Y') }}
              </td>

              <td class="p-4">

                <div class="flex items-center gap-2">

                  <!-- VIEW -->
                  <a href="{{ route('admin.blogs.show', $blog->slug) }}"
                    class="bg-gray-500 hover:bg-gray-600 text-white px-3 py-1 rounded-md text-sm transition">
                    View
                  </a>

                  <!-- EDIT -->
                  <a href="{{ route('admin.blogs.edit', $blog->id) }}"
                    class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded-md text-sm transition">
                    Edit
                  </a>

                  <!-- DELETE -->
                  <form action="{{ route('admin.blogs.destroy', $blog->id) }}" method="POST"
                    onsubmit="return confirm('Are you sure you want to delete this blog?')">

                    @csrf
                    @method('DELETE')

                    <button type="submit"
                      class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-md text-sm transition">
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

    

    @include('partials.pagination', ['paginator' => $blogs])
  @else
    <div class="rounded-xl bg-white p-6 text-center text-gray-500 shadow">
      No blogs found.
    </div>

  @endif

@endsection
