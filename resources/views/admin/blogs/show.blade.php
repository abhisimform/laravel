@extends('admin.layouts.app')

@section('title', $blog->title . ' | MyBlog')

@section('content')

  <div class="max-w-5xl mx-auto">

    <!-- PAGE HEADER -->
    <div class="flex justify-between items-center mb-6">

      <div>
        <h2 class="text-3xl font-bold text-gray-800">
          {{ $blog->title }}
        </h2>

        <p class="text-sm text-gray-500 mt-1">
          Blog Details & Preview
        </p>
      </div>

      <a href="{{ route('admin.blogs.index') }}"
        class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg transition">
        ← Back
      </a>

    </div>

    <!-- BLOG CARD -->
    <div class="bg-white rounded-2xl shadow p-8">

      <!-- TOP META -->
      <div class="flex flex-wrap items-center gap-4 mb-6">

        <!-- STATUS -->
        @if ($blog->is_published)
          <span class="bg-green-100 text-green-700 text-sm font-semibold px-4 py-1 rounded-full">
            Published
          </span>
        @else
          <span class="bg-red-100 text-red-700 text-sm font-semibold px-4 py-1 rounded-full">
            Draft
          </span>
        @endif

        <!-- SLUG -->
        <span class="bg-gray-100 text-gray-600 text-sm px-4 py-1 rounded-full">
          {{ $blog->slug }}
        </span>

      </div>

      <!-- BLOG INFO -->
      <div class="grid md:grid-cols-2 gap-6 mb-8">

        <div>
          <h4 class="text-sm font-semibold text-gray-500 mb-1">
            Published At
          </h4>

          <p class="text-gray-700">
            {{ $blog->published_at ?? 'Not set' }}
          </p>
        </div>

        <div>
          <h4 class="text-sm font-semibold text-gray-500 mb-1">
            Created At
          </h4>

          <p class="text-gray-700">
            {{ $blog->created_at->format('d M Y, h:i A') }}
          </p>
        </div>

      </div>

      <!-- CONTENT -->
      <div class="border-t pt-6">

        <h3 class="text-lg font-semibold text-gray-800 mb-4">
          Blog Content
        </h3>

        <div class="leading-8 text-gray-700 whitespace-pre-line">
          {{ $blog->content }}
        </div>

      </div>

      <!-- ACTION BUTTONS -->
      <div class="flex items-center gap-3 mt-8 pt-6 border-t">

        <a href="{{ route('admin.blogs.edit', $blog->id) }}"
          class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg transition">

          Edit Blog

        </a>

        <form action="{{ route('admin.blogs.destroy', $blog->id) }}" method="POST"
          onsubmit="return confirm('Are you sure you want to delete this blog?')">

          @csrf
          @method('DELETE')

          <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-5 py-2 rounded-lg transition">

            Delete Blog

          </button>

        </form>

      </div>

    </div>

  </div>

@endsection
