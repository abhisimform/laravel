<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\Address\AddressStoreRequest;
use App\Http\Requests\Address\AddressUpdateRequest;
use App\Models\Address;

class AddressesController extends Controller
{
    public function index()
    {
        $addresses = auth()->user()
            ->addresses()
            ->latest()
            ->paginate(6);

        return view('user.addresses.index', compact('addresses'));
    }

    public function create()
    {
        return view('user.addresses.create');
    }

    public function store(AddressStoreRequest $request)
    {
        $validated = $this->validatedData($request->validated());

        if (!auth()->user()->addresses()->exists()) {
            $validated['is_default'] = true;
        }

        if ($validated['is_default']) {
            auth()->user()->addresses()->update(['is_default' => false]);
        }

        auth()->user()->addresses()->create($validated);

        return redirect()
            ->route('addresses.index')
            ->with('success', 'Address created successfully.');
    }

    public function show(Address $address)
    {
        $this->ensureOwnedAddress($address);

        return view('user.addresses.show', compact('address'));
    }

    public function edit(Address $address)
    {
        $this->ensureOwnedAddress($address);

        return view('user.addresses.edit', compact('address'));
    }

    public function update(AddressUpdateRequest $request, Address $address)
    {
        $this->ensureOwnedAddress($address);

        $validated = $this->validatedData($request->validated());

        if ($validated['is_default']) {
            auth()->user()->addresses()
                ->where('id', '!=', $address->id)
                ->update(['is_default' => false]);
        }

        $address->update($validated);

        if (!auth()->user()->addresses()->where('is_default', true)->exists()) {
            auth()->user()->addresses()
                ->where('id', $address->id)
                ->update(['is_default' => true]);
        }

        return redirect()
            ->route('addresses.index')
            ->with('success', 'Address updated successfully.');
    }

    public function destroy(Address $address)
    {
        $this->ensureOwnedAddress($address);

        $wasDefault = $address->is_default;

        $address->delete();

        if ($wasDefault) {
            $nextAddress = auth()->user()->addresses()->latest()->first();

            if ($nextAddress) {
                $nextAddress->update(['is_default' => true]);
            }
        }

        return redirect()
            ->route('addresses.index')
            ->with('success', 'Address deleted successfully.');
    }

    private function ensureOwnedAddress(Address $address): void
    {
        abort_unless($address->user_id === auth()->id(), 403);
    }

    private function validatedData(array $validated): array
    {
        $validated['is_default'] = (bool) ($validated['is_default'] ?? false);

        return $validated;
    }
}
