# Journey Module Debug and Explanation Report

This report documents the Journey module flow across:

- `app/Http/Controllers/Admin/JourneyController.php`
- `app/Http/Controllers/Admin/JourneyDashboardController.php`
- `app/Services/JourneyService.php`

Supporting files that directly affect behavior:

- `app/Models/Journey.php`
- `app/Http/Requests/Journey/JourneyStoreRequest.php`
- `app/Http/Requests/Journey/JourneyUpdateRequest.php`
- `routes/admin.php`

## 1. Module Purpose

The Journey module has two major responsibilities:

1. CRUD management for journey records and journey attachments.
2. Dashboard and analytics generation from raw journey records.

At a high level:

- `JourneyController` manages list/create/update/delete operations.
- `JourneyDashboardController` prepares dashboard pages.
- `JourneyService` converts ordered journey rows into higher-level analytics such as stays, tiles, location stats, expense stats, and "where was I" answers.

## 2. Entry Points and Routes

Defined in `routes/admin.php`:

- `GET journeys/dashboard` -> `JourneyDashboardController@dashboard`
- `GET journeys/stays` -> `JourneyDashboardController@stays`
- `GET journeys/analytics` -> `JourneyDashboardController@analytics`
- `GET journeys/tiles` -> `JourneyDashboardController@tiles`
- `GET journeys/where-was-i` -> `JourneyDashboardController@whereWasI`
- `DELETE journeys/{journey}/attachments/{attachment}` -> `JourneyController@destroyAttachment`
- Resource routes for `JourneyController` except `show`

This means the dashboard routes are separated from CRUD routes, but both depend on the same Journey data source.

## 3. Core Data Model

### `App\Models\Journey`

Source: `app/Models/Journey.php:8`

Important fields:

- `travel_date`
- `departure_time`
- `arrival_time`
- `from_location_id`
- `to_location_id`
- `transport_type`
- `payment_mode`
- `amount`
- `distance_km`
- `notes`
- `is_destination_day`

Important behavior:

- Uses `SoftDeletes`, so deletes are logical, not permanent by default.
- Casts:
  - `travel_date` -> `date`
  - `amount` -> `decimal:2`
  - `is_destination_day` -> `boolean`
- Relationships:
  - `fromLocation()`
  - `toLocation()`
  - `attachments()`
- Accessor:
  - `getRouteLabelAttribute()` returns `"From -> To"` using related location names.

Why this matters to the service:

- `JourneyService` relies on `travel_date` being a Carbon date object.
- It also relies on `fromLocation` and `toLocation` being loaded so route labels and stay ownership can be calculated without extra queries.

## 4. Request Validation Layer

### `JourneyStoreRequest`

Source: `app/Http/Requests/Journey/JourneyStoreRequest.php:10`

Accepted input:

- `travel_date`: required date
- `departure_time`: optional `H:i`
- `arrival_time`: optional `H:i`
- `from_location_id`: required existing location, must differ from destination
- `to_location_id`: required existing location
- `transport_type`: optional string up to 100 chars
- `payment_mode`: optional string up to 100 chars
- `amount`: optional numeric, minimum `0`
- `notes`: optional string
- `is_destination_day`: optional boolean
- `attachments`: optional array of files
- `attachments.*`: allowed file types `jpg,jpeg,png,webp,pdf,doc,docx`, max `5 MB`

Pre-processing:

- `prepareForValidation()` sanitizes text fields.
- Empty strings are converted to `null` where needed.
- `is_destination_day` is normalized to boolean.

Post-validation logic:

- `withValidator()` calls `validateJourneyContinuity()` after normal validation passes.
- `validateJourneyContinuity()` currently loads neighboring journeys and computes previous/next continuity positions, but the actual continuity error rules are commented out.

Practical meaning:

- The continuity framework exists, but it is currently informational only and does not block invalid route continuity.

### `JourneyUpdateRequest`

Source: `app/Http/Requests/Journey/JourneyUpdateRequest.php:5`

- Inherits everything from `JourneyStoreRequest`.
- Update and create currently share the same validation behavior.

## 5. Controller: Journey CRUD

Source: `app/Http/Controllers/Admin/JourneyController.php:14`

### `index(Request $request)`

Source: `JourneyController.php:16`

Method name note:

- Named `index` because this is the standard Laravel resource method for listing journey records.

Input:

- Query-string filters:
  - `search`
  - `location_id`
  - `transport_type`
  - `payment_mode`
  - `date_from`
  - `date_to`
  - `amount_min`
  - `amount_max`
  - `sort`

Process:

1. Builds a normalized `$filters` array.
2. Starts a `Journey::query()`.
3. Eager loads `fromLocation` and `toLocation`.
4. Adds `attachments_count`.
5. Conditionally applies filters using `when(...)`.
6. Calls `applySorting($journeys, $filters['sort'])`.
7. Paginates results to 10 rows.
8. Loads supporting filter dropdown data:
   - all locations
   - distinct transport types
   - distinct payment modes

Output:

- Returns `view('admin.journeys.index', ...)`
- View receives:
  - `journeys`
  - `filters`
  - `locations`
  - `transportTypes`
  - `paymentModes`

Why helper calls are used:

