@extends('admin.layouts.app')

@section('title', 'Edit Post | MyBlog')

@section('content')
  <div class="max-w-3xl mx-auto">

    <h2 class="text-3xl font-bold text-gray-700 mb-6">
      Edit Post
    </h2>

    {{-- Validation Errors --}}
    @if ($errors->any())
      <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
        <ul class="list-disc list-inside space-y-1">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form action="{{ route('admin.posts.update', $post->id) }}" method="POST" class="space-y-6">
      @csrf
      @method('PUT')

      {{-- Title --}}
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">
          Title <span class="text-red-500">*</span>
        </label>

        <input type="text" name="title" value="{{ old('title', $post->title) }}"
          class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-yellow-500 focus:outline-none">
      </div>

      {{-- Body --}}
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">
          Body <span class="text-red-500">*</span>
        </label>

        <textarea name="body" rows="6"
          class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-yellow-500 focus:outline-none">{{ old('body', $post->body) }}</textarea>
      </div>

      {{-- Submit --}}
      <div class="flex gap-3">
        <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-3 rounded-lg shadow">
          Update Post
        </button>

        <a href="{{ route('admin.posts.index') }}"
          class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-6 py-3 rounded-lg">
          Cancel
        </a>
      </div>
    </form>

  </div>
@endsection
