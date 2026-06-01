@extends('admin.layouts.app')

@section('title', 'Journey Dashboard | MyBlog')

@section('content')
  @include('admin.journeys.partials.insights-nav')

  <div class="mb-6">
    <h2 class="text-2xl font-bold text-slate-700">Journey Dashboard</h2>
    <p class="mt-1 text-sm text-slate-500">Derived travel metrics calculated directly from recorded journeys.</p>
  </div>

  <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
      <p class="text-sm text-slate-500">Total Trips</p>
      <p class="mt-2 text-3xl font-bold text-slate-800">{{ $dashboardStats['total_journeys'] }}</p>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
      <p class="text-sm text-slate-500">Total Expense</p>
      <p class="mt-2 text-3xl font-bold text-slate-800">₹{{ number_format($dashboardStats['total_expense'], 2) }}</p>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
      <p class="text-sm text-slate-500">Days At Home</p>
      <p class="mt-2 text-3xl font-bold text-slate-800">{{ $dashboardStats['total_home_days'] }}</p>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
      <p class="text-sm text-slate-500">Days Outside Home</p>
      <p class="mt-2 text-3xl font-bold text-slate-800">{{ $dashboardStats['total_days_outside_home'] }}</p>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
      <p class="text-sm text-slate-500">Most Visited Place</p>
      <p class="mt-2 text-xl font-bold text-slate-800">
        {{ $dashboardStats['most_visited_location']['location_name'] ?? 'Not enough data' }}
      </p>
      <p class="mt-1 text-sm text-slate-500">
        {{ $dashboardStats['most_visited_location']['visit_count'] ?? 0 }} visit stays
      </p>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
      <p class="text-sm text-slate-500">Most Stayed Place</p>
      <p class="mt-2 text-xl font-bold text-slate-800">
        {{ $dashboardStats['most_stayed_location']['location_name'] ?? 'Not enough data' }}
      </p>
      <p class="mt-1 text-sm text-slate-500">
        {{ $dashboardStats['most_stayed_location']['total_stay_days'] ?? 0 }} total days
      </p>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
      <p class="text-sm text-slate-500">Avg Trip Cost</p>
      <p class="mt-2 text-xl font-bold text-slate-800">₹{{ number_format($dashboardStats['average_trip_expense'], 2) }}</p>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
      <p class="text-sm text-slate-500">Home Visits</p>
      <p class="mt-2 text-xl font-bold text-slate-800">{{ $dashboardStats['total_home_visits'] }}</p>
    </div>
  </div>

  <div class="mt-8 grid gap-6 xl:grid-cols-3">
    <section class="rounded-3xl border border-amber-200 bg-amber-50/40 p-6 shadow-sm">
      <div class="mb-4 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <h3 class="text-lg font-bold text-slate-800">Upcoming Journeys</h3>
        <a href="{{ route('admin.journeys.index', ['date_from' => now()->addDay()->format('Y-m-d'), 'sort' => 'oldest']) }}" class="text-sm font-semibold text-amber-700 hover:text-amber-900">View all</a>
      </div>

      <div class="space-y-4">
        @forelse ($upcomingJourneys as $journey)
          <div class="rounded-2xl bg-white p-4">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
              <div>
                <p class="font-semibold text-slate-800">{{ $journey->route_label }}</p>
                <p class="mt-1 text-sm text-slate-500">{{ $journey->travel_date->format('d M Y') }}</p>
              </div>

              <span class="rounded-full bg-amber-100 px-3 py-1 text-sm font-semibold text-amber-700">
                Planned
              </span>
            </div>
          </div>
        @empty
          <p class="rounded-2xl bg-white p-4 text-sm text-slate-500">No upcoming journeys planned.</p>
        @endforelse
      </div>
    </section>

    <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
      <div class="mb-4 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <h3 class="text-lg font-bold text-slate-800">Recent Journeys</h3>
        <a href="{{ route('admin.journeys.index') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900">View all</a>
      </div>

      <div class="space-y-4">
        @forelse ($recentJourneys as $journey)
          <div class="rounded-2xl bg-slate-50 p-4">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
              <div>
                <p class="font-semibold text-slate-800">{{ $journey->route_label }}</p>
                <p class="mt-1 text-sm text-slate-500">{{ $journey->travel_date->format('d M Y') }}</p>
              </div>

              <span class="rounded-full bg-white px-3 py-1 text-sm text-slate-600">
                {{ $journey->amount !== null ? '₹' . number_format((float) $journey->amount, 2) : 'No amount' }}
              </span>
            </div>
          </div>
        @empty
          <p class="rounded-2xl bg-slate-50 p-4 text-sm text-slate-500">No journeys recorded yet.</p>
        @endforelse
      </div>
    </section>

    <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
      <div class="mb-4 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <h3 class="text-lg font-bold text-slate-800">Recent Stays</h3>
        <a href="{{ route('admin.journeys.stays') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900">View timeline</a>
      </div>

      <div class="space-y-4">
        @forelse ($recentStays as $stay)
          <div class="rounded-2xl bg-slate-50 p-4">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
              <div>
                <p class="font-semibold text-slate-800">Stayed at {{ $stay['location_name'] }}</p>
                <p class="mt-1 text-sm text-slate-500">
                  {{ $stay['start_date']->format('d M Y') }} to {{ $stay['end_date']->format('d M Y') }}
                </p>
              </div>

              <span class="rounded-full bg-white px-3 py-1 text-sm text-slate-600">
                {{ $stay['total_days'] }} days
              </span>
            </div>
          </div>
        @empty
          <p class="rounded-2xl bg-slate-50 p-4 text-sm text-slate-500">No stay periods can be derived yet.</p>
        @endforelse
      </div>
    </section>
  </div>

  <div class="mt-8 grid gap-6 xl:grid-cols-3">
    <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm xl:col-span-2">
      <h3 class="text-lg font-bold text-slate-800">Stay Highlights</h3>

      <div class="mt-4 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        <div class="rounded-2xl bg-slate-50 p-4">
          <p class="text-sm text-slate-500">Longest Stay</p>
          <p class="mt-2 text-lg font-bold text-slate-800">
            {{ $dashboardStats['longest_stay']['location_name'] ?? 'Not available' }}
          </p>
          <p class="mt-1 text-sm text-slate-500">
            {{ $dashboardStats['longest_stay']['total_days'] ?? 0 }} days
          </p>
        </div>

        <div class="rounded-2xl bg-slate-50 p-4">
          <p class="text-sm text-slate-500">Shortest Stay</p>
          <p class="mt-2 text-lg font-bold text-slate-800">
            {{ $dashboardStats['shortest_stay']['location_name'] ?? 'Not available' }}
          </p>
          <p class="mt-1 text-sm text-slate-500">
            {{ $dashboardStats['shortest_stay']['total_days'] ?? 0 }} days
          </p>
        </div>

        <div class="rounded-2xl bg-slate-50 p-4">
          <p class="text-sm text-slate-500">Average Stay</p>
          <p class="mt-2 text-lg font-bold text-slate-800">{{ $dashboardStats['average_stay_duration'] }}</p>
          <p class="mt-1 text-sm text-slate-500">days per stay period</p>
        </div>
      </div>
    </section>

    <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
      <h3 class="text-lg font-bold text-slate-800">Expense Summary</h3>

      <div class="mt-4 space-y-4 text-sm text-slate-600">
        <div class="rounded-2xl bg-slate-50 p-4">
          <p class="text-slate-500">Highest Expense Trip</p>
          <p class="mt-1 font-semibold text-slate-800">
            {{ $expenseStats['highest_expense']['route_label'] ?? 'Not available' }}
          </p>
          <p class="mt-1">
            {{ isset($expenseStats['highest_expense']['amount']) ? '₹' . number_format($expenseStats['highest_expense']['amount'], 2) : 'No amount' }}
          </p>
        </div>

        <div class="rounded-2xl bg-slate-50 p-4">
          <p class="text-slate-500">Lowest Expense Trip</p>
          <p class="mt-1 font-semibold text-slate-800">
            {{ $expenseStats['lowest_expense']['route_label'] ?? 'Not available' }}
          </p>
          <p class="mt-1">
            {{ isset($expenseStats['lowest_expense']['amount']) ? '₹' . number_format($expenseStats['lowest_expense']['amount'], 2) : 'No amount' }}
          </p>
        </div>
      </div>
    </section>
  </div>
@endsection
