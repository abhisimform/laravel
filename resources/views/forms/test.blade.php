<form method="POST" action="{{ route('form.post') }}">
  @csrf
{{ dd(session()); }}
  <input type="text" name="title">

  <button type="submit">Save</button>
</form>