- `with(['fromLocation', 'toLocation'])` prevents N+1 queries in listing.
- `withCount('attachments')` exposes attachment counts without loading all files.
- `applySorting()` centralizes sort rule selection.

### `create()`

Source: `JourneyController.php:58`

Method name note:

- Named `create` because it prepares the form and base data needed to create a new journey.

Input:

- No request payload.

Process:

1. Loads all `Location` rows ordered by name.
2. Creates a new empty `Journey` model instance.

Output:

- Returns `view('admin.journeys.create', [...])`

Why:

- The blank `Journey` object lets the form reuse create/edit form bindings consistently.

### `store(JourneyStoreRequest $request)`

Source: `JourneyController.php:68`

Method name note:

- Named `store` because this is the standard Laravel resource method that persists a newly created journey.

Input:

- Validated form payload from `JourneyStoreRequest`.

Process:

1. Reads sanitized validated data using `$request->safe()->except('attachments')`.
2. Starts a `DB::transaction(...)`.
3. Creates the journey row with `Journey::create($journeyData)`.
4. Calls `storeAttachments($journey, $request)`.

Output:

- Redirects to `admin.journeys.index`
- Flashes `Journey created successfully.`

Why transaction is used:

- If attachment creation fails, the journey insert is rolled back too.

### `edit(Journey $journey)`

Source: `JourneyController.php:83`

Method name note:

- Named `edit` because it loads an existing journey and supporting data for the edit form.

Input:

- Route-model-bound `Journey $journey`

Process:

1. Loads related `fromLocation`, `toLocation`, and `attachments`.
2. Loads all locations for dropdown selection.

Output:

- Returns `view('admin.journeys.edit', ...)`

### `update(JourneyUpdateRequest $request, Journey $journey)`

Source: `JourneyController.php:91`

Method name note:

- Named `update` because this is the standard Laravel resource method for saving changes to an existing journey.

Input:

- Existing route-model-bound journey
- Validated update payload

Process:

1. Reads validated data except attachments.
2. Starts a transaction.
3. Updates the journey row.
4. Calls `storeAttachments($journey, $request)` to append any newly uploaded files.

Output:

- Redirects to `admin.journeys.index`
- Flashes `Journey updated successfully.`

Important note:

- Existing attachments are not replaced automatically.
- New uploads are added in addition to existing ones.

### `destroy(Journey $journey)`

Source: `JourneyController.php:106`

Method name note:

- Named `destroy` because this is the standard Laravel resource method for deleting a journey record.

Input:

- Route-model-bound journey

Process:

1. Loads journey attachments.
2. Starts a transaction.
3. Deletes related attachment records one by one.
4. Soft deletes the journey.

Output:

- Redirects to `admin.journeys.index`
- Flashes `Journey deleted successfully.`

Important note:

- Database records are deleted, but this method does not explicitly remove files from storage disk.

### `destroyAttachment(Journey $journey, Attachment $attachment)`

Source: `JourneyController.php:120`

Method name note:

- Named `destroyAttachment` to show that it deletes an attachment, not the journey itself.

Input:

- Route-model-bound journey
- Route-model-bound attachment

Process:

1. Verifies the attachment belongs to the provided journey using `abort_unless(...)`.
2. Deletes the attachment record.

Output:

- Redirects back to edit page for that journey
- Flashes `Attachment deleted successfully.`

Why `abort_unless(...)` is used:

- Prevents deleting an attachment through the wrong journey URL.

### `storeAttachments(Journey $journey, Request $request)`

Source: `JourneyController.php:131`

Method name note:

- Named `storeAttachments` because its only responsibility is to persist uploaded attachment files and create related attachment rows.

Input:

- Saved journey model
- Request that may contain `attachments[]`

Process:

1. Loops through each uploaded file.
2. Stores file in `public` disk under `journeys/attachments`.
3. Creates an attachment row with:
   - original file name
   - stored path
   - mime type
   - size

Output:

- No return value (`void`)
- Side effects:
  - file saved to storage
  - attachment DB rows created

### `applySorting($query, string $sort)`

Source: `JourneyController.php:145`

Method name note:

- Named `applySorting` because it does not fetch data by itself; it only applies sort rules onto an existing query.

Input:

- Query builder
- Sort mode string

Supported values:

- `oldest`
- `highest_amount`
- `lowest_amount`
- anything else -> newest-first default

Process:

- Applies a `match` expression to attach the relevant `orderBy(...)` clauses.

Output:

- No return value
- Mutates the passed query builder

## 6. Controller: Journey Dashboard

Source: `app/Http/Controllers/Admin/JourneyDashboardController.php:9`

This controller is very thin by design. It delegates almost all business logic to `JourneyService`.

### Constructor

Source: `JourneyDashboardController.php:11`

Method name note:

- This constructor exists to inject `JourneyService` once so every dashboard action can reuse the same service instance.

Input:

- `JourneyService $journeyService` via dependency injection

Why:

- Keeps controller focused on HTTP and view composition.

### `dashboard()`

Source: `JourneyDashboardController.php:15`

Method name note:

- Named `dashboard` because it prepares the main high-level journey overview page.

Input:

- No explicit request payload

Process:

