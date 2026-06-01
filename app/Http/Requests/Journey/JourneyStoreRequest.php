<?php

namespace App\Http\Requests\Journey;

use App\Http\Requests\Traits\SanitizesInput;
use App\Models\Journey;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class JourneyStoreRequest extends FormRequest
{
    use SanitizesInput;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'travel_date' => 'required|date',
            'departure_time' => 'nullable|date_format:H:i',
            'arrival_time' => 'nullable|date_format:H:i',
            'from_location_id' => 'required|exists:locations,id|different:to_location_id',
            'to_location_id' => 'required|exists:locations,id',
            'transport_type' => 'nullable|string|max:100',
            'transport_class' => 'nullable|string|max:100',
            'payment_mode' => 'nullable|string|max:100',
            'amount' => 'nullable|numeric|min:0|max:99999999.99',
            'notes' => 'nullable|string',
            'is_destination_day' => 'nullable|boolean',
            'attachments' => 'nullable|array',
            'attachments.*' => 'file|mimes:jpg,jpeg,png,webp,pdf,doc,docx|max:5120',
        ];
    }

    public function messages(): array
    {
        return [
            'from_location_id.required' => 'Please choose a starting location.',
            'to_location_id.required' => 'Please choose a destination location.',
            'from_location_id.different' => 'Starting location and destination cannot be the same.',
            'attachments.*.mimes' => 'Attachments must be a JPG, PNG, WEBP, PDF, DOC, or DOCX file.',
            'attachments.*.max' => 'Each attachment must be 5 MB or smaller.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $this->validateJourneyContinuity($validator);
        });
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'transport_type' => $this->emptyStringToNull($this->sanitizeString($this->input('transport_type'))),
            'transport_class' => $this->emptyStringToNull($this->sanitizeString($this->input('transport_class'))),
            'payment_mode' => $this->emptyStringToNull($this->sanitizeString($this->input('payment_mode'))),
            'notes' => $this->emptyStringToNull($this->sanitizeString($this->input('notes'))),
            'amount' => $this->emptyStringToNull($this->input('amount')),
            'is_destination_day' => $this->boolean('is_destination_day'),
        ]);
    }

    protected function validateJourneyContinuity(Validator $validator): void
    {
        $fromLocationId = (int) $this->input('from_location_id');
        $toLocationId = (int) $this->input('to_location_id');
        $currentJourneyId = $this->route('journey')?->id;

        $journeys = Journey::query()
            ->select(['id', 'travel_date', 'departure_time', 'from_location_id', 'to_location_id'])
            ->when($currentJourneyId, fn($query) => $query->where('id', '!=', $currentJourneyId))
            ->orderBy('travel_date')
            ->orderByRaw('CASE WHEN departure_time IS NULL THEN 1 ELSE 0 END')
            ->orderBy('departure_time')
            ->orderBy('id')
            ->get();

        $currentKey = $this->currentJourneySortKey($currentJourneyId);
        $previousJourney = null;
        $nextJourney = null;

        foreach ($journeys as $journey) {
            if ($this->journeySortKey($journey) < $currentKey) {
                $previousJourney = $journey;
                continue;
            }

            $nextJourney = $journey;
            break;
        }

        // if ($previousJourney && $previousJourney->to_location_id !== $fromLocationId) {
        //     $validator->errors()->add(
        //         'from_location_id',
        //         'This journey breaks continuity. The previous journey ends at a different location.'
        //     );
        // }

        // if ($nextJourney && $nextJourney->from_location_id !== $toLocationId) {
        //     $validator->errors()->add(
        //         'to_location_id',
        //         'This journey breaks continuity. The next journey starts from a different location.'
        //     );
        // }
    }

    protected function currentJourneySortKey(?int $journeyId): string
    {
        $travelDate = (string) $this->input('travel_date');
        $departureTime = $this->input('departure_time') ?: '23:59';
        $idPart = str_pad((string) ($journeyId ?? 999999999), 10, '0', STR_PAD_LEFT);

        return $travelDate . '|' . $departureTime . '|' . $idPart;
    }

    protected function journeySortKey(Journey $journey): string
    {
        return $journey->travel_date->format('Y-m-d')
            . '|'
            . ($journey->departure_time ? substr($journey->departure_time, 0, 5) : '23:59')
            . '|'
            . str_pad((string) $journey->id, 10, '0', STR_PAD_LEFT);
    }

    protected function emptyStringToNull(mixed $value): mixed
    {
        return $value === '' ? null : $value;
    }
}
