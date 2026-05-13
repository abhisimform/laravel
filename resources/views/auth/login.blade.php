<!DOCTYPE html>
<html>

<head>
  <title>Login</title>
</head>

<body>

  <h1>Login</h1>

  <form action="{{ route('login') }}" method="POST">

    @csrf

    <div>

      <label>Email</label>
      <br>

      <input type="email" name="email" value="{{ old('email') }}" required>

      @error('email')
        <p style="color:red;">
          {{ $message }}
        </p>
      @enderror

    </div>

    <br>

    <div>

      <label>Password</label>
      <br>

      <input type="password" name="password" required value="123456">

    </div>

    <br>

    <button type="submit">
      Login
    </button>

  </form>

  <br>

  Don't have an account?
  <a href="{{ route('showRegister') }}">
    Register
  </a>

</body>

</html>
