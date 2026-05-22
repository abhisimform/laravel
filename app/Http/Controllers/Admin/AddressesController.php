<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Address\AddressUpdateRequest;
use App\Models\Address;

class AddressesController extends Controller
{
    public function index()
    {
        $addresses = Address::with('user')
            ->latest()
            ->paginate(10);

        return view('admin.addresses.index', compact('addresses'));
    }

    public function show(Address $address)
    {
        $address->load('user');

        return view('admin.addresses.show', compact('address'));
    }

    public function edit(Address $address)
    {
        $address->load('user');

        return view('admin.addresses.edit', compact('address'));
    }

    public function update(AddressUpdateRequest $request, Address $address)
    {
        $validated = $request->validated();
        $validated['is_default'] = (bool) ($validated['is_default'] ?? false);

        if ($validated['is_default']) {
            Address::where('user_id', $address->user_id)
                ->where('id', '!=', $address->id)
                ->update(['is_default' => false]);
        }

        $address->update($validated);

        if (!Address::where('user_id', $address->user_id)->where('is_default', true)->exists()) {
            Address::where('id', $address->id)->update(['is_default' => true]);
        }

        return redirect()
            ->route('admin.addresses.index')
            ->with('success', 'Address updated successfully.');
    }

    public function destroy(Address $address)
    {
        $userId = $address->user_id;
        $wasDefault = $address->is_default;

        $address->delete();

        if ($wasDefault) {
            $nextAddress = Address::where('user_id', $userId)->latest()->first();

            if ($nextAddress) {
                $nextAddress->update(['is_default' => true]);
            }
        }

        return redirect()
            ->route('admin.addresses.index')
            ->with('success', 'Address deleted successfully.');
    }
}
