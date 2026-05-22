@extends('admin.layouts.app')

@section('title', 'Create Location | MyBlog')

@section('content')
  <div class="mb-6">
    <h2 class="text-2xl font-bold text-slate-700">Create Location</h2>
    <p class="mt-1 text-sm text-slate-500">Add a new place that can be used in journeys.</p>
  </div>

  <form action="{{ route('admin.locations.store') }}" method="POST" class="space-y-6">
    @csrf

    @include('admin.locations.form')

    <div class="flex gap-3">
      <button type="submit"
        class="rounded-lg bg-slate-900 px-5 py-3 text-sm font-semibold text-white hover:bg-slate-800">
        Save Location
      </button>

      <a href="{{ route('admin.locations.index') }}"
        class="rounded-lg border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-100">
        Cancel
      </a>
    </div>
  </form>
@endsection
