<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>

  @vite(['resources/css/app.css', 'resources/js/app.js'])

  <style>
    nav[role="navigation"] div:first-child {
      display: none;
    }

    .pagination {
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .pagination span,
    .pagination a {
      padding: 8px 14px;
      border-radius: 8px;
      border: 1px solid #e5e7eb;
      background: white;
      color: #374151;
      text-decoration: none;
      font-size: 14px;
      transition: 0.2s;
    }

    .pagination a:hover {
      background: #f3f4f6;
    }

    .pagination .active span {
      background: #2563eb;
      color: white;
      border-color: #2563eb;
    }

    .pagination .disabled span {
      background: #f9fafb;
      color: #9ca3af;
      cursor: not-allowed;
    }
  </style>
</head>

<body class="bg-gray-100 font-sans antialiased">

  <div class="flex min-h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-gray-900 text-white p-5">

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
    <main class="flex-1 p-8">

      <!-- Topbar -->
      <div class="bg-white rounded-xl shadow-sm p-5 mb-6 flex justify-between items-center">

        <h1 class="text-2xl font-bold text-gray-700">
          Admin Dashboard
        </h1>

        <span class="text-sm text-gray-500">
          Welcome, {{ auth()->user()->name }}
        </span>

      </div>

      <!-- Page Content -->
      <div class="bg-white rounded-xl shadow-sm p-6">
        @yield('content')
      </div>

    </main>

  </div>

</body>

</html>
