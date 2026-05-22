# Journey Module Progress

## What Was Implemented

- Built the Journey Tracking module inside the existing Laravel project structure.
- Added admin CRUD for locations and journeys.
- Added multiple attachment upload support for journeys.
- Added attachment deletion with storage cleanup.
- Added a timeline-style journey listing instead of a plain table.
- Added basic filtering and sorting for journeys.
- Added a starter location seeder for learning and testing.
- Added a dedicated `JourneyService` for derived stay calculations and analytics.
- Added service-driven journey dashboard, stay timeline, and analytics pages.
- Added dynamic stay timeline calculation without storing stay periods in the database.
- Added monthly, yearly, location, home, and expense analytics foundations.
- Added UI support for the `is_destination_day` journey-day ownership rule.
- Added a GitHub-style stay tiles view for day-by-day location history by year.
- Added `locations.tile_color` so each location can control its own tile color.

## Routes Added

- `admin.locations.index`
- `admin.locations.create`
- `admin.locations.store`
- `admin.locations.edit`
- `admin.locations.update`
- `admin.locations.destroy`
- `admin.journeys.index`
- `admin.journeys.create`
- `admin.journeys.store`
- `admin.journeys.edit`
- `admin.journeys.update`
- `admin.journeys.destroy`
- `admin.journeys.attachments.destroy`
- `admin.journeys.dashboard`
- `admin.journeys.stays`
- `admin.journeys.analytics`
- `admin.journeys.tiles`

## Models Updated

- `app/Models/Location.php`
  - Added `SoftDeletes`
  - Added fillable fields
  - Added casts
  - Added `journeysFrom()` and `journeysTo()`
  - Added auto-slug generation
- `app/Models/Journey.php`
  - Added `SoftDeletes`
  - Added fillable fields
  - Added casts
  - Added `fromLocation()`, `toLocation()`, and `attachments()`
  - Added route label accessor
- `app/Models/Attachment.php`
  - Added `SoftDeletes`
  - Added fillable fields
  - Added `journey()`
  - Added storage cleanup on delete
  - Added readable file size accessor

## Requests Created

- `app/Http/Requests/Location/LocationStoreRequest.php`
- `app/Http/Requests/Location/LocationUpdateRequest.php`
- `app/Http/Requests/Journey/JourneyStoreRequest.php`
- `app/Http/Requests/Journey/JourneyUpdateRequest.php`

## Controllers Created

- `app/Http/Controllers/Admin/LocationController.php`
- `app/Http/Controllers/Admin/JourneyController.php`
- `app/Http/Controllers/Admin/JourneyDashboardController.php`

## Services Created

- `app/Services/JourneyService.php`
  - `getOrderedJourneys()`
  - `calculateStayTimeline()`
  - `calculateLocationStatistics()`
  - `calculateHomeStatistics()`
  - `calculateExpenseStatistics()`
  - `calculateMonthlyStatistics()`
  - `calculateDashboardMetrics()`
  - `getDashboardStats()`
  - `getAvailableStayYears()`
  - `calculateStayTiles()`

## Views Created

- `resources/views/admin/locations/index.blade.php`
- `resources/views/admin/locations/create.blade.php`
- `resources/views/admin/locations/edit.blade.php`
- `resources/views/admin/locations/form.blade.php`
- `resources/views/admin/journeys/index.blade.php`
- `resources/views/admin/journeys/create.blade.php`
- `resources/views/admin/journeys/edit.blade.php`
- `resources/views/admin/journeys/form.blade.php`
- `resources/views/admin/journeys/dashboard.blade.php`
- `resources/views/admin/journeys/stays.blade.php`
- `resources/views/admin/journeys/analytics.blade.php`
- `resources/views/admin/journeys/tiles.blade.php`
- `resources/views/admin/journeys/partials/insights-nav.blade.php`

## Validations Added

