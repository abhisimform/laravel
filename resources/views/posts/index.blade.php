@extends('layouts.app')

@section('content')

<h1>All Posts</h1>

<a href="/posts/create">
  Create New Post
</a>

<table>

  <thead>
    <tr>
      <th>ID</th>
      <th>Title</th>
      <th>Body</th>
      <th>Created At</th>
      <th>Updated At</th>
      <th>Actions</th>
    </tr>
  </thead>

  <tbody>

    @foreach($posts as $post)

    <tr>

      <td>{{ $post->id }}</td>

      <td>{{ $post->title }}</td>

      <td>{{ $post->body }}</td>

      <td>{{ $post->created_at }}</td>

      <td>{{ $post->updated_at }}</td>

      <td>

        <div class="actions">

          <a href="/posts/{{ $post->id }}/edit">
            Edit
          </a>

          <form action="/posts/{{ $post->id }}" method="POST">

            @csrf
            @method('DELETE')

            <button type="submit">
              Delete
            </button>

          </form>

        </div>

      </td>

    </tr>

    @endforeach

  </tbody>

</table>

@endsection