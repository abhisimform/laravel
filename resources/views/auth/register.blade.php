<!DOCTYPE html>
<html>

<head>
  <title>Register</title>
</head>

<body>

  <h1>Register</h1>

  @if ($errors->any())

    <div style="color:red; margin-bottom:15px;">

      <ul>

        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach

      </ul>

    </div>

  @endif

  <form action="{{ route('register') }}" method="POST">

    @csrf

    <div>

      <label>Name</label>
      <br>

      <input type="text" name="name" value="{{ old('name') }}" required>

    </div>

    <br>

    <div>

      <label>Email</label>
      <br>

      <input type="email" name="email" value="{{ old('email') }}" required>

    </div>

    <br>

    <div>

      <label>Password</label>
      <br>

      <input type="password" name="password" required>

    </div>

    <br>

    <div>

      <label>Confirm Password</label>
      <br>

      <input type="password" name="password_confirmation" required>

    </div>

    <br>

    <button type="submit">
      Register
    </button>

  </form>

  <br>

  Already have an account?
  <a href="{{ route('showLogin') }}">
    Login
  </a>

</body>

</html>
