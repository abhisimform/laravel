<?php

namespace App\Services;

use App\Models\Journey;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

class JourneyService
{
    protected array $locationColors = [
        '#0ea5e9',
        '#f59e0b',
        '#f43f5e',
        '#8b5cf6',
        '#06b6d4',
        '#f97316',
        '#d946ef',
        '#84cc16',
        '#14b8a6',
        '#6366f1',
    ];

    public function getOrderedJourneys(): Collection
    {
        return Journey::query()
            ->with(['fromLocation', 'toLocation'])
            ->orderBy('travel_date')
            ->orderByRaw('CASE WHEN departure_time IS NULL THEN 1 ELSE 0 END')
            ->orderBy('departure_time')
            ->orderBy('id')
            ->get();
    }

    public function calculateStayTimeline(?Collection $journeys = null): Collection
    {
        $journeys = ($journeys ?? $this->getOrderedJourneys())->values();

        if ($journeys->isEmpty()) {
            return collect();
        }

        return $this->groupDailyOwnershipIntoStays(
            $this->calculateDailyLocationOwnership($journeys)
        );
    }

    public function getUpcomingJourneys(?Collection $journeys = null, ?int $limit = null): Collection
    {
        $journeys = $journeys ?? $this->getOrderedJourneys();
        $today = Carbon::today()->startOfDay();

        $upcomingJourneys = $journeys
            ->filter(fn(Journey $journey) => $journey->travel_date->copy()->startOfDay()->gt($today))
            ->sortBy([
                ['travel_date', 'asc'],
                ['departure_time', 'asc'],
                ['id', 'asc'],
            ])
            ->values();

        return $limit ? $upcomingJourneys->take($limit)->values() : $upcomingJourneys;
    }

    public function getRecentJourneys(?Collection $journeys = null, ?int $limit = null): Collection
    {
        $journeys = $journeys ?? $this->getOrderedJourneys();
        $today = Carbon::today()->startOfDay();

        $recentJourneys = $journeys
            ->filter(fn(Journey $journey) => $journey->travel_date->copy()->startOfDay()->lte($today))
            ->sortByDesc(fn(Journey $journey) => [
                $journey->travel_date->format('Y-m-d'),
                $journey->departure_time ?? '23:59:59',
                $journey->id,
            ])
            ->values();

        return $limit ? $recentJourneys->take($limit)->values() : $recentJourneys;
    }

    public function calculateDailyLocationOwnership(?Collection $journeys = null): Collection
    {
        $journeys = ($journeys ?? $this->getOrderedJourneys())->values();

        if ($journeys->isEmpty()) {
            return collect();
        }

        $today = Carbon::today()->startOfDay();
        $dailyOwnership = collect();

        $journeys->each(function (Journey $journey, int $index) use ($journeys, $dailyOwnership, $today) {
            $nextJourney = $journeys->get($index + 1);
            $journeyDate = $journey->travel_date->copy()->startOfDay();
            $movementDayLocation = $journey->is_destination_day
                ? $journey->toLocation
                : $journey->fromLocation;

            if ($journeyDate->gt($today)) {
                return;
            }

            if ($movementDayLocation) {
                $dailyOwnership->put(
                    $journeyDate->format('Y-m-d'),
                    $this->buildDailyOwnershipItem($journeyDate, $movementDayLocation, $journey, $nextJourney)
                );
            }

            $betweenStart = $journeyDate->copy()->addDay();
            $betweenEnd = $nextJourney
                ? $nextJourney->travel_date->copy()->subDay()->startOfDay()
                : Carbon::today()->startOfDay();

            if ($betweenEnd->gt($today)) {
                $betweenEnd = $today->copy();
            }

            if ($betweenStart->gt($betweenEnd) || ! $journey->toLocation) {
                return;
            }

            $cursor = $betweenStart->copy();

            while ($cursor->lte($betweenEnd)) {
                $dailyOwnership->put(
                    $cursor->format('Y-m-d'),
                    $this->buildDailyOwnershipItem($cursor, $journey->toLocation, $journey, $nextJourney)
                );

                $cursor->addDay();
            }
        });

        return $dailyOwnership
            ->sortKeys()
            ->values();
    }

