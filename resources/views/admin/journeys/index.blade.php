@extends('admin.layouts.app')

@section('title', 'Journeys | MyBlog')

@section('content')
  @include('admin.journeys.partials.insights-nav')

  <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
    <div>
      <h2 class="text-2xl font-bold text-slate-700">Journey Timeline</h2>
      <p class="mt-1 text-sm text-slate-500">Track movement between locations with quick filters and readable cards.</p>
    </div>

    <a href="{{ route('admin.journeys.create') }}"
      class="inline-flex items-center rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
      Add Journey
    </a>
  </div>

  @if (session('success'))
    <div class="mb-6 rounded-lg border border-green-400 bg-green-100 px-4 py-3 text-green-700">
      {{ session('success') }}
    </div>
  @endif

  <form method="GET" action="{{ route('admin.journeys.index') }}" class="mb-8 rounded-2xl border border-slate-200 bg-slate-50 p-4 sm:p-5">
    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
      <input type="text" name="search" value="{{ $filters['search'] }}" placeholder="Search notes"
        class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-slate-200">

      <select name="location_id"
        class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-slate-200">
        <option value="">All locations</option>
        @foreach ($locations as $location)
          <option value="{{ $location->id }}" @selected((string) $filters['location_id'] === (string) $location->id)>
            {{ $location->name }}
          </option>
        @endforeach
      </select>

      <select name="transport_type"
        class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-slate-200">
        <option value="">All transport types</option>
        @foreach ($transportTypes as $transportType)
          <option value="{{ $transportType }}" @selected($filters['transport_type'] === $transportType)>
            {{ $transportType }}
          </option>
        @endforeach
      </select>

      <select name="payment_mode"
        class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-slate-200">
        <option value="">All payment modes</option>
        @foreach ($paymentModes as $paymentMode)
          <option value="{{ $paymentMode }}" @selected($filters['payment_mode'] === $paymentMode)>
            {{ $paymentMode }}
          </option>
        @endforeach
      </select>

      <select name="transport_class"
        class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-slate-200">
        <option value="">All transport classes</option>
        @foreach ($transportClasses as $transportClass)
          <option value="{{ $transportClass }}" @selected($filters['transport_class'] === $transportClass)>
            {{ $transportClass }}
          </option>
        @endforeach
      </select>

      <input type="date" name="date_from" value="{{ $filters['date_from'] }}"
        class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-slate-200">

      <input type="date" name="date_to" value="{{ $filters['date_to'] }}"
        class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-slate-200">

      <input type="number" step="0.01" min="0" name="amount_min" value="{{ $filters['amount_min'] }}"
        placeholder="Minimum amount"
        class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-slate-200">

      <input type="number" step="0.01" min="0" name="amount_max" value="{{ $filters['amount_max'] }}"
        placeholder="Maximum amount"
        class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-slate-200">
    </div>

    <div class="mt-4 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
      <select name="sort"
        class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-slate-200 md:max-w-xs">
        <option value="latest" @selected($filters['sort'] === 'latest')>Latest first</option>
        <option value="oldest" @selected($filters['sort'] === 'oldest')>Oldest first</option>
        <option value="highest_amount" @selected($filters['sort'] === 'highest_amount')>Highest amount first</option>
        <option value="lowest_amount" @selected($filters['sort'] === 'lowest_amount')>Lowest amount first</option>
      </select>

      <div class="flex flex-col gap-3 sm:flex-row">
        <button type="submit"
          class="rounded-lg bg-slate-900 px-4 py-3 text-sm font-semibold text-white hover:bg-slate-800">
          Apply Filters
        </button>

        <a href="{{ route('admin.journeys.index') }}"
          class="rounded-lg border border-slate-300 px-4 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-100">
          Reset
        </a>
      </div>
    </div>
  </form>

  <div class="relative space-y-6 before:absolute before:left-4 before:top-2 before:h-[calc(100%-1rem)] before:w-px before:bg-slate-200 sm:before:left-6">
    @forelse ($journeys as $journey)
      @php
        $isUpcoming = $journey->travel_date->copy()->startOfDay()->gt(now()->startOfDay());
      @endphp
      <div class="relative pl-10 sm:pl-16">
        <div class="absolute left-[10px] top-8 h-4 w-4 rounded-full border-4 border-white {{ $isUpcoming ? 'bg-amber-500' : 'bg-slate-900' }} shadow sm:left-[18px]"></div>

        <article class="rounded-3xl border {{ $isUpcoming ? 'border-amber-200 bg-amber-50/40' : 'border-slate-200 bg-white' }} p-4 shadow-sm sm:p-6">
          <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
            <div>
              <div class="flex flex-wrap items-center gap-2">
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-slate-400">
                  {{ $journey->travel_date->format('d M Y') }}
                </p>
                @if ($isUpcoming)
                  <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-amber-700">
                    Upcoming
                  </span>
                @endif
              </div>

              <h3 class="mt-2 text-2xl font-bold text-slate-800">
                {{ $journey->fromLocation->name }} → {{ $journey->toLocation->name }}
              </h3>

              <div class="mt-3 flex flex-wrap gap-2 text-sm text-slate-600">
                <span class="rounded-full bg-slate-100 px-3 py-1">
                  {{ $journey->amount !== null ? '₹' . number_format((float) $journey->amount, 2) : 'Amount not added' }}
                </span>
                <span class="rounded-full bg-blue-50 px-3 py-1 text-blue-700">
                  {{ $journey->transport_type ?: 'Transport not added' }}
                </span>
                <span class="rounded-full bg-violet-50 px-3 py-1 text-violet-700">
                  {{ $journey->transport_class ?: 'Class not added' }}
                </span>
                <span class="rounded-full bg-emerald-50 px-3 py-1 text-emerald-700">
                  {{ $journey->payment_mode ?: 'Payment not added' }}
                </span>
                <span class="rounded-full bg-amber-50 px-3 py-1 text-amber-700">
                  {{ $journey->attachments_count }} attachment{{ $journey->attachments_count === 1 ? '' : 's' }}
                </span>
              </div>
            </div>

            <div class="text-sm text-slate-500 lg:text-right">
              <p>
                {{ $journey->departure_time ?: '--:--' }} to {{ $journey->arrival_time ?: '--:--' }}
              </p>
              <p class="mt-2">Updated {{ $journey->updated_at->diffForHumans() }}</p>
            </div>
          </div>

          @if ($journey->notes)
            <blockquote class="mt-5 rounded-2xl bg-slate-50 px-4 py-4 text-sm italic text-slate-600">
              "{{ $journey->notes }}"
            </blockquote>
          @endif

          <div class="mt-5 flex flex-wrap gap-3">
            <a href="{{ route('admin.journeys.edit', $journey) }}"
              class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
              Edit
            </a>

            <form action="{{ route('admin.journeys.destroy', $journey) }}" method="POST"
              onsubmit="return confirm('Are you sure you want to delete this journey?')">
              @csrf
              @method('DELETE')

              <button type="submit"
                class="rounded-lg bg-red-500 px-4 py-2 text-sm font-semibold text-white hover:bg-red-600">
                Delete
              </button>
            </form>
          </div>
        </article>
      </div>
    @empty
      <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-8 text-center text-slate-500">
        No journeys found for the current filters.
      </div>
    @endforelse
  </div>

  @include('partials.pagination', ['paginator' => $journeys])
@endsection
