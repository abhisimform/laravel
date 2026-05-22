<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Admin Dashboard | MyBlog')</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="overflow-hidden bg-slate-100 font-sans antialiased">

  <div class="flex h-screen">

    <!-- Sidebar -->
    <aside class="h-screen w-64 shrink-0 bg-slate-900 p-5 text-white">

      <h2 class="text-2xl font-bold mb-8">
        Admin Panel
      </h2>

      <nav class="space-y-3">

        <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 rounded-lg hover:bg-gray-800 transition">
          Dashboard
        </a>

        <a href="{{ route('admin.users.index') }}" class="block px-4 py-2 rounded-lg hover:bg-gray-800 transition">
          User
        </a>

        <a href="{{ route('admin.posts.index') }}" class="block px-4 py-2 rounded-lg hover:bg-gray-800 transition">
          Posts
        </a>

        <a href="{{ route('admin.blogs.index') }}" class="block px-4 py-2 rounded-lg hover:bg-gray-800 transition">
          Blogs
        </a>

        <a href="{{ route('admin.addresses.index') }}"
          class="block px-4 py-2 rounded-lg hover:bg-gray-800 transition">
          Addresses
        </a>

        <a href="{{ route('admin.locations.index') }}"
          class="block px-4 py-2 rounded-lg hover:bg-gray-800 transition">
          Locations
        </a>

        <a href="{{ route('admin.journeys.index') }}"
          class="block px-4 py-2 rounded-lg hover:bg-gray-800 transition">
          Journeys
        </a>

        <a href="{{ route('admin.journeys.dashboard') }}"
          class="block px-4 py-2 rounded-lg hover:bg-gray-800 transition">
          Journey Insights
        </a>

        <form action="{{ route('logout') }}" method="POST">
          @csrf

          <button type="submit"
            class="w-full text-left px-4 py-2 rounded-lg hover:bg-red-600 transition cursor-pointer">
            Logout
          </button>
        </form>

      </nav>
    </aside>

    <!-- Main Content -->
    <main class="h-screen flex-1 overflow-y-auto p-8">

      <!-- Topbar -->
      <div
        class="mb-6 flex items-center justify-between rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">

        <h1 class="text-2xl font-bold text-slate-700">
          Admin Dashboard
        </h1>

        <div class="flex items-center gap-3">
          <span class="text-sm text-slate-500">
            Welcome, {{ auth()->user()->name }}
          </span>
        </div>

      </div>

      <!-- Page Content -->
      <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        @yield('content')
      </div>

    </main>

  </div>

</body>

</html>
