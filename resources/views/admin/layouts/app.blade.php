<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Admin Dashboard | MyBlog')</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 font-sans antialiased">
  <div class="min-h-screen">
    <div id="admin-sidebar-backdrop" class="fixed inset-0 z-40 hidden bg-slate-950/50 lg:hidden"></div>

    <aside id="admin-sidebar"
      class="fixed inset-y-0 left-0 z-50 flex w-72 max-w-[85vw] -translate-x-full flex-col overflow-y-auto bg-slate-900 p-5 text-white shadow-2xl transition-transform duration-200 lg:w-64 lg:max-w-none lg:translate-x-0 lg:shadow-none">

      <div class="mb-8 flex items-center justify-between">
        <h2 class="text-2xl font-bold">
          Admin Panel
        </h2>

        <button type="button" id="admin-sidebar-close"
          class="rounded-lg border border-white/10 p-2 text-slate-200 hover:bg-white/10 lg:hidden"
          aria-label="Close sidebar">
          <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
            <path fill-rule="evenodd"
              d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
              clip-rule="evenodd" />
          </svg>
        </button>
      </div>

      <nav class="space-y-2">
        <a href="{{ route('admin.dashboard') }}"
          class="block rounded-xl px-4 py-3 transition {{ request()->routeIs('admin.dashboard') ? 'bg-white text-slate-900' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
          Dashboard
        </a>

        <a href="{{ route('admin.users.index') }}"
          class="block rounded-xl px-4 py-3 transition {{ request()->routeIs('admin.users.*') ? 'bg-white text-slate-900' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
          User
        </a>

        <a href="{{ route('admin.posts.index') }}"
          class="block rounded-xl px-4 py-3 transition {{ request()->routeIs('admin.posts.*') ? 'bg-white text-slate-900' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
          Posts
        </a>

        <a href="{{ route('admin.blogs.index') }}"
          class="block rounded-xl px-4 py-3 transition {{ request()->routeIs('admin.blogs.*') ? 'bg-white text-slate-900' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
          Blogs
        </a>

        <a href="{{ route('admin.addresses.index') }}"
          class="block rounded-xl px-4 py-3 transition {{ request()->routeIs('admin.addresses.*') ? 'bg-white text-slate-900' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
          Addresses
        </a>

        <a href="{{ route('admin.locations.index') }}"
          class="block rounded-xl px-4 py-3 transition {{ request()->routeIs('admin.locations.*') ? 'bg-white text-slate-900' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
          Locations
        </a>

        <a href="{{ route('admin.journeys.index') }}"
          class="block rounded-xl px-4 py-3 transition {{ request()->routeIs('admin.journeys.index', 'admin.journeys.create', 'admin.journeys.edit') ? 'bg-white text-slate-900' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
          Journeys
        </a>

        <a href="{{ route('admin.journeys.dashboard') }}"
          class="block rounded-xl px-4 py-3 transition {{ request()->routeIs('admin.journeys.dashboard', 'admin.journeys.stays', 'admin.journeys.analytics', 'admin.journeys.tiles', 'admin.journeys.where-was-i') ? 'bg-white text-slate-900' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
          Journey Insights
        </a>
      </nav>

      <div class="mt-auto pt-6">
        <form action="{{ route('logout') }}" method="POST">
          @csrf

          <button type="submit"
            class="w-full rounded-xl px-4 py-3 text-left text-slate-200 transition hover:bg-red-600 hover:text-white">
            Logout
          </button>
        </form>
      </div>
    </aside>

    <main class="min-w-0 p-4 sm:p-6 lg:ml-64 lg:h-screen lg:overflow-y-auto lg:p-8">
      <div class="mb-4 flex items-center justify-between rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:mb-6 sm:p-5">
        <div class="flex min-w-0 items-center gap-3">
          <button type="button" id="admin-sidebar-open"
            class="inline-flex shrink-0 items-center justify-center rounded-xl border border-slate-200 p-2.5 text-slate-700 hover:bg-slate-100 lg:hidden"
            aria-controls="admin-sidebar" aria-expanded="false" aria-label="Open sidebar">
            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
              <path fill-rule="evenodd"
                d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4A1 1 0 013 5zm0 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm1 4a1 1 0 100 2h12a1 1 0 100-2H4z"
                clip-rule="evenodd" />
            </svg>
          </button>

          <div class="min-w-0">
            <h1 class="truncate text-xl font-bold text-slate-700 sm:text-2xl">
              Admin Dashboard
            </h1>
          </div>
        </div>

        <div class="hidden items-center gap-3 sm:flex">
          <span class="text-right text-sm text-slate-500">
            Welcome, {{ auth()->user()->name }}
          </span>
        </div>
      </div>

      <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
        @yield('content')
      </div>
    </main>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const sidebar = document.getElementById('admin-sidebar');
      const backdrop = document.getElementById('admin-sidebar-backdrop');
      const openButton = document.getElementById('admin-sidebar-open');
      const closeButton = document.getElementById('admin-sidebar-close');

      if (!sidebar || !backdrop || !openButton || !closeButton) {
        return;
      }

      function openSidebar() {
        sidebar.classList.remove('-translate-x-full');
        backdrop.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
        openButton.setAttribute('aria-expanded', 'true');
      }

      function closeSidebar() {
        sidebar.classList.add('-translate-x-full');
        backdrop.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
        openButton.setAttribute('aria-expanded', 'false');
      }

      openButton.addEventListener('click', openSidebar);
      closeButton.addEventListener('click', closeSidebar);
      backdrop.addEventListener('click', closeSidebar);

      window.addEventListener('resize', function() {
        if (window.innerWidth >= 1024) {
          backdrop.classList.add('hidden');
          sidebar.classList.remove('-translate-x-full');
          document.body.classList.remove('overflow-hidden');
          openButton.setAttribute('aria-expanded', 'false');
          return;
        }

        sidebar.classList.add('-translate-x-full');
      });
    });
  </script>
</body>

</html>