1. Calls `getJourneyData()`.
2. Calls `getDashboardStats($journeys, $stays)`.
3. Calls `calculateExpenseStatistics($journeys)`.
4. Derives:
   - last 5 journeys
   - last 5 stays

Output:

- Returns `view('admin.journeys.dashboard', ...)`

### `stays()`

Source: `JourneyDashboardController.php:32`

Method name note:

- Named `stays` because this page is focused specifically on stay timeline data rather than raw journeys.

Input:

- No explicit request payload

Process:

1. Calls `getJourneyData()`.
2. Calls `calculateHomeStatistics($journeys, $stays)`.

Output:

- Returns `view('admin.journeys.stays', ...)`

### `analytics()`

Source: `JourneyDashboardController.php:41`

Method name note:

- Named `analytics` because it combines multiple deeper summary datasets like location, home, expense, and monthly stats.

Input:

- No explicit request payload

Process:

1. Calls `getJourneyData()`.
2. Builds:
   - dashboard stats
   - location stats
   - home stats
   - expense stats
   - monthly stats

Output:

- Returns `view('admin.journeys.analytics', ...)`

### `tiles(Request $request)`

Source: `JourneyDashboardController.php:60`

Method name note:

- Named `tiles` because it powers the calendar/tile heatmap view where each day is rendered as a tile.

Input:

- Query parameter: `year`

Process:

1. Calls `getJourneyData()`.
2. Calls `getAvailableStayYears($stays)`.
3. Reads selected year from request.
4. Falls back to first available year if invalid.
5. Calls `calculateStayTiles($stays, $selectedYear)`.

Output:

- Returns `view('admin.journeys.tiles', ...)`

Why validation is manual here:

- It is a simple single-query-parameter flow, and only available years are allowed.

### `whereWasI(Request $request)`

Source: `JourneyDashboardController.php:80`

Method name note:

- Named `whereWasI` because the method answers the user-facing question "where was I on this date?"

Input:

- Query parameter `date`, nullable, must be a valid date

Process:

1. Calls `getJourneyData()`.
2. Validates request with `$request->validate(['date' => ['nullable', 'date']])`.
3. Calls `resolveStayForDate(...)`.
4. Maps returned array keys into view variables.

Output:

- Returns `view('admin.journeys.where-was-i', ...)`

### `getJourneyData()`

Source: `JourneyDashboardController.php:101`

Method name note:

- Named `getJourneyData` because it gathers the core journey dataset and derived stay dataset once, then reuses them across different dashboard functions.

Input:

- No arguments

Process:

1. Calls `JourneyService::getOrderedJourneys()`
2. Calls `JourneyService::calculateStayTimeline($journeys)`

Output:

- Returns array: `[$journeys, $stays]`

Why this helper exists:

- Prevents repeating the same data bootstrap in every dashboard action.

## 7. Service: JourneyService

Source: `app/Services/JourneyService.php:10`

This is the real analytics engine of the module.

### Shared internal idea

Most dashboard features are built in layers:

1. Load journeys in correct chronological order.
2. Convert journeys into day-by-day location ownership.
3. Merge consecutive days into stays.
4. Build statistics and visualizations from stays.

That layering is the main design of the module.

### JourneyService data shapes

Before going method by method, it helps to understand the main data shapes that this service creates.

#### Shape A: ordered journey model collection

`getOrderedJourneys()` returns a Laravel `Collection` of `Journey` models.

Each item is a model object, not a plain array. In practical terms, each item is expected to expose:

- DB fields like:
  - `id`
  - `travel_date`
  - `departure_time`
  - `arrival_time`
  - `from_location_id`
  - `to_location_id`
  - `transport_type`
  - `payment_mode`
  - `amount`
  - `notes`
  - `is_destination_day`
- loaded relationships:
  - `fromLocation`
  - `toLocation`
- derived accessor:
  - `route_label`

Example shape:

```php
Journey {
    id: 14,
    travel_date: Carbon('2026-01-10'),
    departure_time: '08:30:00',
    arrival_time: '14:15:00',
    from_location_id: 2,
    to_location_id: 5,
    transport_type: 'Flight',
    payment_mode: 'Card',
    amount: '7200.00',
    notes: 'Family visit',
    is_destination_day: true,
    fromLocation: Location {...},
    toLocation: Location {...},
    route_label: 'Ahmedabad -> Delhi',
}
```

Why this matters:

- All later methods read from this model collection.
- The service intentionally does not convert everything to arrays immediately, because it still needs relationship access and Carbon date helpers.

#### Shape B: daily ownership item

This is the first important derived array created by `buildDailyOwnershipItem()`.

Example:

```php
[
    'date' => Carbon('2026-01-10'),
    'date_key' => '2026-01-10',
    'location' => Location {...},
    'location_name' => 'Delhi',
    'location_id' => 5,
    'category' => 'City',
    'is_home' => false,
    'previous_journey' => [
        'id' => 14,
        'travel_date' => Carbon('2026-01-10'),
        'route_label' => 'Ahmedabad -> Delhi',
        'from_location_name' => 'Ahmedabad',
        'to_location_name' => 'Delhi',
        'amount' => 7200.0,
        'transport_type' => 'Flight',
        'notes' => 'Family visit',
    ],
    'next_journey' => [
        'id' => 15,
        'travel_date' => Carbon('2026-01-14'),
        'route_label' => 'Delhi -> Jaipur',
        'from_location_name' => 'Delhi',
        'to_location_name' => 'Jaipur',
        'amount' => 2200.0,
        'transport_type' => 'Train',
        'notes' => 'Weekend plan',
    ],
    'is_ongoing' => false,
]
```

