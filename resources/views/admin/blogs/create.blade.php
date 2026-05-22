@extends('admin.layouts.app')

@section('title', 'Create Blog | MyBlog')

@section('content')

<!DOCTYPE html>
<html>

<head>
  <title>Blog Validation Playground | MyBlog</title>

  <style>
    body {
      font-family: Arial;
      padding: 30px;
      background: #f5f5f5;
    }

    .box {
      background: white;
      padding: 20px;
      margin-bottom: 20px;
      border-radius: 8px;
      box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
    }

    input,
    textarea {
      width: 100%;
      padding: 10px;
      margin-top: 5px;
      margin-bottom: 10px;
    }

    label {
      font-weight: bold;
    }

    .error {
      color: red;
      margin-bottom: 10px;
    }

    button {
      padding: 10px 20px;
      background: black;
      color: white;
      border: none;
      cursor: pointer;
    }

    small {
      color: gray;
    }
  </style>
</head>

<body>

  <h1>🧠 Blog Validation Playground</h1>

  @if ($errors->any())
    <div class="box">
      <h3 style="color:red;">Validation Errors</h3>
      <ul>
        @foreach ($errors->all() as $error)
          <li class="error">{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form method="POST" action="/blogs">

    @csrf

    {{-- TITLE --}}
    <div class="box">
      <label>Title</label>
      <input type="text" name="title" value="{{ old('title') }}">
      <small>Triggers: required, min, slug generation, DB checks</small>
    </div>

    {{-- CONTENT --}}
    <div class="box">
      <label>Content</label>
      <textarea name="content">{{ old('content') }}</textarea>
      <small>Triggers: required, min length validation</small>
    </div>

    {{-- IS PUBLISHED --}}
    <div class="box">
      <label>Is Published? (1 or 0)</label>
      <input type="text" name="is_published" value="{{ old('is_published') }}">
      <small>Triggers: conditional publish rules</small>
    </div>

    {{-- PUBLISHED DATE --}}
    <div class="box">
      <label>Published At</label>
      <input type="datetime-local" name="published_at" value="{{ old('published_at') }}">
      <small>Required ONLY if is_published = true</small>
    </div>

    <button type="submit">Create Blog</button>

  </form>

</body>

</html>

@endsection
