@extends('layouts.app')

@section('title', $post->title . ' | Post | MyBlog')

@section('content')
  <div class="max-w-3xl mx-auto bg-white rounded-xl shadow-sm p-8">

    {{-- Title --}}
    <h1 class="text-3xl font-bold text-gray-800 mb-4">
      {{ $post->title }}
    </h1>

    {{-- Meta --}}
    <div class="text-sm text-gray-500 mb-6">
      Published on {{ $post->created_at->format('d M Y') }}
    </div>

    {{-- Body --}}
    <div class="text-gray-700 leading-relaxed text-lg">
      {{ $post->body }}
    </div>

    {{-- Back button --}}
    <div class="mt-8">
      <a href="{{ route('user.home') }}" class="text-blue-600 hover:underline text-sm">
        ← Back to posts
      </a>
    </div>

  </div>
@endsection
