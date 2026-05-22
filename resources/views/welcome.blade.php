<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Welcome | MyBlog</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100 text-slate-800">
  <main class="mx-auto flex min-h-screen max-w-4xl items-center justify-center px-6 py-12">
    <div class="w-full rounded-[2rem] border border-slate-200 bg-white p-10 text-center shadow-sm">
      <p class="text-sm font-semibold uppercase tracking-[0.3em] text-sky-600">Welcome</p>
      <h1 class="mt-4 text-4xl font-bold text-slate-900">MyBlog</h1>
      <p class="mx-auto mt-4 max-w-2xl text-sm leading-7 text-slate-600">
        A simple Laravel blog application with user and admin panels, post management, and address management.
      </p>

      <div class="mt-8 flex flex-wrap justify-center gap-3">
        <a href="{{ route('showLogin') }}"
          class="rounded-full bg-sky-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-sky-700">
          Login
        </a>

        <a href="{{ route('showRegister') }}"
          class="rounded-full border border-slate-200 bg-white px-6 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
          Register
        </a>
      </div>
    </div>
  </main>
</body>

</html>
