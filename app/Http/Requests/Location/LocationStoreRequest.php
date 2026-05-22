<?php

namespace App\Http\Requests\Location;

use App\Http\Requests\Traits\SanitizesInput;
use Illuminate\Foundation\Http\FormRequest;

class LocationStoreRequest extends FormRequest
{
    use SanitizesInput;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|min:2|max:255',
            'city' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'category' => 'required|string|max:100',
            'is_home' => 'nullable|boolean',
            'tile_color' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'notes' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Location name is required.',
            'category.required' => 'Location category is required.',
            'tile_color.regex' => 'Tile color must be a valid hex color.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $tileColor = $this->sanitizeString($this->input('tile_color'));

        $this->merge([
            'name' => $this->sanitizeString($this->input('name')),
            'city' => $this->sanitizeString($this->input('city')),
            'state' => $this->sanitizeString($this->input('state')),
            'category' => $this->sanitizeString($this->input('category')),
            'notes' => $this->sanitizeString($this->input('notes')),
            'is_home' => $this->boolean('is_home'),
            'tile_color' => $tileColor ? strtolower($tileColor) : null,
        ]);
    }
}