Field meaning:

- `date`: real Carbon object, useful for date math later.
- `date_key`: stable string key used for sorting and indexing.
- `location`: full location model so downstream code can access extra properties like `tile_color` or notes.
- `location_name`: display-ready label for UI.
- `location_id`: grouping key used for stay merging and location stats.
- `category`: display grouping for tiles/analytics.
- `is_home`: used by home-related metrics.
- `previous_journey`: the journey that caused this location assignment.
- `next_journey`: the next known journey after this day.
- `is_ongoing`: `true` when there is no next journey yet.

#### Shape C: stay item

This is created by `groupDailyOwnershipIntoStays()`.

Example:

```php
[
    'location' => Location {...},
    'location_name' => 'Delhi',
    'location_id' => 5,
    'category' => 'City',
    'is_home' => false,
    'start_date' => Carbon('2026-01-10'),
    'end_date' => Carbon('2026-01-13'),
    'total_days' => 4,
    'previous_journey' => [
        'id' => 14,
        'travel_date' => Carbon('2026-01-10'),
        'route_label' => 'Ahmedabad -> Delhi',
        'from_location_name' => 'Ahmedabad',
        'to_location_name' => 'Delhi',
        'amount' => 7200.0,
        'transport_type' => 'Flight',
        'notes' => 'Family visit',
    ],
    'next_journey' => [
        'id' => 15,
        'travel_date' => Carbon('2026-01-14'),
        'route_label' => 'Delhi -> Jaipur',
        'from_location_name' => 'Delhi',
        'to_location_name' => 'Jaipur',
        'amount' => 2200.0,
        'transport_type' => 'Train',
        'notes' => 'Weekend plan',
    ],
    'is_ongoing' => false,
]
```

Field meaning:

- `start_date` and `end_date`: inclusive stay range.
- `total_days`: total number of days inside the stay.
- `previous_journey`: the journey that started or explains this stay.
- `next_journey`: the journey that ended this stay, if any.
- `is_ongoing`: whether the stay continues up to today because there is no later journey.

Why the service keeps both day items and stay items:

- Day items are best for calendar lookup and exact date answering.
- Stay items are best for summaries like "4 days in Delhi".

### `getOrderedJourneys()`

Source: `JourneyService.php:25`

Method name note:

- Named `getOrderedJourneys` because its job is not just to fetch journeys, but to fetch them in the exact chronological order required by the analytics logic.

Input:

- None

Process:

1. Queries all journeys.
2. Eager loads `fromLocation` and `toLocation`.
3. Orders by:
   - `travel_date`
   - null departure times last
   - `departure_time`
   - `id`

Output:

- `Collection<Journey>`

Why this order matters:

- Every later calculation assumes journeys are in stable chronological order.
- The custom null-time ordering avoids ambiguous same-day ordering when some trips have no departure time.

### `calculateStayTimeline(?Collection $journeys = null)`

Source: `JourneyService.php:36`

Method name note:

- Named `calculateStayTimeline` because it derives a timeline of stays from journey movement data rather than returning raw journey rows.

Input:

- Optional ordered journeys collection

Process:

1. Uses provided journeys or fetches them.
2. Returns empty collection if no journeys exist.
3. Calls `calculateDailyLocationOwnership(...)`.
4. Calls `groupDailyOwnershipIntoStays(...)`.

Output:

- Collection of stay arrays

Each stay contains:

- location details
- `start_date`
- `end_date`
- `total_days`
- previous/next journey references
- `is_ongoing`

### `calculateDailyLocationOwnership(?Collection $journeys = null)`

Source: `JourneyService.php:49`

Method name note:

- Named `calculateDailyLocationOwnership` because it calculates which location "owns" each calendar day based on journey movement and destination-day rules.

Input:

- Optional ordered journeys collection

Process:

For each journey:

1. Finds the next journey.
2. Reads the journey day as start-of-day.
3. Decides who "owns" the travel day:
   - if `is_destination_day = true`, ownership is `toLocation`
   - otherwise ownership is `fromLocation`
4. Writes one ownership row for the journey day.
5. Fills all days between this journey and the next journey with `toLocation`.
6. If there is no next journey, fills until `Carbon::today()`.
7. Sorts by date key and returns values only.

Output:

- Collection of per-day ownership rows

What one returned item looks like:

```php
[
    'date' => Carbon('2026-01-11'),
    'date_key' => '2026-01-11',
    'location' => Location {...},
    'location_name' => 'Delhi',
    'location_id' => 5,
    'category' => 'City',
    'is_home' => false,
    'previous_journey' => [...],
    'next_journey' => [...],
    'is_ongoing' => false,
]
```

Important business rule:

- `is_destination_day` changes the location counted for the travel date itself.

Why `buildDailyOwnershipItem()` is used:

