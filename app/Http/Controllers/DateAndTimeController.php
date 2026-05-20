<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DateAndTimeController extends Controller
{
    public function __invoke(Request $request)
    {
        $now = now();

        dd([
            // Basic
            'date' => $now->toDateString(),
            'time' => $now->toTimeString(),
            'datetime' => $now->toDateTimeString(),
            'timestamp' => $now->timestamp,

            // Formatted
            'formatted' => $now->format('d-m-Y h:i:s A'),
            'day_name' => $now->format('l'),
            'month_name' => $now->format('F'),
            'year' => $now->year,
            'month' => $now->month,
            'day' => $now->day,
            'hour' => $now->hour,
            'minute' => $now->minute,
            'second' => $now->second,

            // Timezone
            'timezone' => $now->timezoneName,
            'utc' => $now->utc(),

            // Carbon Helpers
            'age' => $now->age,
            'quarter' => $now->quarter,
            'week' => $now->week,
            'day_of_week' => $now->dayOfWeek,
            'day_of_year' => $now->dayOfYear,
            'days_in_month' => $now->daysInMonth,

            // Boolean Checks
            'is_today' => $now->isToday(),
            'is_weekday' => $now->isWeekday(),
            'is_weekend' => $now->isWeekend(),
            'is_future' => $now->isFuture(),
            'is_past' => $now->isPast(),

            // Different Formats
            'to_array' => $now->toArray(),
            'to_json' => $now->toJson(),
            'to_iso8601' => $now->toIso8601String(),
            'to_rfc822' => $now->toRfc822String(),
            'to_cookie' => $now->toCookieString(),

            // Human Readable
            'diff_for_humans' => $now->subDays(2)->diffForHumans(),
        ]);
    }
}