<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>@yield('title')</title>

  @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center antialiased">

  <div class="w-full max-w-md bg-white shadow-xl rounded-2xl p-8">

    <div class="text-center mb-8">

      <h1 class="text-3xl font-bold text-gray-800">
        Laravel Blog
      </h1>

      <p class="text-gray-500 mt-2">
        @yield('heading')
      </p>

    </div>

    @yield('content')

  </div>

</body>

</html>
