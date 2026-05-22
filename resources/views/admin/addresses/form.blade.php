@if ($errors->any())
  <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
    <ul class="list-disc list-inside space-y-1">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

<div class="grid md:grid-cols-2 gap-6">
  <div>
    <label class="block text-sm font-medium text-gray-700 mb-2">User</label>
    <input type="text" value="{{ $address->user->name }} ({{ $address->user->email }})" readonly
      class="w-full bg-gray-100 border border-gray-300 rounded-lg px-4 py-3 cursor-not-allowed">
  </div>

  <div>
    <label class="block text-sm font-medium text-gray-700 mb-2">Title</label>
    <input type="text" name="title" value="{{ old('title', $address->title) }}"
      class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-yellow-500 focus:outline-none">
  </div>

  <div>
    <label class="block text-sm font-medium text-gray-700 mb-2">
      Full Name <span class="text-red-500">*</span>
    </label>
    <input type="text" name="full_name" value="{{ old('full_name', $address->full_name) }}"
      class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-yellow-500 focus:outline-none">
  </div>

  <div>
    <label class="block text-sm font-medium text-gray-700 mb-2">
      Phone <span class="text-red-500">*</span>
    </label>
    <input type="text" name="phone" value="{{ old('phone', $address->phone) }}"
      class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-yellow-500 focus:outline-none">
  </div>

  <div>
    <label class="block text-sm font-medium text-gray-700 mb-2">
      Postal Code <span class="text-red-500">*</span>
    </label>
    <input type="text" name="postal_code" value="{{ old('postal_code', $address->postal_code) }}"
      class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-yellow-500 focus:outline-none">
  </div>

  <div class="md:col-span-2">
    <label class="block text-sm font-medium text-gray-700 mb-2">
      Address Line 1 <span class="text-red-500">*</span>
    </label>
    <input type="text" name="address_line_1" value="{{ old('address_line_1', $address->address_line_1) }}"
      class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-yellow-500 focus:outline-none">
  </div>

  <div class="md:col-span-2">
    <label class="block text-sm font-medium text-gray-700 mb-2">Address Line 2</label>
    <input type="text" name="address_line_2" value="{{ old('address_line_2', $address->address_line_2) }}"
      class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-yellow-500 focus:outline-none">
  </div>

  <div>
    <label class="block text-sm font-medium text-gray-700 mb-2">
      City <span class="text-red-500">*</span>
    </label>
    <input type="text" name="city" value="{{ old('city', $address->city) }}"
      class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-yellow-500 focus:outline-none">
  </div>

  <div>
    <label class="block text-sm font-medium text-gray-700 mb-2">
      State <span class="text-red-500">*</span>
    </label>
    <input type="text" name="state" value="{{ old('state', $address->state) }}"
      class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-yellow-500 focus:outline-none">
  </div>

  <div>
    <label class="block text-sm font-medium text-gray-700 mb-2">
      Country <span class="text-red-500">*</span>
    </label>
    <input type="text" name="country" value="{{ old('country', $address->country) }}"
      class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-yellow-500 focus:outline-none">
  </div>

  <div class="flex items-center gap-3 pt-8">
    <input type="checkbox" id="is_default" name="is_default" value="1"
      {{ old('is_default', $address->is_default) ? 'checked' : '' }} class="h-4 w-4 rounded border-gray-300">
    <label for="is_default" class="text-sm text-gray-700">Set as default address</label>
  </div>
</div>
