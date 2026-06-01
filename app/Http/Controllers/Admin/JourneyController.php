<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Journey\JourneyStoreRequest;
use App\Http\Requests\Journey\JourneyUpdateRequest;
use App\Models\Attachment;
use App\Models\Journey;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JourneyController extends Controller
{
    public function index(Request $request)
    {
        $filters = [
            'search' => trim((string) $request->query('search')),
            'location_id' => $request->query('location_id'),
            'transport_type' => $request->query('transport_type'),
            'transport_class' => $request->query('transport_class'),
            'payment_mode' => $request->query('payment_mode'),
            'date_from' => $request->query('date_from'),
            'date_to' => $request->query('date_to'),
            'amount_min' => $request->query('amount_min'),
            'amount_max' => $request->query('amount_max'),
            'sort' => $request->query('sort', 'oldest'),
        ];

        $journeys = Journey::query()
            ->with(['fromLocation', 'toLocation'])
            ->withCount('attachments')
            ->when($filters['search'] !== '', fn($query) => $query->where('notes', 'like', "%{$filters['search']}%"))
            ->when($filters['location_id'], function ($query, $locationId) {
                $query->where(function ($journeyQuery) use ($locationId) {
                    $journeyQuery->where('from_location_id', $locationId)
                        ->orWhere('to_location_id', $locationId);
                });
            })
            ->when($filters['transport_type'], fn($query, $transportType) => $query->where('transport_type', $transportType))
            ->when($filters['transport_class'], fn($query, $transportClass) => $query->where('transport_class', $transportClass))
            ->when($filters['payment_mode'], fn($query, $paymentMode) => $query->where('payment_mode', $paymentMode))
            ->when($filters['date_from'], fn($query, $dateFrom) => $query->whereDate('travel_date', '>=', $dateFrom))
            ->when($filters['date_to'], fn($query, $dateTo) => $query->whereDate('travel_date', '<=', $dateTo))
            ->when($filters['amount_min'] !== null && $filters['amount_min'] !== '', fn($query) => $query->where('amount', '>=', $filters['amount_min']))
            ->when($filters['amount_max'] !== null && $filters['amount_max'] !== '', fn($query) => $query->where('amount', '<=', $filters['amount_max']));

        $this->applySorting($journeys, $filters['sort']);

        $journeys = $journeys->paginate(10)->withQueryString();

        $locations = Location::orderBy('name')->get();
        $transportTypes = Journey::query()->whereNotNull('transport_type')->distinct()->orderBy('transport_type')->pluck('transport_type');
        $transportClasses = Journey::query()->whereNotNull('transport_class')->distinct()->orderBy('transport_class')->pluck('transport_class');
        $paymentModes = Journey::query()->whereNotNull('payment_mode')->distinct()->orderBy('payment_mode')->pluck('payment_mode');

        return view('admin.journeys.index', compact('journeys', 'filters', 'locations', 'transportTypes', 'transportClasses', 'paymentModes'));
    }

    public function create()
    {
        $locations = Location::orderBy('name')->get();

        return view('admin.journeys.create', [
            'locations' => $locations,
            'journey' => new Journey(),
        ]);
    }

    public function store(JourneyStoreRequest $request)
    {
        $journeyData = $request->safe()->except('attachments');

        DB::transaction(function () use ($request, $journeyData) {
            $journey = Journey::create($journeyData);

            $this->storeAttachments($journey, $request);
        });

        return redirect()
            ->route('admin.journeys.index')
            ->with('success', 'Journey created successfully.');
    }

    public function edit(Journey $journey)
    {
        $journey->load(['fromLocation', 'toLocation', 'attachments']);
        $locations = Location::orderBy('name')->get();

        return view('admin.journeys.edit', compact('journey', 'locations'));
    }

    public function update(JourneyUpdateRequest $request, Journey $journey)
    {
        $journeyData = $request->safe()->except('attachments');

        DB::transaction(function () use ($request, $journey, $journeyData) {
            $journey->update($journeyData);

            $this->storeAttachments($journey, $request);
        });

        return redirect()
            ->route('admin.journeys.index')
            ->with('success', 'Journey updated successfully.');
    }

    public function destroy(Journey $journey)
    {
        $journey->load('attachments');

        DB::transaction(function () use ($journey) {
            $journey->attachments->each->delete();
            $journey->delete();
        });

        return redirect()
            ->route('admin.journeys.index')
            ->with('success', 'Journey deleted successfully.');
    }

    public function destroyAttachment(Journey $journey, Attachment $attachment)
    {
        abort_unless($attachment->journey_id === $journey->id, 404);

        $attachment->delete();

        return redirect()
            ->route('admin.journeys.edit', $journey)
            ->with('success', 'Attachment deleted successfully.');
    }

    protected function storeAttachments(Journey $journey, Request $request): void
    {
        foreach ($request->file('attachments', []) as $uploadedFile) {
            $path = $uploadedFile->store('journeys/attachments', 'public');

            $journey->attachments()->create([
                'file_name' => $uploadedFile->getClientOriginalName(),
                'file_path' => $path,
                'mime_type' => $uploadedFile->getClientMimeType(),
                'file_size' => $uploadedFile->getSize(),
            ]);
        }
    }

    protected function applySorting($query, string $sort): void
    {
        match ($sort) {
            'oldest' => $query->orderBy('travel_date')->orderBy('departure_time'),
            'highest_amount' => $query->orderByDesc('amount')->orderByDesc('travel_date'),
            'lowest_amount' => $query->orderBy('amount')->orderByDesc('travel_date'),
            default => $query->orderByDesc('travel_date')->orderByDesc('departure_time')->orderByDesc('id'),
        };
    }
}