- It standardizes every day into the same structure so later methods can group or search consistently.

Why calculate data day-by-day at all:

- Because some features need exact answers for exact dates, not just trip ranges.
- A trip tells us movement, but a stay timeline tells us presence.
- The app needs to answer questions like:
  - "Where was I on 2026-01-11?"
  - "How many home days happened this year?"
  - "What color should this tile show on the calendar for this date?"
- Without daily ownership, those features would need repeated date-range reconstruction every time the UI renders.

Design purpose behind this approach:

- It converts travel history into a time-series presence map.
- Once every day is assigned a location, multiple features become simple:
  - stay grouping
  - home/outside counts
  - yearly tiles
  - date lookups
  - last visited tracking
- So this is not duplicate data storage in the database. It is runtime-derived analytical data.

### `calculateLocationStatistics(?Collection $journeys = null, ?Collection $stays = null)`

Source: `JourneyService.php:99`

Method name note:

- Named `calculateLocationStatistics` because it builds analytic metrics grouped by location from journeys and stays.

Input:

- Optional journeys
- Optional stays

Process:

1. Ensures journeys and stays exist.
2. Groups stays by `location_id`.
3. For each location:
   - finds all journeys touching that location
   - finds most expensive related journey
   - counts visits
   - totals stay days
   - computes average stay duration
   - computes longest stay duration
   - determines last visited date
4. Sorts final result by `total_stay_days` descending.

Output:

- Collection of location statistic arrays

Example of one returned location-stat item:

```php
[
    'location' => Location {...},
    'location_name' => 'Delhi',
    'category' => 'City',
    'is_home' => false,
    'visit_count' => 3,
    'total_stay_days' => 18,
    'average_stay_duration' => 6.0,
    'longest_stay_duration' => 9,
    'last_visited_date' => Carbon('2026-01-13'),
    'most_expensive_route' => [
        'id' => 14,
        'travel_date' => Carbon('2026-01-10'),
        'route_label' => 'Ahmedabad -> Delhi',
        'from_location_name' => 'Ahmedabad',
        'to_location_name' => 'Delhi',
        'amount' => 7200.0,
        'transport_type' => 'Flight',
        'notes' => 'Family visit',
    ],
]
```

### `calculateHomeStatistics(?Collection $journeys = null, ?Collection $stays = null)`

Source: `JourneyService.php:141`

Method name note:

- Named `calculateHomeStatistics` because it isolates and summarizes only the stays marked as home-related.

Input:

- Optional journeys
- Optional stays

Process:

1. Ensures stay timeline exists.
2. Filters stays where `is_home = true`.
3. Computes:
   - total home stays
   - total home days
   - average home stay
   - longest home stay
   - shortest home stay

Output:

- Associative array of home metrics

Example:

```php
[
    'total_home_stays' => 7,
    'total_home_days' => 132,
    'average_home_stay' => 18.86,
    'longest_home_stay' => [...stay item...],
    'shortest_home_stay' => [...stay item...],
]
```

### `calculateExpenseStatistics(?Collection $journeys = null)`

Source: `JourneyService.php:157`

Method name note:

- Named `calculateExpenseStatistics` because it computes money-focused journey analytics like totals, averages, and extremes.

Input:

- Optional journeys collection

Process:

1. Ensures journeys exist.
2. Filters journeys where `amount !== null`.
3. Computes:
   - total expense
   - average trip expense
   - highest expense journey
   - lowest expense journey
4. Uses `formatJourneyReference()` for highest/lowest output formatting.

Output:

- Associative array of expense metrics

Example:

```php
[
    'total_expense' => 45230.50,
    'average_trip_expense' => 3769.21,
    'highest_expense' => [...journey reference...],
    'lowest_expense' => [...journey reference...],
]
```

### `calculateMonthlyStatistics(?Collection $journeys = null)`

Source: `JourneyService.php:178`

Method name note:

- Named `calculateMonthlyStatistics` because it aggregates journey counts and expenses into month-wise and year-wise trend data.

Input:

- Optional journeys collection

Process:

1. Groups journeys by month (`Y-m`).
2. Builds monthly:
   - trip count
   - expense total
3. Groups journeys by year (`Y`).
4. Builds yearly:
   - trip count
   - expense total
5. Converts both into chart-friendly arrays with keys:
   - `period`
   - `label`
   - `value`

Output:

- Array containing:
  - `monthly_expense_totals`
  - `monthly_trip_counts`
  - `yearly_expense_totals`
  - `yearly_trip_counts`

Example:

```php
[
    'monthly_expense_totals' => collect([
        ['period' => '2026-01', 'label' => 'Jan 2026', 'value' => 9400.00],
        ['period' => '2026-02', 'label' => 'Feb 2026', 'value' => 3100.00],
    ]),
    'monthly_trip_counts' => collect([
        ['period' => '2026-01', 'label' => 'Jan 2026', 'value' => 3],
        ['period' => '2026-02', 'label' => 'Feb 2026', 'value' => 1],
    ]),
    'yearly_expense_totals' => collect([
        ['period' => '2026', 'label' => '2026', 'value' => 12500.00],
    ]),
    'yearly_trip_counts' => collect([
        ['period' => '2026', 'label' => '2026', 'value' => 4],
    ]),
]
```

