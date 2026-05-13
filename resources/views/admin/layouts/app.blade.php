<!DOCTYPE html>
<html>

<head>
  <title>Laravel Blog</title>

  <style>
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }

    th,
    td {
      border: 1px solid #ccc;
      padding: 12px;
      text-align: left;
    }

    th {
      background-color: #f4f4f4;
    }

    tr:nth-child(even) {
      background-color: #fafafa;
    }

    .actions {
      display: flex;
      gap: 10px;
      align-items: center;
    }

    form {
      margin: 0;
    }

    a {
      text-decoration: none;
      color: blue;
    }

    button {
      padding: 5px 10px;
      cursor: pointer;
    }
  </style>
</head>

<body>

  <nav style="margin-bottom:20px;">

    <a href="{{ route('admin.dashboard') }}">Admin Dashboard</a>

    |

    <a href="{{ route('admin.posts.index') }}">All Posts</a>

    |

    <form action="{{ route('logout') }}" method="POST">

      @csrf

      <button type="submit">
        Logout
      </button>

    </form>

  </nav>

  <hr>

  @yield('content')

</body>

</html>
