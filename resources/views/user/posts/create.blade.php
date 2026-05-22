@extends('layouts.app')

@section('title', 'Create Post | MyBlog')

@section('content')
  <section class="mx-auto max-w-4xl">
    <div class="mb-8">
      <p class="text-sm font-semibold uppercase tracking-[0.25em] text-sky-600">Write</p>
      <h1 class="mt-2 text-4xl font-bold text-slate-900">Create a new post</h1>
      <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-600">
        Share something useful, thoughtful, or interesting with your readers.
      </p>
    </div>

    <div class="rounded-[2rem] border border-slate-200 bg-white p-8 shadow-sm">
      <form action="{{ route('user.posts.store') }}" method="POST" class="space-y-6">
        @csrf

        @include('user.posts.form')

        <div class="flex flex-wrap gap-3">
          <button type="submit"
            class="rounded-full bg-sky-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-sky-700">
            Publish Post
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
