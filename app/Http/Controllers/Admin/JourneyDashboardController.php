<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\JourneyService;
use Illuminate\Http\Request;

class JourneyDashboardController extends Controller
{
    public function __construct(
        private JourneyService $journeyService
    ) {}

    public function dashboard()
    {
        [$journeys, $stays] = $this->getJourneyData();

        $dashboardStats = $this->journeyService->getDashboardStats($journeys, $stays);
        $expenseStats = $this->journeyService->calculateExpenseStatistics($journeys);
        $recentJourneys = $this->journeyService->getRecentJourneys($journeys, 5);
        $recentStays = $stays->reverse()->take(5)->values();
        $upcomingJourneys = $this->journeyService->getUpcomingJourneys($journeys, 5);

        return view('admin.journeys.dashboard', compact(
            'dashboardStats',
            'expenseStats',
            'recentJourneys',
            'recentStays',
            'upcomingJourneys'
        ));
    }

    public function stays()
    {
        [$journeys, $stays] = $this->getJourneyData();

        $homeStats = $this->journeyService->calculateHomeStatistics($journeys, $stays);

        return view('admin.journeys.stays', compact('stays', 'homeStats'));
    }

    public function analytics()
    {
        [$journeys, $stays] = $this->getJourneyData();

        $dashboardStats = $this->journeyService->getDashboardStats($journeys, $stays);
        $locationStats = $this->journeyService->calculateLocationStatistics($journeys, $stays);
        $homeStats = $this->journeyService->calculateHomeStatistics($journeys, $stays);
        $expenseStats = $this->journeyService->calculateExpenseStatistics($journeys);
        $monthlyStats = $this->journeyService->calculateMonthlyStatistics($journeys);

        return view('admin.journeys.analytics', compact(
            'dashboardStats',
            'locationStats',
            'homeStats',
            'expenseStats',
            'monthlyStats'
        ));
    }

    public function tiles(Request $request)
    {
        [$journeys, $stays] = $this->getJourneyData();

        $availableYears = $this->journeyService->getAvailableStayYears($stays, $journeys);
        $currentYear = (int) now()->format('Y');
        $defaultYear = $availableYears->contains($currentYear)
            ? $currentYear
            : $availableYears->first();
        $selectedYear = (int) $request->query('year', $defaultYear);

        if (! $availableYears->contains($selectedYear)) {
            $selectedYear = (int) $availableYears->first();
        }

        $tileData = $this->journeyService->calculateStayTiles($stays, $selectedYear, $journeys);

        return view('admin.journeys.tiles', compact(
            'availableYears',
            'selectedYear',
            'tileData'
        ));
    }

    public function whereWasI(Request $request)
    {
        [$journeys, $stays] = $this->getJourneyData();

        $validated = $request->validate([
            'date' => ['nullable', 'date'],
        ]);

        $whereWasI = $this->journeyService->resolveStayForDate(
            $validated['date'] ?? null,
            $journeys,
            $stays
        );

        return view('admin.journeys.where-was-i', [
            'selectedDate' => $whereWasI['selected_date'],
            'latestKnownDate' => $whereWasI['latest_known_date'],
            'stay' => $whereWasI['stay'],
        ]);
    }

    protected function getJourneyData(): array
    {
        $journeys = $this->journeyService->getOrderedJourneys();
        $stays = $this->journeyService->calculateStayTimeline($journeys);

        return [$journeys, $stays];
    }
}
