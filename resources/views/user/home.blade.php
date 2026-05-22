@extends('layouts.app')

@section('title', 'Home | MyBlog')

@section('content')
  <section class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-slate-950 via-sky-900 to-cyan-700 px-8 py-12 text-white shadow-2xl shadow-sky-200/40">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(255,255,255,0.18),_transparent_25%)]"></div>
    <div class="relative grid gap-8 lg:grid-cols-[1.5fr_0.9fr] lg:items-end">
      <div>
        <p class="text-sm uppercase tracking-[0.35em] text-sky-200">Dashboard</p>
        <h1 class="mt-4 text-4xl font-bold leading-tight lg:text-5xl">
          {{ $greeting }}
        </h1>
        <p class="mt-4 max-w-2xl text-sm leading-7 text-sky-100/90">
          Discover new posts, publish your own ideas, and manage your account from one clean workspace.
        </p>

        <div class="mt-8 flex flex-wrap gap-3">
          <a href="{{ route('user.posts.create') }}"
            class="rounded-full bg-white px-6 py-3 text-sm font-semibold text-slate-900 transition hover:-translate-y-0.5 hover:bg-sky-50">
            Create a Post
          </a>
          <a href="{{ route('addresses.index') }}"
            class="rounded-full border border-white/30 px-6 py-3 text-sm font-semibold text-white transition hover:bg-white/10">
            Manage Addresses
          </a>
        </div>
      </div>

      <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-1">
        <div class="rounded-[1.5rem] border border-white/15 bg-white/10 p-5 backdrop-blur-sm">
          <p class="text-xs uppercase tracking-[0.28em] text-sky-200">My Posts</p>
          <p class="mt-3 text-4xl font-bold">{{ $myPostsCount }}</p>
          <p class="mt-2 text-sm text-sky-100/80">Posts created by you</p>
        </div>

        <div class="rounded-[1.5rem] border border-white/15 bg-white/10 p-5 backdrop-blur-sm">
          <p class="text-xs uppercase tracking-[0.28em] text-sky-200">Saved Addresses</p>
          <p class="mt-3 text-4xl font-bold">{{ $myAddressesCount }}</p>
          <p class="mt-2 text-sm text-sky-100/80">Delivery and billing addresses</p>
        </div>
      </div>
    </div>
  </section>

  @if (request('search'))
    <div class="theme-soft-card mt-8 flex flex-wrap items-center gap-3 px-4 py-3">
      <p class="text-sm text-slate-600">
        Search results for
        <span class="font-semibold text-slate-900">"{{ request('search') }}"</span>
      </p>

      <a href="{{ route('user.home') }}"
        class="rounded-full bg-rose-50 px-3 py-1 text-xs font-semibold text-rose-600 transition hover:bg-rose-100">
        Clear Search
      </a>
    </div>
  @endif

  <section class="mt-10">
    <div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
      <div>
        <p class="text-sm font-semibold uppercase tracking-[0.28em] text-sky-600">Explore</p>
        <h2 class="mt-2 text-3xl font-bold text-slate-900">Latest posts</h2>
      </div>

      <a href="{{ route('user.posts.index') }}"
        class="inline-flex items-center text-sm font-semibold text-sky-700 hover:text-sky-900">
        Manage your posts
      </a>
    </div>

    @if ($posts->count() > 0)
      <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
        @foreach ($posts as $post)
          <article
            class="theme-card group flex h-full flex-col p-6 duration-300 hover:-translate-y-1 hover:shadow-xl">
            <div class="flex items-center justify-between gap-3">
              <span class="rounded-full bg-sky-50 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-sky-700">
                {{ $post->user_id === auth()->id() ? 'Your Post' : 'Community' }}
              </span>
              <span class="text-xs text-slate-400">{{ $post->created_at->format('d M Y') }}</span>
            </div>

            <h3 class="mt-5 text-2xl font-semibold leading-tight text-slate-900">
              {{ $post->title }}
            </h3>

            <p class="mt-4 text-sm leading-7 text-slate-600">
              {{ Str::limit($post->body, 150) }}
            </p>

            <div class="mt-auto pt-8">
              <div class="mb-5 flex items-center justify-between gap-3">
                <p class="text-sm text-slate-500">
                  By
                  <span class="font-semibold text-slate-800">{{ $post->user->name }}</span>
                </p>
              </div>

              <div class="flex flex-wrap gap-3">
                <a href="{{ route('posts.show', $post->id) }}"
                  class="rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition group-hover:bg-sky-700">
                  Read More
                </a>

                @if ($post->user_id === auth()->id())
                  <a href="{{ route('user.posts.edit', $post->id) }}"
                    class="rounded-full bg-amber-100 px-4 py-2 text-sm font-semibold text-amber-800 transition hover:bg-amber-200">
                    Edit
                  </a>
                @endif
              </div>
            </div>
          </article>
        @endforeach
      </div>

      @include('partials.pagination', ['paginator' => $posts])
    @else
      <div class="theme-card border-dashed px-8 py-16 text-center text-slate-500">
        No posts found.
      </div>
    @endif
  </section>
@endsection
