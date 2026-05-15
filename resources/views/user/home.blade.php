@extends('layouts.app')

@section('title', 'Home | MyBlog')

@section('content')
  <h1 class="text-3xl font-bold mb-8">
    Latest Posts
  </h1>

  @if (request('search'))
    <div class="mb-6 flex items-center flex-start px-4 py-3 rounded-lg gap-3">
      <p class="text-gray-600">
        Search results for:
        <span class="font-semibold">
          "{{ request('search') }}"
        </span>
      </p>

      <a href="{{ route('user.home') }}" class="text-sm text-red-600 underline">
        Clear
      </a>
    </div>
  @endif

  @if ($posts->count() > 0)

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">

      @foreach ($posts as $post)
        <div class="bg-white rounded-xl shadow-sm p-5 hover:shadow-md transition flex flex-col">

          {{-- Title --}}
          <h2 class="text-xl font-semibold mb-3 text-gray-800">
            {{ $post->title }}
          </h2>

          {{-- Body --}}
          <p class="text-gray-600 text-sm leading-relaxed mb-5">
            {{ Str::limit($post->body, 120) }}
          </p>

          {{-- Push bottom content down --}}
          <div class="mt-auto">
            {{-- Author --}}
            <p class="text-sm text-gray-500 mb-4">
              By
              <span class="font-medium text-gray-700">
                {{ $post->user->name }}
              </span>
            </p>

            {{-- Read More --}}
            <a href="{{ route('posts.show', $post->id) }}"
              class="inline-flex items-center text-blue-600 text-sm font-medium hover:underline">
              Read More →
            </a>
          </div>

        </div>
      @endforeach

    </div>
  @else
    <div class="text-center py-16 text-gray-500">
      No posts found
    </div>
  @endif
@endsection
