<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>@yield('title')</title>

  @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="bg-gray-50 text-gray-800">

  {{-- Navbar --}}
  <header class="bg-white shadow-sm">
    <div class="max-w-6xl mx-auto px-4 py-4 flex justify-between items-center">

      <a href="{{ route('user.home') }}" class="text-xl font-bold text-blue-600">
        MyBlog
      </a>

      <nav class="flex items-center gap-4">
        {{-- Search form --}}
        <form action="{{ route('user.home') }}" method="GET" class="flex gap-2">
          <input type="text" name="search" value="{{ request('search') }}" placeholder="Search posts..."
            class="border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-400 focus:outline-none">

          <button class="bg-blue-600 text-white px-3 py-2 rounded-lg text-sm">
            Search
          </button>
        </form>

        {{-- Logout --}}
        <form action="{{ route('logout') }}" method="POST">
          @csrf

          <button type="submit" class="text-sm text-gray-600 hover:text-red-500">
            Logout
          </button>
        </form>
      </nav>

    </div>
  </header>

  {{-- Page Content --}}
  <main class="max-w-6xl mx-auto px-4 py-10">
    @yield('content')
  </main>

</body>

</html>
