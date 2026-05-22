<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>@yield('title')</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex min-h-screen items-center justify-center bg-slate-100 antialiased">

  <div class="w-full max-w-md rounded-2xl bg-white p-8 shadow-xl">

    <div class="text-center mb-8">

      <h1 class="text-3xl font-bold text-gray-800">
        Laravel Blog
      </h1>

      <p class="mt-2 text-gray-500">
        @yield('heading')
      </p>

    </div>

    @yield('content')

  </div>

</body>

</html>
