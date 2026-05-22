@extends('admin.layouts.app')

@section('title', 'Locations | MyBlog')

@section('content')
  <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
    <div>
      <h2 class="text-2xl font-bold text-slate-700">Locations</h2>
      <p class="mt-1 text-sm text-slate-500">Manage the places used by the journey tracker.</p>
    </div>

    <a href="{{ route('admin.locations.create') }}"
      class="inline-flex items-center rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
      Add Location
    </a>
  </div>

  @if (session('success'))
    <div class="mb-6 rounded-lg border border-green-400 bg-green-100 px-4 py-3 text-green-700">
      {{ session('success') }}
    </div>
  @endif

  @if (session('error'))
    <div class="mb-6 rounded-lg border border-red-400 bg-red-100 px-4 py-3 text-red-700">
      {{ session('error') }}
    </div>
  @endif

  <form method="GET" action="{{ route('admin.locations.index') }}" class="mb-6 rounded-2xl border border-slate-200 bg-slate-50 p-4">
    <div class="grid gap-4 md:grid-cols-[1fr_auto]">
      <input type="text" name="search" value="{{ $search }}"
        placeholder="Search by name, city, state, or category"
        class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200">

      <div class="flex gap-3">
        <button type="submit"
          class="rounded-lg bg-slate-900 px-4 py-3 text-sm font-semibold text-white hover:bg-slate-800">
          Search
        </button>

        <a href="{{ route('admin.locations.index') }}"
          class="rounded-lg border border-slate-300 px-4 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-100">
          Reset
        </a>
      </div>
    </div>
  </form>

  <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
    @forelse ($locations as $location)
      <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex items-start justify-between gap-4">
          <div>
            <h3 class="text-lg font-bold text-slate-800">{{ $location->name }}</h3>
            <p class="mt-1 text-sm text-slate-500">{{ $location->category }}</p>
          </div>

          @if ($location->is_home)
            <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700">Home</span>
          @endif
        </div>

        <div class="mt-4 space-y-2 text-sm text-slate-600">
          <p>{{ $location->city ?: 'No city' }}{{ $location->state ? ', ' . $location->state : '' }}</p>
          <p>From journeys: {{ $location->journeys_from_count }}</p>
          <p>To journeys: {{ $location->journeys_to_count }}</p>
        </div>

        @if ($location->notes)
          <p class="mt-4 rounded-xl bg-slate-50 p-3 text-sm text-slate-600">
            {{ $location->notes }}
          </p>
        @endif

        <div class="mt-5 flex gap-2">
          <a href="{{ route('admin.locations.edit', $location) }}"
            class="rounded-lg bg-slate-200 px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-300">
            Edit
          </a>

          <form action="{{ route('admin.locations.destroy', $location) }}" method="POST"
            onsubmit="return confirm('Are you sure you want to delete this location?')">
            @csrf
            @method('DELETE')

            <button type="submit"
              class="rounded-lg bg-red-500 px-3 py-2 text-sm font-semibold text-white hover:bg-red-600">
              Delete
            </button>
          </form>
        </div>
      </div>
    @empty
      <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-8 text-center text-slate-500 md:col-span-2 xl:col-span-3">
        No locations found yet.
      </div>
    @endforelse
  </div>

  @include('partials.pagination', ['paginator' => $locations])
@endsection
