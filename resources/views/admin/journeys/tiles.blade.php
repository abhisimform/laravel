@extends('admin.layouts.app')

@section('title', 'Journey Tiles | MyBlog')

@section('content')
  @include('admin.journeys.partials.insights-nav')

  <div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
    <div>
      <h2 class="text-2xl font-bold text-slate-700">Stay Tiles</h2>
      <p class="mt-1 text-sm text-slate-500">A day-by-day view of where you stayed, calculated from journey records.</p>
    </div>

    <div class="flex flex-wrap gap-2">
      @foreach ($availableYears as $year)
        <a href="{{ route('admin.journeys.tiles', ['year' => $year]) }}"
          class="rounded-lg px-4 py-2 text-sm font-semibold {{ $selectedYear === $year ? 'bg-slate-900 text-white' : 'border border-slate-300 text-slate-700 hover:bg-slate-100' }}">
          {{ $year }}
        </a>
      @endforeach
    </div>
  </div>

  <div class="mb-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
    <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
      <p class="text-sm text-slate-500">Tracked Days</p>
      <p class="mt-2 text-2xl font-bold text-slate-800">{{ $tileData['summary']['tracked_days'] }}</p>
    </div>

    <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
      <p class="text-sm text-slate-500">Home Days</p>
      <p class="mt-2 text-2xl font-bold text-slate-800">{{ $tileData['summary']['home_days'] }}</p>
    </div>

    <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
      <p class="text-sm text-slate-500">Outside Days</p>
      <p class="mt-2 text-2xl font-bold text-slate-800">{{ $tileData['summary']['outside_days'] }}</p>
    </div>

    <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
      <p class="text-sm text-slate-500">Locations</p>
      <p class="mt-2 text-2xl font-bold text-slate-800">{{ $tileData['summary']['locations_count'] }}</p>
    </div>

    <div class="rounded-lg border border-amber-200 bg-amber-50 p-4">
      <p class="text-sm text-amber-700">Upcoming Trips</p>
      <p class="mt-2 text-2xl font-bold text-slate-800">{{ $tileData['summary']['upcoming_journeys'] }}</p>
    </div>
  </div>

  <section class="overflow-x-auto rounded-lg border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
    <div class="min-w-[760px] sm:min-w-[900px]">
      <div class="relative mb-3 ml-10 h-5">
        @foreach ($tileData['month_labels'] as $month)
          <span class="absolute text-xs font-medium text-slate-500" style="left: {{ $month['week_index'] * 18 }}px;">
            {{ $month['label'] }}
          </span>
        @endforeach
      </div>

      <div class="flex gap-3">
        <div class="grid grid-rows-7 gap-[5px] pt-0 text-xs text-slate-400">
          <span class="h-[13px]">Mon</span>
          <span class="h-[13px]">Tue</span>
          <span class="h-[13px]">Wed</span>
          <span class="h-[13px]">Thu</span>
          <span class="h-[13px]">Fri</span>
          <span class="h-[13px]">Sat</span>
          <span class="h-[13px]">Sun</span>
        </div>

        <div class="flex gap-[5px]">
          @foreach ($tileData['weeks'] as $week)
            <div class="grid grid-rows-7 gap-[5px]">
              @foreach ($week as $tile)
                <div class="group relative h-[13px] w-[13px]">
                  @if ($tile['is_current_year'])
                    @php
                      $tileBorderClass = match (true) {
                          $tile['has_planned_journey'] && $tile['has_stay'] => 'border-amber-400 ring-2 ring-amber-300',
                          $tile['has_planned_journey'] => 'border-amber-500 border-dashed shadow-sm',
                          $tile['has_stay'] => 'border-white/80 shadow-sm',
                          default => 'border-slate-200',
                      };
                    @endphp
                    <div data-tile-tooltip="true" data-day-label="{{ $tile['day_label'] }}"
                      data-location-name="{{ $tile['has_stay'] ? $tile['location_name'] : '' }}"
                      data-category="{{ $tile['has_stay'] ? $tile['category'] : $tile['tooltip'] }}"
                      data-has-stay="{{ $tile['has_stay'] ? '1' : '0' }}"
                      data-has-planned-journey="{{ $tile['has_planned_journey'] ? '1' : '0' }}"
                      data-planned-journey-count="{{ $tile['planned_journey_count'] }}"
                      data-planned-journey-label="{{ $tile['planned_journey_label'] }}"
                      class="h-[13px] w-[13px] rounded-[3px] border {{ $tileBorderClass }}"
                      style="background-color: {{ $tile['color_hex'] }};">
                    </div>
                    @if ($tile['has_planned_journey'])
                      <span
                        class="pointer-events-none absolute -right-[2px] -top-[2px] h-[5px] w-[5px] rounded-full bg-amber-500 ring-1 ring-white"></span>
                    @endif
                  @endif
                </div>
              @endforeach
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </section>

  <div class="mt-6 rounded-lg border border-slate-200 bg-slate-50 p-5">
    <h3 class="text-lg font-bold text-slate-800">Location Colors</h3>

    <div class="mt-4 flex flex-wrap gap-3">
      @forelse ($tileData['legend'] as $location)
        <div class="flex items-center gap-2 rounded-lg bg-white px-3 py-2 text-sm text-slate-700">
          <span class="h-3 w-3 rounded-[3px]" style="background-color: {{ $location['color_hex'] }};"></span>
          <span class="font-semibold">{{ $location['location_name'] }}</span>
          <span class="text-slate-400">{{ $location['category'] }}</span>
        </div>
      @empty
        <p class="text-sm text-slate-500">No location stay data available for {{ $selectedYear }}.</p>
      @endforelse

      <div class="flex items-center gap-2 rounded-lg bg-white px-3 py-2 text-sm text-slate-700">
        <span class="h-3 w-3 rounded-[3px] bg-slate-100 ring-1 ring-slate-200"></span>
        <span class="font-semibold">No calculated stay</span>
      </div>

      <div class="flex items-center gap-2 rounded-lg bg-white px-3 py-2 text-sm text-slate-700">
        <span class="relative h-3 w-3 rounded-[3px] border border-dashed border-amber-500 bg-amber-50">
          <span
            class="absolute -right-[2px] -top-[2px] h-[5px] w-[5px] rounded-full bg-amber-500 ring-1 ring-white"></span>
        </span>
        <span class="font-semibold">Upcoming journey</span>
      </div>
    </div>
  </div>

  <div id="stay-tile-tooltip"
    class="pointer-events-none fixed z-[99999] hidden w-56 rounded-lg bg-slate-900 px-3 py-2 text-xs leading-5 text-white shadow-xl">
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const tooltip = document.getElementById('stay-tile-tooltip');
      const tiles = document.querySelectorAll('[data-tile-tooltip="true"]');

      if (!tooltip || !tiles.length) {
        return;
      }

      function positionTooltip(tile) {
        const rect = tile.getBoundingClientRect();
        const tooltipRect = tooltip.getBoundingClientRect();
        const margin = 10;

        let left = rect.left + (rect.width / 2) - (tooltipRect.width / 2);
        let top = rect.top - tooltipRect.height - margin;

        left = Math.max(margin, Math.min(left, window.innerWidth - tooltipRect.width - margin));

        if (top < margin) {
          top = rect.bottom + margin;
        }

        tooltip.style.left = `${left}px`;
        tooltip.style.top = `${top}px`;
      }

      function showTooltip(tile) {
        const hasStay = tile.dataset.hasStay === '1';
        const hasPlannedJourney = tile.dataset.hasPlannedJourney === '1';
        const plannedJourneyCount = Number(tile.dataset.plannedJourneyCount || 0);

        tooltip.replaceChildren();

        const dateLine = document.createElement('p');
        dateLine.className = 'font-semibold';
        dateLine.textContent = tile.dataset.dayLabel;
        tooltip.appendChild(dateLine);

        if (hasStay) {
          const locationLine = document.createElement('p');
          locationLine.textContent = `Stayed at ${tile.dataset.locationName}`;
          tooltip.appendChild(locationLine);
        }

        if (hasPlannedJourney) {
          const plannedLine = document.createElement('p');
          plannedLine.className = 'text-amber-200';
          plannedLine.textContent = plannedJourneyCount > 1 ?
            `${plannedJourneyCount} planned journeys: ${tile.dataset.plannedJourneyLabel}` :
            `Planned journey: ${tile.dataset.plannedJourneyLabel}`;
          tooltip.appendChild(plannedLine);
        }

        const categoryLine = document.createElement('p');
        categoryLine.className = 'text-slate-300';
        categoryLine.textContent = tile.dataset.category;
        tooltip.appendChild(categoryLine);

        tooltip.classList.remove('hidden');
        positionTooltip(tile);
      }

      function hideTooltip() {
        tooltip.classList.add('hidden');
      }

      tiles.forEach(function(tile) {
        tile.addEventListener('mouseenter', function() {
          showTooltip(tile);
        });

        tile.addEventListener('mousemove', function() {
          positionTooltip(tile);
        });

        tile.addEventListener('mouseleave', hideTooltip);
      });
    });
  </script>
@endsection
