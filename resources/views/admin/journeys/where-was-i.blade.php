@extends('admin.layouts.app')

@section('title', 'Where Was I? | MyBlog')

@section('content')
  @include('admin.journeys.partials.insights-nav')

  @php
    $categoryIcons = [
        'home' => '🏠',
        'family' => '🏡',
        'work' => '💼',
        'office' => '💼',
        'study' => '🎓',
        'college' => '🎓',
        'school' => '🎓',
        'travel' => '✈️',
        'vacation' => '🌴',
        'holiday' => '🌴',
        'hotel' => '🛎️',
        'hostel' => '🛏️',
        'pg' => '🛏️',
    ];

    $normalizedCategory = strtolower((string) ($stay['category'] ?? ''));
    $locationIcon = $stay['is_home'] ?? false ? '🏠' : $categoryIcons[$normalizedCategory] ?? '📍';
    $badgeClasses =
        $stay['is_home'] ?? false
            ? 'bg-emerald-100 text-emerald-700 ring-emerald-200'
            : 'bg-sky-100 text-sky-700 ring-sky-200';
  @endphp

  <div class="mx-auto max-w-6xl">
    <div class="mb-8 text-center lg:mb-10">
      <p class="text-sm font-semibold uppercase tracking-[0.24em] text-slate-400">Life Timeline Search</p>
      <h2 class="mt-3 text-3xl font-bold text-slate-800">Where Was I?</h2>
      <p class="mt-3 mb-2 text-sm text-slate-500">Pick any date to instantly see the stay calculated from your journey
        timeline.</p>
    </div>

    <div class="grid gap-6 lg:grid-cols-[320px_minmax(0,1fr)] lg:items-start xl:grid-cols-[340px_minmax(0,1fr)] xl:gap-8">
      <aside class="rounded-[2rem] border border-slate-200 bg-white p-5 shadow-sm sm:p-6 lg:sticky lg:top-6">
        <p class="text-sm font-semibold uppercase tracking-[0.22em] text-slate-400">Life Timeline Search</p>
        <h3 class="mt-3 text-2xl font-bold text-slate-800">Find your stay by date</h3>
        <p class="mt-3 text-sm text-slate-500">Keep the search visible while you review the stay details and journey
          context.</p>

        <form method="GET" action="{{ route('admin.journeys.where-was-i') }}" class="mt-6 space-y-4">
          <div>
            <label for="where-was-i-date" class="mb-2 block text-sm font-medium text-slate-700">Choose Date</label>
            <input id="where-was-i-date" type="date" name="date" value="{{ $selectedDate->format('Y-m-d') }}"
              max="{{ now()->format('Y-m-d') }}"
              class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-200">
          </div>

          <button type="submit"
            class="w-full rounded-2xl bg-slate-900 px-6 py-3 text-sm font-semibold text-white hover:bg-slate-800">
            Search
          </button>
        </form>

        @if ($latestKnownDate)
          <div class="mt-6 rounded-2xl bg-slate-50 px-4 py-3 text-sm text-slate-500">
            Latest calculated stay date: <span class="font-semibold text-slate-700">{{ $latestKnownDate->format('d M Y') }}</span>
          </div>
        @endif
      </aside>

      <div>
        @if ($stay)
        <article class="overflow-hidden rounded-[2rem] border border-slate-200 bg-white shadow-sm">
          <div class="bg-gradient-to-r from-slate-50 via-sky-50 to-emerald-50 p-5 sm:p-8">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-start lg:justify-between">
              <div>
                <div class="flex items-center gap-3">
                  <span class="text-4xl">{{ $locationIcon }}</span>
                  <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.22em] text-slate-400">Calculated Stay</p>
                    <h3 class="text-3xl font-bold text-slate-900 sm:text-4xl">{{ $stay['location_name'] }}</h3>
                  </div>
                </div>

                <p class="mt-5 text-base text-slate-600">You were staying here on:</p>
                <p class="mt-1 text-xl font-semibold text-slate-800 sm:text-2xl">{{ $selectedDate->format('d F Y') }}</p>
              </div>

              <div class="flex flex-wrap gap-3 lg:justify-end">
                <span
                  class="inline-flex items-center rounded-full px-4 py-2 text-sm font-semibold ring-1 {{ $badgeClasses }}">
                  {{ $stay['category'] ?: 'Stay' }}
                </span>
                <span
                  class="inline-flex items-center rounded-full bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700">
                  Day {{ $stay['days_into_stay'] }} of {{ $stay['total_days'] }}
                </span>
                @if ($stay['is_ongoing'])
                  <span
                    class="inline-flex items-center rounded-full bg-amber-100 px-4 py-2 text-sm font-semibold text-amber-700">
                    Ongoing
                  </span>
                @endif
              </div>
            </div>
          </div>

          <div class="grid gap-4 p-5 sm:p-8 md:grid-cols-2">
            <div class="rounded-3xl bg-slate-50 p-5">
              <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-400">Stay Duration</p>
              <p class="mt-3 text-lg font-semibold text-slate-800">
                {{ $stay['start_date']->format('d M Y') }} → {{ $stay['end_date']->format('d M Y') }}
              </p>
              <p class="mt-2 text-sm text-slate-500">
                {{ $stay['total_days'] }} day{{ $stay['total_days'] === 1 ? '' : 's' }}
              </p>
            </div>

            <div class="rounded-3xl bg-slate-50 p-5">
              <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-400">Memory Marker</p>
              <p class="mt-3 text-lg font-semibold text-slate-800">
                Day {{ $stay['days_into_stay'] }} of {{ $stay['total_days'] }} at {{ $stay['location_name'] }}
              </p>
              <p class="mt-2 text-sm text-slate-500">Your selected date falls within this calculated stay window.</p>
            </div>

            <div class="rounded-3xl border border-slate-200 p-5">
              <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-400">Previous Journey</p>
              <p class="mt-3 text-lg font-semibold text-slate-800">{{ $stay['previous_journey']['route_label'] }}</p>
              <p class="mt-2 text-sm text-slate-500">{{ $stay['previous_journey']['travel_date']->format('d M Y') }}</p>
            </div>

            <div class="rounded-3xl border border-slate-200 p-5">
              @php
                $nextJourneyIsUpcoming = $stay['next_journey']
                    && $stay['next_journey']['travel_date']->copy()->startOfDay()->gt(now()->startOfDay());
              @endphp
              <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-400">
                {{ $nextJourneyIsUpcoming ? 'Upcoming Journey' : 'Next Journey' }}
              </p>
              @if ($stay['next_journey'])
                <p class="mt-3 text-lg font-semibold text-slate-800">{{ $stay['next_journey']['route_label'] }}</p>
                <p class="mt-2 text-sm text-slate-500">{{ $stay['next_journey']['travel_date']->format('d M Y') }}</p>
                @if ($nextJourneyIsUpcoming)
                  <span class="mt-3 inline-flex rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-amber-700">
                    Planned
                  </span>
                @endif
              @else
                <p class="mt-3 text-sm text-slate-500">No next journey recorded yet.</p>
              @endif
            </div>

            @if ($stay['reason'])
              <div class="rounded-3xl bg-amber-50 p-5 md:col-span-2">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-amber-500">Reason</p>
                <p class="mt-3 text-base text-slate-700">{{ $stay['reason'] }}</p>
              </div>
            @endif
          </div>
        </article>
        @else
        <div class="rounded-[2rem] border border-dashed border-slate-300 bg-slate-50 p-8 text-center shadow-sm sm:p-10">
          <p class="text-4xl">🗺️</p>
          <h3 class="mt-4 text-2xl font-bold text-slate-800">No stay information found for this date.</h3>
          <p class="mt-3 text-sm text-slate-500">
            Try a date that falls within your recorded journey timeline.
          </p>
        </div>
        @endif
      </div>
    </div>
  </div>
@endsection
