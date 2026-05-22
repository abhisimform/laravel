@extends('layouts.app')

@section('title', $post->title . ' | Post | MyBlog')

@section('content')
  <article class="mx-auto max-w-4xl overflow-hidden rounded-[2rem] border border-slate-200 bg-white shadow-sm">
    <div class="bg-gradient-to-r from-slate-900 via-sky-900 to-cyan-700 px-8 py-10 text-white">
      <p class="text-sm uppercase tracking-[0.3em] text-sky-200">
        Story
      </p>
      <h1 class="mt-3 text-4xl font-bold leading-tight">
        {{ $post->title }}
      </h1>
      <div class="mt-4 flex flex-wrap gap-4 text-sm text-sky-100">
        <span>By {{ $post->user->name }}</span>
        <span>Published on {{ $post->created_at->format('d M Y') }}</span>
      </div>
    </div>

    <div class="px-8 py-8">
      <div class="prose prose-slate max-w-none text-lg leading-8 text-slate-700">
        {{ $post->body }}
      </div>

      <div class="mt-10 flex flex-wrap gap-3">
        <a href="{{ route('user.home') }}"
          class="rounded-full bg-slate-100 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-200">
          Back to feed
        </a>

        @if ($post->user_id === auth()->id())
          <a href="{{ route('user.posts.edit', $post->id) }}"
            class="rounded-full bg-amber-400 px-5 py-3 text-sm font-semibold text-slate-900 transition hover:bg-amber-300">
            Edit this post
          </a>
        @endif
      </div>
    </div>
  </article>
@endsection
