@extends('admin.layouts.app')

@section('title', isset($blog) ? 'Edit Blog | MyBlog' : 'Create Blog | MyBlog')

@section('content')

  <div class="max-w-4xl mx-auto">

    <!-- PAGE HEADER -->
    <div class="flex justify-between items-center mb-6">

      <div>
        <h2 class="text-2xl font-bold text-gray-700">
          {{ isset($blog) ? 'Edit Blog' : 'Create Blog' }}
        </h2>

        <p class="text-sm text-gray-500 mt-1">
          {{ isset($blog) ? 'Update your existing blog details.' : 'Create and publish a new blog post.' }}
        </p>
      </div>

      <a href="{{ route('admin.blogs.index') }}"
        class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg transition">
        ← Back
      </a>

    </div>

    <!-- FORM CARD -->
    <div class="bg-white rounded-xl shadow p-6">

      <form method="POST"
        action="{{ isset($blog) ? route('admin.blogs.update', $blog->id) : route('admin.blogs.store') }}">

        @csrf

        @if (isset($blog))
          @method('PUT')
        @endif

        <!-- TITLE -->
        <div class="mb-6">

          <label class="block text-sm font-semibold text-gray-700 mb-2">
            Title
          </label>

          <input type="text" name="title" value="{{ old('title', $blog->title ?? '') }}"
            placeholder="Enter blog title"
            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">

          @error('title')
            <p class="text-red-500 text-sm mt-2">
              {{ $message }}
            </p>
          @enderror

        </div>

        <!-- CONTENT -->
        <div class="mb-6">

          <label class="block text-sm font-semibold text-gray-700 mb-2">
            Content
          </label>

          <textarea name="content" rows="6" placeholder="Write your blog content..."
            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">{{ old('content', $blog->content ?? '') }}</textarea>

          @error('content')
            <p class="text-red-500 text-sm mt-2">
              {{ $message }}
            </p>
          @enderror

        </div>

        <!-- STATUS -->
        <div class="mb-6">

          <label class="block text-sm font-semibold text-gray-700 mb-2">
            Publish Status
          </label>

          <select name="is_published"
            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">

            <option value="0" {{ old('is_published', $blog->is_published ?? 0) == 0 ? 'selected' : '' }}>
              Draft
            </option>

            <option value="1" {{ old('is_published', $blog->is_published ?? 0) == 1 ? 'selected' : '' }}>
              Published
            </option>

          </select>

          @error('is_published')
            <p class="text-red-500 text-sm mt-2">
              {{ $message }}
            </p>
          @enderror

        </div>

        <!-- PUBLISHED DATE -->
        <div class="mb-6">

          <label class="block text-sm font-semibold text-gray-700 mb-2">
            Published At
          </label>

          <input type="datetime-local" name="published_at"
            value="{{ old(
                'published_at',
                isset($blog->published_at) ? \Carbon\Carbon::parse($blog->published_at)->format('Y-m-d\TH:i') : '',
            ) }}"
            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">

          @error('published_at')
            <p class="text-red-500 text-sm mt-2">
              {{ $message }}
            </p>
          @enderror

          <p class="text-xs text-gray-400 mt-2">
            Required only when blog status is published.
          </p>

        </div>

        <!-- ACTION BUTTONS -->
        <div class="flex items-center gap-3">

          <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg transition">

            {{ isset($blog) ? 'Update Blog' : 'Create Blog' }}

          </button>

          <a href="{{ route('admin.blogs.index') }}"
            class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-3 rounded-lg transition">

            Cancel

          </a>

        </div>

      </form>

    </div>

  </div>

@endsection
