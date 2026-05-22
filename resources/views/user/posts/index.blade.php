@extends('layouts.app')

@section('title', 'My Posts | MyBlog')

@section('content')
  <section class="mb-8 rounded-[2rem] bg-gradient-to-br from-slate-900 via-sky-900 to-cyan-700 px-8 py-10 text-white shadow-xl">
    <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
      <div>
        <p class="text-sm uppercase tracking-[0.3em] text-sky-200">Creator Space</p>
        <h1 class="mt-3 text-4xl font-bold">Manage your posts</h1>
        <p class="mt-3 max-w-2xl text-sm text-sky-100/90">
          Draft ideas, publish updates, and keep your writing organized in one place.
        </p>
      </div>

      <a href="{{ route('user.posts.create') }}"
        class="inline-flex items-center justify-center rounded-full bg-white px-6 py-3 text-sm font-semibold text-slate-900 shadow-lg transition hover:-translate-y-0.5 hover:bg-sky-50">
        Create New Post
      </a>
    </div>
  </section>

  @if (session('success'))
    <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-700">
      {{ session('success') }}
    </div>
  @endif

  @if ($posts->count() > 0)
    <div class="grid gap-6 md:grid-cols-2">
      @foreach ($posts as $post)
        <article class="theme-card p-6 hover:-translate-y-1 hover:shadow-lg">
          <div class="flex items-start justify-between gap-4">
            <div>
              <p class="text-xs font-semibold uppercase tracking-[0.25em] text-sky-600">
                Your Post
              </p>
              <h2 class="mt-2 text-2xl font-semibold text-slate-900">
                {{ $post->title }}
              </h2>
            </div>

            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-600">
              {{ $post->created_at->format('d M Y') }}
            </span>
          </div>

          <p class="mt-4 text-sm leading-7 text-slate-600">
            {{ Str::limit($post->body, 180) }}
          </p>

          <div class="mt-6 flex flex-wrap gap-3">
            <a href="{{ route('posts.show', $post->id) }}"
              class="rounded-full bg-slate-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-slate-700">
              Read
            </a>

            <a href="{{ route('user.posts.edit', $post->id) }}"
              class="rounded-full bg-amber-400 px-4 py-2 text-sm font-medium text-slate-900 transition hover:bg-amber-300">
              Edit
            </a>

            <form action="{{ route('user.posts.destroy', $post->id) }}" method="POST"
              onsubmit="return confirm('Are you sure you want to delete this post?')">
              @csrf
              @method('DELETE')

              <button type="submit"
                class="rounded-full bg-rose-100 px-4 py-2 text-sm font-medium text-rose-700 transition hover:bg-rose-200">
                Delete
              </button>
            </form>
          </div>
        </article>
      @endforeach
    </div>

    @include('partials.pagination', ['paginator' => $posts])
  @else
    <div class="theme-card border-dashed px-8 py-16 text-center">
      <h2 class="text-2xl font-semibold text-slate-900">No posts yet</h2>
      <p class="mx-auto mt-3 max-w-xl text-sm leading-7 text-slate-600">
        Start with your first post and it will appear here for quick editing and management.
      </p>
      <a href="{{ route('user.posts.create') }}"
        class="mt-6 inline-flex items-center rounded-full bg-sky-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-sky-700">
        Write Your First Post
      </a>
    </div>
  @endif
@endsection