    public function calculateLocationStatistics(?Collection $journeys = null, ?Collection $stays = null): Collection
    {
        $journeys = $journeys ?? $this->getOrderedJourneys();
        $stays = $stays ?? $this->calculateStayTimeline($journeys);

        return $stays
            ->groupBy('location_id')
            ->map(function (Collection $locationStays, int|string $locationId) use ($journeys) {
                $firstStay = $locationStays->first();
                $locationJourneys = $journeys->filter(function (Journey $journey) use ($locationId) {
                    return (int) $journey->from_location_id === (int) $locationId
                        || (int) $journey->to_location_id === (int) $locationId;
                })->values();

                $mostExpensiveJourney = $locationJourneys
                    ->filter(fn(Journey $journey) => $journey->amount !== null)
                    ->sortByDesc(fn(Journey $journey) => (float) $journey->amount)
                    ->first();

                $visitCount = $locationStays->count();
                $totalStayDays = $locationStays->sum('total_days');
                $lastVisitedDate = $locationStays->max('end_date');

                return [
                    'location' => $firstStay['location'],
                    'location_name' => $firstStay['location_name'],
                    'category' => $firstStay['category'],
                    'is_home' => $firstStay['is_home'],
                    'visit_count' => $visitCount,
                    'total_stay_days' => $totalStayDays,
                    'average_stay_duration' => $visitCount > 0 ? round($totalStayDays / $visitCount, 2) : 0,
                    'longest_stay_duration' => $locationStays->max('total_days') ?? 0,
                    'last_visited_date' => $lastVisitedDate ? $lastVisitedDate->copy() : null,
                    'most_expensive_route' => $mostExpensiveJourney
                        ? $this->formatJourneyReference($mostExpensiveJourney)
                        : null,
                ];
            })
            ->sortByDesc('total_stay_days')
            ->values();
    }

    public function calculateHomeStatistics(?Collection $journeys = null, ?Collection $stays = null): array
    {
        $stays = $stays ?? $this->calculateStayTimeline($journeys ?? $this->getOrderedJourneys());
        $homeStays = $stays->where('is_home', true)->values();

        return [
            'total_home_stays' => $homeStays->count(),
            'total_home_days' => $homeStays->sum('total_days'),
            'average_home_stay' => $homeStays->isNotEmpty()
                ? round($homeStays->avg('total_days'), 2)
                : 0,
            'longest_home_stay' => $homeStays->sortByDesc('total_days')->first(),
            'shortest_home_stay' => $homeStays->sortBy('total_days')->first(),
        ];
    }

    public function calculateExpenseStatistics(?Collection $journeys = null): array
    {
        $journeys = $journeys ?? $this->getOrderedJourneys();
        $expenseJourneys = $journeys
            ->filter(fn(Journey $journey) => $journey->amount !== null)
            ->values();

        return [
            'total_expense' => round($expenseJourneys->sum(fn(Journey $journey) => (float) $journey->amount), 2),
            'average_trip_expense' => $expenseJourneys->isNotEmpty()
                ? round($expenseJourneys->avg(fn(Journey $journey) => (float) $journey->amount), 2)
                : 0,
            'highest_expense' => $expenseJourneys->isNotEmpty()
                ? $this->formatJourneyReference($expenseJourneys->sortByDesc(fn(Journey $journey) => (float) $journey->amount)->first())
                : null,
            'lowest_expense' => $expenseJourneys->isNotEmpty()
                ? $this->formatJourneyReference($expenseJourneys->sortBy(fn(Journey $journey) => (float) $journey->amount)->first())
                : null,
        ];
    }

    public function calculateMonthlyStatistics(?Collection $journeys = null): array
    {
        $journeys = $journeys ?? $this->getOrderedJourneys();

        $monthly = $journeys
            ->groupBy(fn(Journey $journey) => $journey->travel_date->format('Y-m'))
            ->map(function (Collection $group, string $month) {
                return [
                    'period' => $month,
                    'label' => Carbon::createFromFormat('Y-m', $month)->format('M Y'),
                    'trip_count' => $group->count(),
                    'expense_total' => round($group->sum(fn(Journey $journey) => (float) ($journey->amount ?? 0)), 2),
                ];
            })
            ->values();

        $yearly = $journeys
            ->groupBy(fn(Journey $journey) => $journey->travel_date->format('Y'))
            ->map(function (Collection $group, string $year) {
                return [
                    'period' => $year,
                    'label' => $year,
                    'trip_count' => $group->count(),
                    'expense_total' => round($group->sum(fn(Journey $journey) => (float) ($journey->amount ?? 0)), 2),
                ];
            })
            ->values();

        return [
            'monthly_expense_totals' => $monthly->map(fn(array $item) => [
                'period' => $item['period'],
                'label' => $item['label'],
                'value' => $item['expense_total'],
            ]),
            'monthly_trip_counts' => $monthly->map(fn(array $item) => [
                'period' => $item['period'],
                'label' => $item['label'],
                'value' => $item['trip_count'],
            ]),
            'yearly_expense_totals' => $yearly->map(fn(array $item) => [
                'period' => $item['period'],
                'label' => $item['label'],
                'value' => $item['expense_total'],
            ]),
            'yearly_trip_counts' => $yearly->map(fn(array $item) => [
                'period' => $item['period'],
                'label' => $item['label'],
                'value' => $item['trip_count'],
            ]),
        ];
    }