### `calculateDashboardMetrics(?Collection $journeys = null, ?Collection $stays = null)`

Source: `JourneyService.php:230`

Method name note:

- Named `calculateDashboardMetrics` because it produces the core KPI metrics needed by the summary dashboard cards.

Input:

- Optional journeys
- Optional stays

Process:

1. Ensures journeys and stays exist.
2. Calls:
   - `calculateExpenseStatistics()`
   - `calculateHomeStatistics()`
   - `calculateLocationStatistics()`
3. Derives:
   - longest stay
   - shortest stay
   - most visited location
   - most stayed location
4. Builds one combined summary payload.

Output:

- Associative array of dashboard-level KPIs

Example:

```php
[
    'total_journeys' => 24,
    'total_expense' => 45230.50,
    'average_trip_expense' => 3769.21,
    'highest_expense' => [...journey reference...],
    'lowest_expense' => [...journey reference...],
    'total_home_visits' => 7,
    'total_home_days' => 132,
    'total_days_outside_home' => 88,
    'longest_stay' => [...stay item...],
    'shortest_stay' => [...stay item...],
    'average_stay_duration' => 5.71,
    'most_visited_location' => [...location stat item...],
    'most_stayed_location' => [...location stat item...],
]
```

This is the main aggregation method for summary cards.

### `getDashboardStats(?Collection $journeys = null, ?Collection $stays = null)`

Source: `JourneyService.php:260`

Method name note:

- Named `getDashboardStats` as a controller-friendly wrapper name, even though internally it simply delegates to `calculateDashboardMetrics()`.

Input:

- Optional journeys
- Optional stays

Process:

- Simply forwards to `calculateDashboardMetrics(...)`.

Output:

- Same dashboard metrics array

Why it exists:

- Gives the controller a more UI-friendly method name.

### `getAvailableStayYears(?Collection $stays = null)`

Source: `JourneyService.php:265`

Method name note:

- Named `getAvailableStayYears` because it returns the list of years for which stay data exists and can be selected in the tile view.

Input:

- Optional stays collection

Process:

1. Ensures stays exist.
2. Expands each stay into all years it touches.
3. Removes duplicates.
4. Sorts years descending.
5. Falls back to current year if no stay exists.

Output:

- `Collection<int>` of available years

Example:

```php
collect([2026, 2025, 2024])
```

### `calculateStayTiles(?Collection $stays = null, ?int $year = null)`

Source: `JourneyService.php:285`

Method name note:

- Named `calculateStayTiles` because it transforms stay ranges into render-ready day tiles for the year calendar view.

Input:

- Optional stays
- Optional target year

Process:

1. Ensures stays exist.
2. Defaults year to current year.
3. Builds a calendar range from the first Monday before Jan 1 to the last Sunday after Dec 31.
4. For each day in that calendar grid:
   - calls `findStayForDate(...)`
   - determines if date belongs to current selected year
   - fills tile metadata
   - computes tile color via `locationColorHex(...)`
   - computes tooltip via `buildTileTooltip(...)`
5. Groups tiles into weeks.
6. Builds month labels.
7. Builds legend.
8. Builds summary counts.

Output:

- Array with:
  - `year`
  - `tiles`
  - `weeks`
  - `month_labels`
  - `legend`
  - `summary`

Example return shape:

```php
[
    'year' => 2026,
    'tiles' => collect([
        [
            'date' => Carbon('2025-12-29'),
            'date_key' => '2025-12-29',
            'day_label' => 'Mon, 29 Dec 2025',
            'month_label' => 'Dec',
            'week_index' => 0,
            'weekday_index' => 0,
            'is_current_year' => false,
            'has_stay' => false,
            'location_id' => null,
            'location_name' => null,
            'category' => null,
            'is_home' => false,
            'color_hex' => '#f1f5f9',
            'tooltip' => '29 Dec 2025: outside selected year',
        ],
        [
            'date' => Carbon('2026-01-10'),
            'date_key' => '2026-01-10',
            'day_label' => 'Sat, 10 Jan 2026',
            'month_label' => 'Jan',
            'week_index' => 1,
            'weekday_index' => 5,
            'is_current_year' => true,
            'has_stay' => true,
            'location_id' => 5,
            'location_name' => 'Delhi',
            'category' => 'City',
            'is_home' => false,
            'color_hex' => '#0ea5e9',
            'tooltip' => '10 Jan 2026: stayed at Delhi (City)',
        ],
    ]),
    'weeks' => collect([
        collect([
            [...tile item...],
            [...tile item...],
        ]),
    ]),
    'month_labels' => collect([
        ['label' => 'Jan', 'week_index' => 0],
        ['label' => 'Feb', 'week_index' => 4],
    ]),
    'legend' => collect([
        [
            'location_id' => 5,
            'location_name' => 'Delhi',
            'category' => 'City',
            'is_home' => false,
            'color_hex' => '#0ea5e9',
        ],
    ]),
    'summary' => [
        'tracked_days' => 214,
        'home_days' => 132,
        'outside_days' => 82,
        'locations_count' => 9,
    ],
]
```

Why the service calculates each day of the selected year:

