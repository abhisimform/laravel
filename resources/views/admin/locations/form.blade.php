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
      Name <span class="text-red-500">*</span>
    </label>
    <input type="text" name="name" value="{{ old('name', $location->name) }}"
      class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-slate-200">
  </div>

  <div>
    <label class="mb-2 block text-sm font-medium text-slate-700">
      Category <span class="text-red-500">*</span>
    </label>
    <input type="text" name="category" value="{{ old('category', $location->category) }}"
      placeholder="family_home, city, hostel, office"
      class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-slate-200">
  </div>

  <div>
    <label class="mb-2 block text-sm font-medium text-slate-700">City</label>
    <input type="text" name="city" value="{{ old('city', $location->city) }}"
      class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-slate-200">
  </div>

  <div>
    <label class="mb-2 block text-sm font-medium text-slate-700">State</label>
    <input type="text" name="state" value="{{ old('state', $location->state) }}"
      class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-slate-200">
  </div>

  <div class="md:col-span-2">
    <label class="mb-2 block text-sm font-medium text-slate-700">Tile Color</label>

    <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
      <input type="color" id="tile_color_picker" value="{{ old('tile_color', $location->tile_color ?: '#10b981') }}"
        class="h-12 w-20 cursor-pointer rounded-lg border border-slate-300 bg-white p-1">

      <input type="text" id="tile_color" name="tile_color"
        value="{{ old('tile_color', $location->tile_color ?: '#10b981') }}"
        class="w-full rounded-lg border border-slate-300 px-4 py-3 font-mono text-sm focus:outline-none focus:ring-2 focus:ring-slate-200 sm:max-w-40">

      <button type="button" id="random_tile_color"
        class="rounded-lg border border-slate-300 px-4 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-100">
        Random Color
      </button>
    </div>

    <p class="mt-2 text-sm text-slate-500">This color will fill the location days in the journey tiles view.</p>
  </div>

  <div class="md:col-span-2">
    <label class="mb-2 block text-sm font-medium text-slate-700">Notes</label>
    <textarea name="notes" rows="4"
      class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-slate-200">{{ old('notes', $location->notes) }}</textarea>
  </div>

  <div class="flex items-center gap-3 md:col-span-2">
    <input type="checkbox" id="is_home" name="is_home" value="1"
      {{ old('is_home', $location->is_home) ? 'checked' : '' }} class="h-4 w-4 rounded border-slate-300">
    <label for="is_home" class="text-sm text-slate-700">Mark this location as home</label>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const picker = document.getElementById('tile_color_picker');
    const input = document.getElementById('tile_color');
    const randomButton = document.getElementById('random_tile_color');

    if (!picker || !input || !randomButton) {
      return;
    }

    function normalizeColor(value) {
      return /^#[0-9A-Fa-f]{6}$/.test(value) ? value.toLowerCase() : '#10b981';
    }

    function setColor(value) {
      const color = normalizeColor(value);
      picker.value = color;
      input.value = color;
    }

    function randomColor() {
      const color = Math.floor(Math.random() * 0xffffff).toString(16).padStart(6, '0');
      return `#${color}`;
    }

    picker.addEventListener('input', function() {
      setColor(picker.value);
    });

    input.addEventListener('change', function() {
      setColor(input.value);
    });

    randomButton.addEventListener('click', function() {
      setColor(randomColor());
    });
  });
</script>