    public function calculateDashboardMetrics(?Collection $journeys = null, ?Collection $stays = null): array
    {
        $journeys = $journeys ?? $this->getOrderedJourneys();
        $stays = $stays ?? $this->calculateStayTimeline($journeys);
        $expenseStatistics = $this->calculateExpenseStatistics($journeys);
        $homeStatistics = $this->calculateHomeStatistics($journeys, $stays);
        $locationStatistics = $this->calculateLocationStatistics($journeys, $stays);

        $longestStay = $stays->sortByDesc('total_days')->first();
        $shortestStay = $stays->sortBy('total_days')->first();
        $mostVisitedLocation = $locationStatistics->sortByDesc('visit_count')->first();
        $mostStayedLocation = $locationStatistics->sortByDesc('total_stay_days')->first();

        return [
            'total_journeys' => $journeys->count(),
            'total_expense' => $expenseStatistics['total_expense'],
            'average_trip_expense' => $expenseStatistics['average_trip_expense'],
            'highest_expense' => $expenseStatistics['highest_expense'],
            'lowest_expense' => $expenseStatistics['lowest_expense'],
            'total_home_visits' => $homeStatistics['total_home_stays'],
            'total_home_days' => $homeStatistics['total_home_days'],
            'total_days_outside_home' => $stays->where('is_home', false)->sum('total_days'),
            'longest_stay' => $longestStay,
            'shortest_stay' => $shortestStay,
            'average_stay_duration' => $stays->isNotEmpty() ? round($stays->avg('total_days'), 2) : 0,
            'most_visited_location' => $mostVisitedLocation,
            'most_stayed_location' => $mostStayedLocation,
        ];
    }

    public function getDashboardStats(?Collection $journeys = null, ?Collection $stays = null): array
    {
        return $this->calculateDashboardMetrics($journeys, $stays);
    }

    public function getAvailableStayYears(?Collection $stays = null, ?Collection $journeys = null): Collection
    {
        $stays = $stays ?? $this->calculateStayTimeline();
        $journeys = $journeys ?? $this->getOrderedJourneys();

        $stayYears = $stays
            ->flatMap(function (array $stay) {
                return range(
                    (int) $stay['start_date']->format('Y'),
                    (int) $stay['end_date']->format('Y')
                );
            });

        $journeyYears = $journeys
            ->map(fn(Journey $journey) => (int) $journey->travel_date->format('Y'));

        $years = $stayYears
            ->merge($journeyYears)
            ->unique()
            ->sortDesc()
            ->values();

        return $years->isNotEmpty()
            ? $years
            : collect([(int) Carbon::today()->format('Y')]);
    }