1. The tiles page is basically a full calendar heatmap.
2. A heatmap needs one cell per day, even for days with no stay.
3. The UI must know:
   - what date each box represents
   - whether the date belongs to the selected year
   - whether stay data exists
   - what location is assigned
   - what color to paint
   - what tooltip text to show
4. The service therefore prepares a render-ready day grid so the Blade view stays simple.

Why not only return stay ranges instead of one record per day:

- A stay like `2026-01-10` to `2026-01-13` is good for summaries.
- But the tile UI needs 4 separate cells, not 1 range.
- Date lookup also becomes much simpler when every day is already materialized into a record.

Notes:

- `tiles` contains every calendar box, including leading/trailing days from adjacent years needed to complete week rows.
- `weeks` is just `tiles` regrouped for row rendering.
- `month_labels` helps the frontend place month headings at the right week.
- `legend` gives color-to-location mapping.
- `summary` gives quick counts without forcing the view to recompute them.

This method powers the heatmap/calendar style dashboard.

### `resolveStayForDate(CarbonInterface|string|null $selectedDate = null, ?Collection $journeys = null, ?Collection $stays = null)`

Source: `JourneyService.php:337`

Method name note:

- Named `resolveStayForDate` because it resolves an input date into the final stay result that applies on that day.

Input:

- Selected date as Carbon, string, or null
- Optional journeys
- Optional stays

Process:

1. Ensures journeys and stays exist.
2. Finds `latestKnownDate` from stay end dates.
3. Resolves the effective target date:
   - explicit Carbon input
   - explicit string input
   - latest known stay date
   - otherwise today
4. Calls `findStayForDate(...)`.
5. If no stay is found, returns the date metadata with `stay = null`.
6. If stay exists:
   - calculates `days_into_stay`
   - resolves a human reason using:
     - previous journey notes
     - next journey notes
     - location notes
7. Returns enriched stay payload.

Output:

- Array:
  - `selected_date`
  - `latest_known_date`
  - `stay`

Example when a stay is found:

```php
[
    'selected_date' => Carbon('2026-01-12'),
    'latest_known_date' => Carbon('2026-05-26'),
    'stay' => [
        'location' => Location {...},
        'location_name' => 'Delhi',
        'location_id' => 5,
        'category' => 'City',
        'is_home' => false,
        'start_date' => Carbon('2026-01-10'),
        'end_date' => Carbon('2026-01-13'),
        'total_days' => 4,
        'previous_journey' => [...journey reference...],
        'next_journey' => [...journey reference...],
        'is_ongoing' => false,
        'days_into_stay' => 3,
        'reason' => 'Family visit',
    ],
]
```

Example when no stay is found:

```php
[
    'selected_date' => Carbon('2024-01-01'),
    'latest_known_date' => Carbon('2026-05-26'),
    'stay' => null,
]
```

This powers the "Where was I?" feature.

## 8. Protected Helper Methods in `JourneyService`

These methods are not route entry points, but they shape almost every dashboard result.

### `buildDailyOwnershipItem(...)`

Source: `JourneyService.php:379`

Method name note:

- Named `buildDailyOwnershipItem` because it constructs one normalized daily ownership array item used by later calculations.

Purpose:

- Converts a date + location + journey context into one normalized day record.

Output fields:

- `date`
- `date_key`
- `location`
- `location_name`
- `location_id`
- `category`
- `is_home`
- `previous_journey`
- `next_journey`
- `is_ongoing`

### `groupDailyOwnershipIntoStays(Collection $dailyOwnership)`

Source: `JourneyService.php:395`

Method name note:

- Named `groupDailyOwnershipIntoStays` because it takes day-level ownership records and groups consecutive matching days into stay blocks.

Purpose:

- Merges consecutive day ownership rows for the same location into one stay.

Rule used for merging:

- Same `location_id`
- Current stay end date + 1 day equals next day date

This is the bridge between day-level data and stay-level analytics.

### `formatJourneyReference(Journey $journey)`

Source: `JourneyService.php:443`

Method name note:

- Named `formatJourneyReference` because it turns a full journey model into a smaller reusable reference array for analytics payloads.

Purpose:

- Produces a compact reusable journey summary for analytics responses.

Output fields:

- `id`
- `travel_date`
- `route_label`
- `from_location_name`
- `to_location_name`
- `amount`
- `transport_type`
- `notes`

Used by:

- `buildDailyOwnershipItem()`
- `calculateLocationStatistics()`
- `calculateExpenseStatistics()`

Example output:

```php
[
    'id' => 14,
    'travel_date' => Carbon('2026-01-10'),
    'route_label' => 'Ahmedabad -> Delhi',
    'from_location_name' => 'Ahmedabad',
    'to_location_name' => 'Delhi',
    'amount' => 7200.0,
    'transport_type' => 'Flight',
    'notes' => 'Family visit',
]
```

### `findStayForDate(Collection $stays, Carbon $date)`

Source: `JourneyService.php:457`

Method name note:

- Named `findStayForDate` because it searches the stay collection and returns the stay that contains the requested date.

Purpose:

- Returns the first stay whose start and end date range contains the target date.

Used by:

- `calculateStayTiles()`
- `resolveStayForDate()`

### `locationColorHex(array $stay)`

