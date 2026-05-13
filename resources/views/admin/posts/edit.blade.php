@extends('admin.layouts.app')

@section('content')

  <h1>Edit Post</h1>

  @if ($errors->any())
    <div style="color:red;">

      <ul>
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>

    </div>
  @endif

  <form action="{{ route('admin.posts.update', $post->id) }}" method="POST">

    @csrf
    @method('PUT')

    <div>
      <label>Title</label>
      <br>
      <input type="text" name="title" value="{{ $post->title }}">
    </div>

    <br>

    <div>
      <label>Body</label>
      <br>
      <textarea name="body">{{ $post->body }}</textarea>
    </div>

    <br>

    <button type="submit">
      Update Post
    </button>

  </form>

@endsection
