@extends('admin.layouts.app')

@section('title', 'Edit Location | MyBlog')

@section('content')
  <div class="mb-6">
    <h2 class="text-2xl font-bold text-slate-700">Edit Location</h2>
    <p class="mt-1 text-sm text-slate-500">Update the details for {{ $location->name }}.</p>
  </div>

  <form action="{{ route('admin.locations.update', $location) }}" method="POST" class="space-y-6">
    @csrf
    @method('PUT')

    @include('admin.locations.form')

    <div class="flex gap-3">
      <button type="submit"
        class="rounded-lg bg-slate-900 px-5 py-3 text-sm font-semibold text-white hover:bg-slate-800">
        Update Location
      </button>

      <a href="{{ route('admin.locations.index') }}"
        class="rounded-lg border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-100">
        Back
      </a>
    </div>
  </form>
@endsection
