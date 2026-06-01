@if ($errors->any())
  <div class="mb-6 rounded-lg border border-red-400 bg-red-100 px-4 py-3 text-red-700">
    <ul class="list-disc list-inside space-y-1">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

<div class="grid gap-6 md:grid-cols-2">
  <div>
    <label class="mb-2 block text-sm font-medium text-slate-700">
      Travel Date <span class="text-red-500">*</span>
    </label>
    <input type="date" name="travel_date"
      value="{{ old('travel_date', $journey->travel_date?->format('Y-m-d')) }}"
      class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-slate-200">
  </div>

  <div>
    <label class="mb-2 block text-sm font-medium text-slate-700">Amount</label>
    <input type="number" step="0.01" min="0" name="amount" value="{{ old('amount', $journey->amount) }}"
      placeholder="220.00"
      class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-slate-200">
  </div>

  <div>
    <label class="mb-2 block text-sm font-medium text-slate-700">
      From Location <span class="text-red-500">*</span>
    </label>
    <select name="from_location_id"
      class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-slate-200">
      <option value="">Choose a source</option>
      @foreach ($locations as $location)
        <option value="{{ $location->id }}" @selected((string) old('from_location_id', $journey->from_location_id) === (string) $location->id)>
          {{ $location->name }}
        </option>
      @endforeach
    </select>
  </div>

  <div>
    <label class="mb-2 block text-sm font-medium text-slate-700">
      To Location <span class="text-red-500">*</span>
    </label>
    <select name="to_location_id"
      class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-slate-200">
      <option value="">Choose a destination</option>
      @foreach ($locations as $location)
        <option value="{{ $location->id }}" @selected((string) old('to_location_id', $journey->to_location_id) === (string) $location->id)>
          {{ $location->name }}
        </option>
      @endforeach
    </select>
  </div>

  <div>
    <label class="mb-2 block text-sm font-medium text-slate-700">Departure Time</label>
    <input type="time" name="departure_time"
      value="{{ old('departure_time', $journey->departure_time ? substr($journey->departure_time, 0, 5) : '') }}"
      class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-slate-200">
  </div>

  <div>
    <label class="mb-2 block text-sm font-medium text-slate-700">Arrival Time</label>
    <input type="time" name="arrival_time"
      value="{{ old('arrival_time', $journey->arrival_time ? substr($journey->arrival_time, 0, 5) : '') }}"
      class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-slate-200">
  </div>

  <div>
    <label class="mb-2 block text-sm font-medium text-slate-700">Transport Type</label>
    <input type="text" name="transport_type" value="{{ old('transport_type', $journey->transport_type) }}"
      placeholder="Bus, Train, Flight, Cab"
      class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-slate-200">
  </div>

  <div>
    <label class="mb-2 block text-sm font-medium text-slate-700">Transport Class</label>
    <input type="text" name="transport_class" value="{{ old('transport_class', $journey->transport_class) }}"
      placeholder="Sleeper, CC, 2S, Volvo, Business"
      class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-slate-200">
    <p class="mt-2 text-sm text-slate-500">Use this for the subtype within the selected transport, like bus sleeper or train CC.</p>
  </div>

  <div>
    <label class="mb-2 block text-sm font-medium text-slate-700">Payment Mode</label>
    <input type="text" name="payment_mode" value="{{ old('payment_mode', $journey->payment_mode) }}"
      placeholder="Cash, UPI, Card"
      class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-slate-200">
  </div>

  <div class="md:col-span-2">
    <label class="mb-2 block text-sm font-medium text-slate-700">Notes</label>
    <textarea name="notes" rows="4"
      class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-slate-200">{{ old('notes', $journey->notes) }}</textarea>
  </div>

  <div class="flex items-center gap-3 md:col-span-2">
    <input type="checkbox" id="is_destination_day" name="is_destination_day"
      value="1" {{ old('is_destination_day', $journey->is_destination_day) ? 'checked' : '' }}
      class="h-4 w-4 rounded border-slate-300">
    <label for="is_destination_day" class="text-sm text-slate-700">
      Journey date belongs to the destination location
    </label>
  </div>

  <div class="md:col-span-2">
    <label class="mb-2 block text-sm font-medium text-slate-700">Attachments</label>
    <input id="attachments" type="file" name="attachments[]" multiple
      class="w-full rounded-lg border border-slate-300 px-4 py-3 file:mr-4 file:rounded-md file:border-0 file:bg-slate-900 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white">
    <p class="mt-2 text-sm text-slate-500">You can upload multiple files. Supported: JPG, PNG, WEBP, PDF, DOC, DOCX. Max 5 MB each.</p>
    <div id="selected-attachments" class="mt-3 text-sm text-slate-600"></div>
  </div>
</div>

@if ($journey->exists && $journey->relationLoaded('attachments') && $journey->attachments->isNotEmpty())
  <div class="mt-8">
    <h3 class="text-lg font-semibold text-slate-800">Existing Attachments</h3>

    <div class="mt-4 space-y-3">
      @foreach ($journey->attachments as $attachment)
        <div class="flex flex-col gap-3 rounded-2xl border border-slate-200 bg-slate-50 p-4 md:flex-row md:items-center md:justify-between">
          <div>
            <p class="font-medium text-slate-700">{{ $attachment->file_name }}</p>
            <p class="text-sm text-slate-500">
              {{ $attachment->mime_type ?: 'Unknown type' }}
              @if ($attachment->readable_file_size)
                • {{ $attachment->readable_file_size }}
              @endif
            </p>
          </div>

          <form action="{{ route('admin.journeys.attachments.destroy', [$journey, $attachment]) }}" method="POST"
            onsubmit="return confirm('Delete this attachment?')">
            @csrf
            @method('DELETE')

            <button type="submit"
              class="rounded-lg bg-red-500 px-4 py-2 text-sm font-semibold text-white hover:bg-red-600">
              Delete Attachment
            </button>
          </form>
        </div>
      @endforeach
    </div>
  </div>
@endif

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('attachments');
    const preview = document.getElementById('selected-attachments');

    if (!input || !preview) {
      return;
    }

    input.addEventListener('change', function() {
      if (!input.files.length) {
        preview.innerHTML = '';
        return;
      }

      preview.innerHTML = '';

      Array.from(input.files).forEach(function(file) {
        const item = document.createElement('div');
        item.className = 'rounded-lg bg-slate-100 px-3 py-2';
        item.textContent = file.name;
        preview.appendChild(item);
      });
    });
  });
</script>
