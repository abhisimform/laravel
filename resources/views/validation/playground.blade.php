<!DOCTYPE html>
<html>

<head>
  <title>Validation Playground | MyBlog</title>

  <style>
    body {
      font-family: Arial;
      padding: 30px;
    }

    .box {
      border: 1px solid #ccc;
      padding: 20px;
      margin-bottom: 30px;
    }

    input {
      display: block;
      margin-bottom: 10px;
      width: 400px;
      padding: 8px;
    }

    .error {
      color: red;
    }
  </style>
</head>

<body>

  <h1>Laravel Validation Playground</h1>

  @if ($errors->any())

    <div class="error">

      <ul>
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>

    </div>

  @endif

  <form method="POST" action="{{ route('validation.store') }}">

    @csrf

    <div class="box">

      <h2>Method 1 — required_if</h2>

      <input type="number" name="flag" placeholder="flag (0 or 1)">
      <input type="text" name="title" placeholder="title">

    </div>

    <div class="box">

      <h2>Method 2 — Rule::requiredIf</h2>

      <input type="number" name="advanced_flag" placeholder="advanced_flag">
      <input type="text" name="advanced_title" placeholder="advanced_title">

    </div>

    <div class="box">

      <h2>Method 3 — sometimes()</h2>

      <input type="text" name="sometimes_field" placeholder="sometimes_field">

    </div>

    <div class="box">

      <h2>Method 4 — exclude_if</h2>

      <input type="number" name="exclude_flag" placeholder="exclude_flag">
      <input type="text" name="excluded_title" placeholder="excluded_title">

    </div>

    <div class="box">

      <h2>Method 5 — required_unless</h2>

      <input type="text" name="status" placeholder="status">
      <input type="text" name="unless_title" placeholder="unless_title">

    </div>

    <div class="box">

      <h2>Method 6 — required_with</h2>

      <input type="email" name="email" placeholder="email">
      <input type="password" name="password" placeholder="password">

    </div>

    <div class="box">

      <h2>Method 7 — required_without</h2>

      <input type="text" name="phone" placeholder="phone">
      <input type="email" name="contact_email" placeholder="contact_email">

    </div>

    <div class="box">

      <h2>Method 8 — required_without_all</h2>

      <input type="text" name="backup_phone" placeholder="backup_phone">
      <input type="text" name="github" placeholder="github">
      <input type="text" name="linkedin" placeholder="linkedin">

    </div>

    <div class="box">

      <h2>Method 9 — prohibited_if</h2>

      <input type="number" name="is_public" placeholder="is_public">
      <input type="text" name="secret_field" placeholder="secret_field">

    </div>

    <div class="box">

      <h2>Method 10 — present_if</h2>

      <input type="number" name="present_flag" placeholder="present_flag">
      <input type="text" name="present_title" placeholder="present_title">

    </div>

    <div class="box">

      <h2>Method 11 — Conditional Arrays</h2>

      <input type="text" name="items[0][type]" placeholder="items[0][type]">
      <input type="text" name="items[0][discount]" placeholder="items[0][discount]">

    </div>

    <button type="submit">
      Submit
    </button>

  </form>

</body>

</html>
