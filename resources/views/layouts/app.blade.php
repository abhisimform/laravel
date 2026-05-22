<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>@yield('title')</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
  class="min-h-screen bg-[radial-gradient(circle_at_top,_rgba(14,165,233,0.10),_transparent_35%),linear-gradient(180deg,_#f8fbff_0%,_#eef4ff_100%)] text-slate-800">

  {{-- Navbar --}}
  <header class="sticky top-0 z-40 border-b border-white/70 bg-white/80 backdrop-blur-xl">
    <div class="mx-auto flex max-w-7xl flex-col gap-4 px-4 py-4 lg:flex-row lg:items-center lg:justify-between">
      <div class="flex items-center justify-between gap-4">
        <a href="{{ route('user.home') }}" class="inline-flex items-center gap-3">
          <span
            class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-sky-500 via-cyan-400 to-emerald-300 text-lg font-bold text-slate-900 shadow-lg shadow-sky-200/70">
            M
          </span>
          <span>
            <span class="block text-lg font-bold tracking-tight text-slate-900">MyBlog</span>
            <span class="block text-xs uppercase tracking-[0.28em] text-slate-400">Write and manage</span>
          </span>
        </a>

        <div class="rounded-full bg-slate-100 px-3 py-2 text-xs font-medium text-slate-600 lg:hidden">
          {{ auth()->user()->name }}
        </div>
      </div>

      <div class="flex flex-col gap-4 lg:flex-1 lg:flex-row lg:items-center lg:justify-end">
        <nav class="flex flex-wrap items-center gap-2 text-sm font-medium">
          <a href="{{ route('user.home') }}"
            class="rounded-full px-4 py-2 transition {{ request()->routeIs('user.home') ? 'bg-slate-900 text-white shadow-lg' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
            Explore
          </a>
          <a href="{{ route('user.posts.index') }}"
            class="rounded-full px-4 py-2 transition {{ request()->routeIs('user.posts.*') ? 'bg-slate-900 text-white shadow-lg' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
            My Posts
          </a>
          <a href="{{ route('addresses.index') }}"
            class="rounded-full px-4 py-2 transition {{ request()->routeIs('addresses.*') ? 'bg-slate-900 text-white shadow-lg' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
            Addresses
          </a>
        </nav>

        <form action="{{ route('user.home') }}" method="GET"
          class="flex flex-1 items-center gap-2 rounded-full border border-slate-200 bg-white p-2 shadow-sm lg:max-w-md">
          <input type="text" name="search" value="{{ request('search') }}" placeholder="Search posts..."
            class="min-w-0 flex-1 bg-transparent px-3 py-2 text-sm text-slate-700 outline-none placeholder:text-slate-400">

          <button
            class="rounded-full bg-sky-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-sky-700">
            Search
          </button>
        </form>

        <div class="flex items-center gap-3">
          <div class="hidden rounded-full bg-slate-100 px-4 py-2 text-sm font-medium text-slate-600 lg:block">
            {{ auth()->user()->name }}
          </div>

          <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit"
              class="rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-600 transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-600">
              Logout
            </button>
          </form>
        </div>
      </div>
    </div>
  </header>

  {{-- Page Content --}}
  <main class="mx-auto max-w-7xl px-4 py-10">
    @yield('content')
  </main>

</body>

</html>