    public function calculateStayTiles(?Collection $stays = null, ?int $year = null, ?Collection $journeys = null): array
    {
        $stays = $stays ?? $this->calculateStayTimeline();
        $journeys = $journeys ?? $this->getOrderedJourneys();
        $year = $year ?: (int) Carbon::today()->format('Y');
        $yearStart = Carbon::create($year, 1, 1)->startOfDay();
        $yearEnd = Carbon::create($year, 12, 31)->startOfDay();
        $plannedJourneysByDate = $this->getUpcomingJourneys($journeys)
            ->filter(fn(Journey $journey) => (int) $journey->travel_date->format('Y') === $year)
            ->groupBy(fn(Journey $journey) => $journey->travel_date->format('Y-m-d'));

        $tiles = collect();
        $cursor = $yearStart->copy()->startOfWeek(Carbon::MONDAY);
        $calendarEnd = $yearEnd->copy()->endOfWeek(Carbon::SUNDAY);

        while ($cursor->lte($calendarEnd)) {
            $stay = $this->findStayForDate($stays, $cursor);
            $isCurrentYear = $cursor->year === $year;
            $plannedJourneys = $plannedJourneysByDate
                ->get($cursor->format('Y-m-d'), collect())
                ->map(fn(Journey $journey) => $this->formatJourneyReference($journey))
                ->values();

            $tiles->push([
                'date' => $cursor->copy(),
                'date_key' => $cursor->format('Y-m-d'),
                'day_label' => $cursor->format('D, d M Y'),
                'month_label' => $cursor->format('M'),
                'week_index' => (int) floor($yearStart->copy()->startOfWeek(Carbon::MONDAY)->diffInDays($cursor) / 7),
                'weekday_index' => $cursor->dayOfWeekIso - 1,
                'is_current_year' => $isCurrentYear,
                'has_stay' => $stay !== null,
                'has_planned_journey' => $plannedJourneys->isNotEmpty(),
                'planned_journeys' => $plannedJourneys,
                'planned_journey_count' => $plannedJourneys->count(),
                'planned_journey_label' => $plannedJourneys
                    ->pluck('route_label')
                    ->join(', '),
                'location_id' => $stay['location_id'] ?? null,
                'location_name' => $stay['location_name'] ?? null,
                'category' => $stay['category'] ?? null,
                'is_home' => $stay['is_home'] ?? false,
                'color_hex' => $stay
                    ? $this->locationColorHex($stay)
                    : ($plannedJourneys->isNotEmpty() ? '#fffbeb' : '#f1f5f9'),
                'tooltip' => $this->buildTileTooltip($cursor, $stay, $isCurrentYear),
            ]);

            $cursor->addDay();
        }

        return [
            'year' => $year,
            'tiles' => $tiles,
            'weeks' => $tiles->groupBy('week_index')->values(),
            'month_labels' => $this->buildMonthLabels($tiles, $year),
            'legend' => $this->buildTileLegend($stays, $year),
            'summary' => [
                'tracked_days' => $tiles->where('is_current_year', true)->where('has_stay', true)->count(),
                'home_days' => $tiles->where('is_current_year', true)->where('has_stay', true)->where('is_home', true)->count(),
                'outside_days' => $tiles->where('is_current_year', true)->where('has_stay', true)->where('is_home', false)->count(),
                'locations_count' => $tiles->where('is_current_year', true)->where('has_stay', true)->pluck('location_id')->filter()->unique()->count(),
                'upcoming_journeys' => $plannedJourneysByDate->flatten(1)->count(),
            ],
        ];
    }

    public function resolveStayForDate(
        CarbonInterface|string|null $selectedDate = null,
        ?Collection $journeys = null,
        ?Collection $stays = null
    ): array {
        $journeys = $journeys ?? $this->getOrderedJourneys();
        $stays = $stays ?? $this->calculateStayTimeline($journeys);
        $latestKnownDate = $stays->max('end_date');

        $resolvedDate = match (true) {
            $selectedDate instanceof CarbonInterface => Carbon::instance($selectedDate)->startOfDay(),
            is_string($selectedDate) && $selectedDate !== '' => Carbon::parse($selectedDate)->startOfDay(),
            default => Carbon::today()->startOfDay(),
        };

        $stay = $this->findStayForDate($stays, $resolvedDate);

        if (! $stay) {
            return [
                'selected_date' => $resolvedDate,
                'latest_known_date' => $latestKnownDate?->copy(),
                'stay' => null,
            ];
        }

        $daysIntoStay = $stay['start_date']->diffInDays($resolvedDate) + 1;
        $reason = $stay['previous_journey']['notes']
            ?? $stay['next_journey']['notes']
            ?? ($stay['location']->notes ?: null);

        return [
            'selected_date' => $resolvedDate,
            'latest_known_date' => $latestKnownDate?->copy(),
            'stay' => [
                ...$stay,
                'days_into_stay' => $daysIntoStay,
                'reason' => $reason,
            ],
        ];
    }

