<?php

namespace Tests\Unit;

use App\Models\Journey;
use App\Models\Location;
use App\Services\JourneyService;
use Carbon\Carbon;
use Tests\TestCase;

class JourneyServiceTest extends TestCase
{
    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_future_journeys_do_not_move_live_stay_timeline_past_today(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-06-01 10:00:00'));

        $home = $this->location(1, 'Home', 'home', true);
        $pg = $this->location(2, 'PG', 'pg', false);

        $journeys = collect([
            $this->journey(1, '2026-05-20', $home, $pg),
            $this->journey(2, '2026-06-05', $pg, $home),
            $this->journey(3, '2026-06-08', $home, $pg),
        ]);

        $service = new JourneyService();
        $stays = $service->calculateStayTimeline($journeys);
        $whereWasI = $service->resolveStayForDate(null, $journeys, $stays);
        $recentJourneys = $service->getRecentJourneys($journeys);
        $upcomingJourneys = $service->getUpcomingJourneys($journeys);
        $availableYears = $service->getAvailableStayYears($stays, $journeys);
        $tileData = $service->calculateStayTiles($stays, 2026, $journeys);
        $juneFiveTile = $tileData['tiles']->firstWhere('date_key', '2026-06-05');

        $this->assertSame('2026-06-01', $stays->max('end_date')->format('Y-m-d'));
        $this->assertSame('2026-06-01', $whereWasI['selected_date']->format('Y-m-d'));
        $this->assertSame('PG', $whereWasI['stay']['location_name']);
        $this->assertSame('2026-06-05', $whereWasI['stay']['next_journey']['travel_date']->format('Y-m-d'));
        $this->assertTrue($whereWasI['stay']['is_ongoing']);
        $this->assertCount(1, $recentJourneys);
        $this->assertSame('2026-05-20', $recentJourneys->first()->travel_date->format('Y-m-d'));
        $this->assertCount(2, $upcomingJourneys);
        $this->assertSame('2026-06-05', $upcomingJourneys->first()->travel_date->format('Y-m-d'));
        $this->assertTrue($availableYears->contains(2026));
        $this->assertSame(2, $tileData['summary']['upcoming_journeys']);
        $this->assertFalse($juneFiveTile['has_stay']);
        $this->assertTrue($juneFiveTile['has_planned_journey']);
        $this->assertSame('PG -> Home', $juneFiveTile['planned_journey_label']);
        $this->assertNull($stays->first(
            fn(array $stay) => $stay['start_date']->isSameDay('2026-06-05')
        ));
    }

    public function test_available_years_include_future_only_plans_without_creating_stays(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-06-01 10:00:00'));

        $home = $this->location(1, 'Home', 'home', true);
        $pg = $this->location(2, 'PG', 'pg', false);

        $journeys = collect([
            $this->journey(1, '2027-01-10', $pg, $home),
        ]);

        $service = new JourneyService();
        $stays = $service->calculateStayTimeline($journeys);
        $tileData = $service->calculateStayTiles($stays, 2027, $journeys);
        $plannedTile = $tileData['tiles']->firstWhere('date_key', '2027-01-10');

        $this->assertTrue($stays->isEmpty());
        $this->assertTrue($service->getAvailableStayYears($stays, $journeys)->contains(2027));
        $this->assertSame(1, $tileData['summary']['upcoming_journeys']);
        $this->assertFalse($plannedTile['has_stay']);
        $this->assertTrue($plannedTile['has_planned_journey']);
    }

    private function location(int $id, string $name, string $category, bool $isHome): Location
    {
        $location = new Location([
            'name' => $name,
            'category' => $category,
            'is_home' => $isHome,
        ]);

        $location->id = $id;

        return $location;
    }

    private function journey(int $id, string $travelDate, Location $from, Location $to): Journey
    {
        $journey = new Journey([
            'travel_date' => $travelDate,
            'from_location_id' => $from->id,
            'to_location_id' => $to->id,
            'is_destination_day' => true,
        ]);

        $journey->id = $id;
        $journey->setRelation('fromLocation', $from);
        $journey->setRelation('toLocation', $to);

        return $journey;
    }
}