- Required source and destination locations
- Source and destination must be different
- Travel date validation
- Nullable but valid numeric amount
- Multiple attachment validation
- Attachment mime validation
- Attachment size validation
- Journey continuity validation against previous and next journeys
- `is_destination_day` boolean support in journey forms
- `tile_color` hex color validation for locations

## Filters Added

- Search by notes
- Filter by location
- Filter by transport type
- Filter by payment mode
- Date range filter
- Amount range filter
- Latest sorting
- Oldest sorting
- Highest amount sorting
- Lowest amount sorting

## Stay Engine Details

- Stay periods are calculated dynamically from ordered journey records.
- The engine first builds a daily location ownership map.
- Every journey date belongs to either the source or destination location.
- If `is_destination_day = false`, the journey date belongs to the source location.
- If `is_destination_day = true`, the journey date belongs to the destination location.
- Days between two journeys belong to the last reached destination location.
- Consecutive days with the same location are grouped into stay ranges for timelines and statistics.
- If there is no next journey, the stay is treated as ongoing and is calculated up to the current day.
- Stays are never stored in the database.
- The stay tiles view expands those stay ranges into individual day tiles for the selected year.
- Home days use a stable green color, and other locations receive stable colors based on location id.
- Location tile colors now come from `locations.tile_color` when set, with the old palette used as a fallback.
- Tiles with no calculated stay remain muted.
- Hovering a tile shows the date, stayed location, and category when available.
- Each stay item includes:
  - destination location
  - start and end date
  - total days
  - category
  - home flag
  - previous journey summary
  - next journey summary

## Analytics Added

- Dashboard metrics
  - total journeys
  - total expense
  - average trip expense
  - highest expense trip
  - lowest expense trip
  - total home visits
  - total home days
  - total days outside home
  - longest stay
  - shortest stay
  - average stay duration
  - most visited location
  - most stayed location
- Location analytics
  - visit count
  - total stay days
  - average stay duration
  - longest stay duration
  - last visited date
  - most expensive route involving the location
- Home analytics
  - total home stays
  - average home stay
  - longest home stay
  - shortest home stay
- Monthly and yearly analytics
  - monthly expense totals
  - monthly trip counts
  - yearly expense totals
  - yearly trip counts

## Seeder Added

- `database/seeders/LocationSeeder.php`
  - Home
  - SGVP
  - Hostel
  - Flat
  - PG
  - Bangalore
  - Surat

## Pending Tasks

- Add automated feature tests for location and journey CRUD.
- Add feature tests for stay calculation edge cases and analytics outputs.
- Add attachment download/view links if needed.
- Decide whether old admin routes in `routes/web.php` should later be moved into `routes/admin.php` for consistency.
- Add restore flow if soft-deleted journeys or attachments need recovery later.

## Future Improvements

- Add analytics dashboards on top of the journey timeline.
- Add route continuity hints directly in the form UI before submit.
- Add transport and payment dropdown presets from config or enum-like constants.
- Add dedicated show pages if the module grows further.
- Add per-location statistics and charts.
- Add chart visualizations on top of the current monthly and yearly analytics data structures.
- Add date-range selectors to analytics pages for focused reporting.
- Add optional location filters to the tiles view if the number of locations grows.

## Known Limitations

- Continuity validation currently compares journeys using `travel_date`, `departure_time`, and record id ordering.
- Attachment files are deleted from storage when an attachment is soft deleted, so restoring the database record alone would not restore the file.
- The module currently focuses on admin management only.
- Ongoing stays are calculated up to the current day because there is no closing journey yet.
- If a same-day round trip leaves no day gap between two journeys, no stay period is created.
- Stay calculation assumes the recorded journey sequence itself is the source of truth.
- Dashboard and analytics currently use all journey records globally and do not yet support custom date-range filtering.
- The tiles view represents the final calculated stay for a day; overlapping stays should not happen when journey continuity is valid.

## Assumptions Used

- The destination of a journey is the place where the next stay begins.
- The next journey date marks the end boundary of the current stay window.
- Journey-day ownership is controlled by `is_destination_day`.
- Average trip expense is calculated only from journeys that have a non-null amount.
