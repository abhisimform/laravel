@extends('admin.layouts.app')

@section('content')

  <div class="max-w-3xl mx-auto">

    <h2 class="text-3xl font-bold text-gray-700 mb-6">
      Create Post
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

    <form action="{{ route('admin.posts.store') }}" method="POST" class="space-y-6">

      @csrf

      {{-- Title --}}
      <div>

        <label class="block text-sm font-medium text-gray-700 mb-2">
          Title <span class="text-red-500">*</span>
        </label>

        <input type="text" name="title" value="{{ old('title') }}" placeholder="Enter post title"
          class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">

      </div>

      {{-- Extra Field
      <div>

        <label class="block text-sm font-medium text-gray-700 mb-2">
          Subtitle
        </label>

        <input type="text" name="title1" value="{{ old('title1') }}" placeholder="Enter subtitle"
          class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">

      </div> --}}

      {{-- Body --}}
      <div>

        <label class="block text-sm font-medium text-gray-700 mb-2">
          Body <span class="text-red-500">*</span>
        </label>

        <textarea name="body" rows="6" placeholder="Write your content here..."
          class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">{{ old('body') }}</textarea>

      </div>

      {{-- Submit Button --}}
      <div>

        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg shadow">
          Save Post
        </button>

      </div>

    </form>

  </div>

@endsection
