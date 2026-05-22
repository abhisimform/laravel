@extends('layouts.app')

@section('title', 'Edit Post | MyBlog')

@section('content')
  <section class="mx-auto max-w-4xl">
    <div class="mb-8">
      <p class="text-sm font-semibold uppercase tracking-[0.25em] text-amber-600">Refine</p>
      <h1 class="mt-2 text-4xl font-bold text-slate-900">Edit your post</h1>
      <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-600">
        Update your writing, improve the message, and keep your content fresh.
      </p>
    </div>

    <div class="rounded-[2rem] border border-slate-200 bg-white p-8 shadow-sm">
      <form action="{{ route('user.posts.update', $post->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        @include('user.posts.form', ['post' => $post])

        <div class="flex flex-wrap gap-3">
          <button type="submit"
            class="rounded-full bg-amber-400 px-6 py-3 text-sm font-semibold text-slate-900 transition hover:bg-amber-300">
            Update Post
          </button>

          <a href="{{ route('user.posts.index') }}"
            class="rounded-full bg-slate-100 px-6 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-200">
            Cancel
          </a>
        </div>
      </form>
    </div>
  </section>
@endsection