    protected function buildDailyOwnershipItem(Carbon $date, $location, Journey $previousJourney, ?Journey $nextJourney): array
    {
        return [
            'date' => $date->copy(),
            'date_key' => $date->format('Y-m-d'),
            'location' => $location,
            'location_name' => $location->name,
            'location_id' => $location->id,
            'category' => $location->category,
            'is_home' => $location->is_home,
            'previous_journey' => $this->formatJourneyReference($previousJourney),
            'next_journey' => $nextJourney ? $this->formatJourneyReference($nextJourney) : null,
            'is_ongoing' => $nextJourney === null
                || $nextJourney->travel_date->copy()->startOfDay()->gt(Carbon::today()->startOfDay()),
        ];
    }

    protected function groupDailyOwnershipIntoStays(Collection $dailyOwnership): Collection
    {
        if ($dailyOwnership->isEmpty()) {
            return collect();
        }

        $stays = collect();
        $currentStay = null;

        foreach ($dailyOwnership as $day) {
            if (
                $currentStay
                && $currentStay['location_id'] === $day['location_id']
                && $currentStay['end_date']->copy()->addDay()->isSameDay($day['date'])
            ) {
                $currentStay['end_date'] = $day['date']->copy();
                $currentStay['total_days']++;
                $currentStay['next_journey'] = $day['next_journey'];
                $currentStay['is_ongoing'] = $day['is_ongoing'];
                continue;
            }

            if ($currentStay) {
                $stays->push($currentStay);
            }

            $currentStay = [
                'location' => $day['location'],
                'location_name' => $day['location_name'],
                'location_id' => $day['location_id'],
                'category' => $day['category'],
                'is_home' => $day['is_home'],
                'start_date' => $day['date']->copy(),
                'end_date' => $day['date']->copy(),
                'total_days' => 1,
                'previous_journey' => $day['previous_journey'],
                'next_journey' => $day['next_journey'],
                'is_ongoing' => $day['is_ongoing'],
            ];
        }

        if ($currentStay) {
            $stays->push($currentStay);
        }

        return $stays->values();
    }

    protected function formatJourneyReference(Journey $journey): array
    {
        return [
            'id' => $journey->id,
            'travel_date' => $journey->travel_date->copy(),
            'route_label' => $journey->route_label,
            'from_location_name' => $journey->fromLocation?->name,
            'to_location_name' => $journey->toLocation?->name,
            'amount' => $journey->amount !== null ? (float) $journey->amount : null,
            'transport_type' => $journey->transport_type,
            'transport_class' => $journey->transport_class,
            'notes' => $journey->notes,
        ];
    }

    protected function findStayForDate(Collection $stays, Carbon $date): ?array
    {
        return $stays->first(function (array $stay) use ($date) {
            return $date->betweenIncluded($stay['start_date'], $stay['end_date']);
        });
    }

    protected function locationColorHex(array $stay): string
    {
        $savedColor = $stay['location']->tile_color ?? null;

        if ($savedColor && preg_match('/^#[0-9A-Fa-f]{6}$/', $savedColor)) {
            return strtolower($savedColor);
        }

        $index = ((int) $stay['location_id']) % count($this->locationColors);

        return $this->locationColors[$index];
    }

    protected function buildTileTooltip(Carbon $date, ?array $stay, bool $isCurrentYear): string
    {
        if (! $stay) {
            return $date->format('d M Y')
                . ($isCurrentYear ? ': no stay data calculated' : ': outside selected year');
        }

        return $date->format('d M Y')
            . ': stayed at '
            . $stay['location_name']
            . ' ('
            . $stay['category']
            . ')';
    }

    protected function buildMonthLabels(Collection $tiles, int $year): Collection
    {
        return $tiles
            ->filter(fn(array $tile) => $tile['is_current_year'] && $tile['date']->day === 1)
            ->map(fn(array $tile) => [
                'label' => $tile['month_label'],
                'week_index' => $tile['week_index'],
            ])
            ->values();
    }

    protected function buildTileLegend(Collection $stays, int $year): Collection
    {
        return $stays
            ->filter(function (array $stay) use ($year) {
                return $stay['start_date']->year <= $year && $stay['end_date']->year >= $year;
            })
            ->unique('location_id')
            ->map(fn(array $stay) => [
                'location_id' => $stay['location_id'],
                'location_name' => $stay['location_name'],
                'category' => $stay['category'],
                'is_home' => $stay['is_home'],
                'color_hex' => $this->locationColorHex($stay),
            ])
            ->sortBy('location_name')
            ->values();
    }
}
