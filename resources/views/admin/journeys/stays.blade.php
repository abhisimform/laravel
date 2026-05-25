@extends('admin.layouts.app')

@section('title', 'Stay Timeline | MyBlog')

@section('content')
  @include('admin.journeys.partials.insights-nav')

  <div class="mb-6">
    <h2 class="text-2xl font-bold text-slate-700">Stay Timeline</h2>
    <p class="mt-1 text-sm text-slate-500">Each stay is derived from the gap between one journey and the next.</p>
  </div>

  <div class="mb-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
      <p class="text-sm text-slate-500">Total Stay Periods</p>
      <p class="mt-2 text-3xl font-bold text-slate-800">{{ $stays->count() }}</p>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
      <p class="text-sm text-slate-500">Home Stays</p>
      <p class="mt-2 text-3xl font-bold text-slate-800">{{ $homeStats['total_home_stays'] }}</p>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
      <p class="text-sm text-slate-500">Total Home Days</p>
      <p class="mt-2 text-3xl font-bold text-slate-800">{{ $homeStats['total_home_days'] }}</p>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
      <p class="text-sm text-slate-500">Average Home Stay</p>
      <p class="mt-2 text-3xl font-bold text-slate-800">{{ $homeStats['average_home_stay'] }}</p>
    </div>
  </div>

  <div class="relative space-y-6 before:absolute before:left-4 before:top-2 before:h-[calc(100%-1rem)] before:w-px before:bg-slate-200 sm:before:left-6">
    @forelse ($stays as $stay)
      <div class="relative pl-10 sm:pl-16">
        <div class="absolute left-[10px] top-8 h-4 w-4 rounded-full border-4 border-white {{ $stay['is_home'] ? 'bg-emerald-600' : 'bg-slate-900' }} shadow sm:left-[18px]"></div>

        <article class="rounded-3xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
          <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
            <div>
              <p class="text-sm font-semibold uppercase tracking-[0.2em] text-slate-400">
                {{ $stay['category'] }}
              </p>

              <h3 class="mt-2 text-2xl font-bold text-slate-800">
                Stayed at {{ $stay['location_name'] }}
              </h3>

              <p class="mt-3 text-sm text-slate-600">
                {{ $stay['start_date']->format('d M Y') }} to {{ $stay['end_date']->format('d M Y') }}
              </p>
            </div>

            <div class="lg:text-right">
              <span class="rounded-full {{ $stay['is_home'] ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-700' }} px-4 py-2 text-sm font-semibold">
                {{ $stay['total_days'] }} day{{ $stay['total_days'] === 1 ? '' : 's' }}
              </span>

              @if ($stay['is_ongoing'])
                <p class="mt-3 text-sm text-amber-600">Ongoing stay up to today</p>
              @endif
            </div>
          </div>

          <div class="mt-5 grid gap-4 md:grid-cols-2">
            <div class="rounded-2xl bg-slate-50 p-4">
              <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Previous Journey</p>
              <p class="mt-2 font-semibold text-slate-800">{{ $stay['previous_journey']['route_label'] }}</p>
              <p class="mt-1 text-sm text-slate-500">{{ $stay['previous_journey']['travel_date']->format('d M Y') }}</p>
            </div>

            <div class="rounded-2xl bg-slate-50 p-4">
              <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Next Journey</p>
              @if ($stay['next_journey'])
                <p class="mt-2 font-semibold text-slate-800">{{ $stay['next_journey']['route_label'] }}</p>
                <p class="mt-1 text-sm text-slate-500">{{ $stay['next_journey']['travel_date']->format('d M Y') }}</p>
              @else
                <p class="mt-2 text-sm text-slate-500">No next journey recorded yet.</p>
              @endif
            </div>
          </div>
        </article>
      </div>
    @empty
      <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-8 text-center text-slate-500">
        No stay periods can be calculated yet. Add at least one completed travel sequence first.
      </div>
    @endforelse
  </div>
@endsection
