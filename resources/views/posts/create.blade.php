@extends('layouts.app')

@section('content')

<h1>Create Post</h1>

@if($errors->any())

<div style="color:red;">

  <ul>
    @foreach($errors->all() as $error)
    <li>{{ $error }}</li>
    @endforeach
  </ul>

</div>

@endif

<form action="/posts" method="POST">

  @csrf

  <div>
    <label>Title</label>
    <br>
    <input type="text" name="title">
  </div>

  <br>

  <div>
    <label>Body</label>
    <br>
    <textarea name="body"></textarea>
  </div>

  <br>

  <button type="submit">
    Save Post
  </button>

</form>

@endsection