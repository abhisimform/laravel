@extends('admin.layouts.app')

@section('title', 'Journey Analytics | MyBlog')

@section('content')
  @include('admin.journeys.partials.insights-nav')

  <div class="mb-6">
    <h2 class="text-2xl font-bold text-slate-700">Journey Analytics</h2>
    <p class="mt-1 text-sm text-slate-500">Location, expense, and time-based statistics derived from journey records.</p>
  </div>

  <div class="grid gap-6 xl:grid-cols-2">
    <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
      <h3 class="text-lg font-bold text-slate-800">Home Statistics</h3>

      <div class="mt-4 grid gap-4 md:grid-cols-2">
        <div class="rounded-2xl bg-slate-50 p-4">
          <p class="text-sm text-slate-500">Total Home Stays</p>
          <p class="mt-2 text-2xl font-bold text-slate-800">{{ $homeStats['total_home_stays'] }}</p>
        </div>

        <div class="rounded-2xl bg-slate-50 p-4">
          <p class="text-sm text-slate-500">Average Home Stay</p>
          <p class="mt-2 text-2xl font-bold text-slate-800">{{ $homeStats['average_home_stay'] }}</p>
        </div>

        <div class="rounded-2xl bg-slate-50 p-4">
          <p class="text-sm text-slate-500">Longest Home Stay</p>
          <p class="mt-2 text-lg font-bold text-slate-800">
            {{ $homeStats['longest_home_stay']['total_days'] ?? 0 }} days
          </p>
        </div>

        <div class="rounded-2xl bg-slate-50 p-4">
          <p class="text-sm text-slate-500">Shortest Home Stay</p>
          <p class="mt-2 text-lg font-bold text-slate-800">
            {{ $homeStats['shortest_home_stay']['total_days'] ?? 0 }} days
          </p>
        </div>
      </div>
    </section>

    <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
      <h3 class="text-lg font-bold text-slate-800">Expense Statistics</h3>

      <div class="mt-4 grid gap-4 md:grid-cols-2">
        <div class="rounded-2xl bg-slate-50 p-4">
          <p class="text-sm text-slate-500">Total Expense</p>
          <p class="mt-2 text-2xl font-bold text-slate-800">₹{{ number_format($expenseStats['total_expense'], 2) }}</p>
        </div>

        <div class="rounded-2xl bg-slate-50 p-4">
          <p class="text-sm text-slate-500">Average Trip Expense</p>
          <p class="mt-2 text-2xl font-bold text-slate-800">₹{{ number_format($expenseStats['average_trip_expense'], 2) }}</p>
        </div>

        <div class="rounded-2xl bg-slate-50 p-4 md:col-span-2">
          <p class="text-sm text-slate-500">Highest Expense Route</p>
          <p class="mt-2 text-lg font-bold text-slate-800">{{ $expenseStats['highest_expense']['route_label'] ?? 'Not available' }}</p>
        </div>
      </div>
    </section>
  </div>

  <div class="mt-8 grid gap-6 xl:grid-cols-2">
    <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
      <h3 class="text-lg font-bold text-slate-800">Monthly Overview</h3>

      <div class="mt-4 space-y-3">
        @forelse ($monthlyStats['monthly_trip_counts'] as $index => $month)
          <div class="flex flex-col gap-3 rounded-2xl bg-slate-50 p-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
              <p class="font-semibold text-slate-800">{{ $month['label'] }}</p>
              <p class="text-sm text-slate-500">{{ $month['value'] }} trips</p>
            </div>

            <p class="text-sm font-semibold text-slate-700">
              ₹{{ number_format($monthlyStats['monthly_expense_totals'][$index]['value'] ?? 0, 2) }}
            </p>
          </div>
        @empty
          <p class="rounded-2xl bg-slate-50 p-4 text-sm text-slate-500">No monthly data available yet.</p>
        @endforelse
      </div>
    </section>

    <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
      <h3 class="text-lg font-bold text-slate-800">Yearly Overview</h3>

      <div class="mt-4 space-y-3">
        @forelse ($monthlyStats['yearly_trip_counts'] as $index => $year)
          <div class="flex flex-col gap-3 rounded-2xl bg-slate-50 p-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
              <p class="font-semibold text-slate-800">{{ $year['label'] }}</p>
              <p class="text-sm text-slate-500">{{ $year['value'] }} trips</p>
            </div>

            <p class="text-sm font-semibold text-slate-700">
              ₹{{ number_format($monthlyStats['yearly_expense_totals'][$index]['value'] ?? 0, 2) }}
            </p>
          </div>
        @empty
          <p class="rounded-2xl bg-slate-50 p-4 text-sm text-slate-500">No yearly data available yet.</p>
        @endforelse
      </div>
    </section>
  </div>

  <section class="mt-8 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
    <div class="mb-4 flex items-center justify-between">
      <h3 class="text-lg font-bold text-slate-800">Location Statistics</h3>
      <p class="text-sm text-slate-500">Sorted by total stay days</p>
    </div>

    <div class="space-y-4">
      @forelse ($locationStats as $location)
        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
          <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
            <div>
              <h4 class="text-lg font-bold text-slate-800">{{ $location['location_name'] }}</h4>
              <p class="mt-1 text-sm text-slate-500">{{ $location['category'] }}</p>
            </div>

            <div class="flex flex-wrap gap-2 text-sm">
              <span class="rounded-full bg-white px-3 py-1 text-slate-700">{{ $location['visit_count'] }} visits</span>
              <span class="rounded-full bg-white px-3 py-1 text-slate-700">{{ $location['total_stay_days'] }} days</span>
              <span class="rounded-full bg-white px-3 py-1 text-slate-700">Avg {{ $location['average_stay_duration'] }} days</span>
              <span class="rounded-full bg-white px-3 py-1 text-slate-700">Longest {{ $location['longest_stay_duration'] }} days</span>
            </div>
          </div>

          <div class="mt-4 grid gap-4 md:grid-cols-2">
            <div class="rounded-2xl bg-white p-4">
              <p class="text-sm text-slate-500">Last Visited Date</p>
              <p class="mt-1 font-semibold text-slate-800">
                {{ $location['last_visited_date'] ? $location['last_visited_date']->format('d M Y') : 'Not available' }}
              </p>
            </div>

            <div class="rounded-2xl bg-white p-4">
              <p class="text-sm text-slate-500">Most Expensive Route Involving This Location</p>
              <p class="mt-1 font-semibold text-slate-800">
                {{ $location['most_expensive_route']['route_label'] ?? 'Not available' }}
              </p>
            </div>
          </div>
        </div>
      @empty
        <p class="rounded-2xl bg-slate-50 p-4 text-sm text-slate-500">No location statistics available yet.</p>
      @endforelse
    </div>
  </section>
@endsection