Source: `JourneyService.php:464`

Method name note:

- Named `locationColorHex` because it resolves the final hexadecimal color code used for a location in tile rendering.

Purpose:

- Resolves the color used for tile/calendar rendering.

Rule:

- If location has valid `tile_color`, use it.
- Otherwise use fallback palette indexed by `location_id`.

### `buildTileTooltip(Carbon $date, ?array $stay, bool $isCurrentYear)`

Source: `JourneyService.php:477`

Method name note:

- Named `buildTileTooltip` because it creates the exact tooltip text shown for a calendar tile.

Purpose:

- Generates user-facing tooltip text for each tile.

### `buildMonthLabels(Collection $tiles, int $year)`

Source: `JourneyService.php:492`

Method name note:

- Named `buildMonthLabels` because it prepares the month heading markers used across the tile grid.

Purpose:

- Finds the week positions where month labels should be rendered in the tile calendar.

### `buildTileLegend(Collection $stays, int $year)`

Source: `JourneyService.php:503`

Method name note:

- Named `buildTileLegend` because it prepares the legend mapping of locations to colors for the tile view.

Purpose:

- Produces the location legend for the selected year’s tile view.

## 9. End-to-End Data Flow

### CRUD flow

1. User submits create/update form.
2. `JourneyStoreRequest` or `JourneyUpdateRequest` sanitizes and validates input.
3. `JourneyController@store` or `JourneyController@update` saves the journey in a DB transaction.
4. `storeAttachments()` stores uploaded files and attachment rows.
5. User is redirected back to the Journey list.

### Dashboard flow

1. Dashboard action calls `getJourneyData()`.
2. `getJourneyData()` loads ordered journeys.
3. `calculateStayTimeline()` transforms journeys into stays.
4. Specific dashboard action calls additional analytics methods depending on page.
5. Controller returns a view with precomputed arrays/collections.

### Stay computation flow

1. `getOrderedJourneys()`
2. `calculateDailyLocationOwnership()`
3. `buildDailyOwnershipItem()`
4. `groupDailyOwnershipIntoStays()`
5. Higher analytics methods consume the final stay collection

## 10. Important Business Rules

1. Journey order is chronological by date, departure time, then id.
2. Null departure times are placed after timed journeys on the same day.
3. Travel-day ownership depends on `is_destination_day`.
4. Days between journeys belong to the previous journey’s destination.
5. If there is no next journey, stay ownership continues until today.
6. Home calculations rely entirely on the related location’s `is_home` flag.
7. Expense calculations ignore journeys where `amount` is `null`.
8. Update adds new attachments; it does not replace old ones.
9. Delete removes attachment records, but current code does not explicitly remove physical files from disk.
10. Continuity validation logic exists in the request class, but enforcement is currently commented out.

## 11. Debug Tips

If a dashboard number looks wrong, check in this order:

1. Is the journey ordering correct in `getOrderedJourneys()`?
2. Is `is_destination_day` set correctly for that travel date?
3. Are `fromLocation` and `toLocation` populated for every journey?
4. Is the location’s `is_home` flag correct?
5. Are journey `amount` values null or numeric as expected?
6. Does the missing/incorrect day fall into the gap-fill logic between one journey and the next?

If the "Where was I?" page looks wrong:

1. Check which date was resolved in `resolveStayForDate()`.
2. Check whether a stay exists covering that day in `findStayForDate()`.
3. Check whether the travel day itself should belong to origin or destination based on `is_destination_day`.

## 12. Short Function Map

### `JourneyController`

- `index()` -> list and filter journeys
- `create()` -> load create form
- `store()` -> save new journey
- `edit()` -> load edit form
- `update()` -> update journey
- `destroy()` -> delete journey
- `destroyAttachment()` -> delete one attachment
- `storeAttachments()` -> save uploaded files
- `applySorting()` -> apply query order rules

### `JourneyDashboardController`

- `dashboard()` -> summary dashboard
- `stays()` -> stay timeline page
- `analytics()` -> analytics page
- `tiles()` -> calendar/heatmap page
- `whereWasI()` -> stay lookup by date
- `getJourneyData()` -> shared bootstrap helper

### `JourneyService`

- `getOrderedJourneys()` -> fetch base journey dataset
- `calculateStayTimeline()` -> convert journeys to stays
- `calculateDailyLocationOwnership()` -> day-level ownership logic
- `calculateLocationStatistics()` -> per-location analytics
- `calculateHomeStatistics()` -> home-only analytics
- `calculateExpenseStatistics()` -> expense analytics
- `calculateMonthlyStatistics()` -> month/year chart data
- `calculateDashboardMetrics()` -> combined KPI summary
- `getDashboardStats()` -> alias for dashboard metrics
- `getAvailableStayYears()` -> tile year selector data
- `calculateStayTiles()` -> tile calendar data
- `resolveStayForDate()` -> answer "where was I on date X?"

## 13. Conclusion

The Journey module is organized well around one strong idea:

- controllers prepare pages
- the service builds journey intelligence
- stays are the central derived object

If you want, the next useful step would be generating a second report with:

1. exact sample input/output JSON for every service method
2. sequence diagrams for each dashboard page
3. a dependency tree showing which functions call which other functions
