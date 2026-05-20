<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ValidationPracticeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'email' => strtolower($this->email ?? ''),
        ]);
    }

    public function rules(): array
    {
        return [

            /*
            |--------------------------------------------------------------------------
            | METHOD 1 — required_if
            |--------------------------------------------------------------------------
            */

            'flag' => 'required|boolean',

            'title' => [
                'sometimes',
                'required_if:flag,1',
                'min:3'
            ],

            /*
            |--------------------------------------------------------------------------
            | METHOD 2 — Rule::requiredIf
            |--------------------------------------------------------------------------
            */

            'advanced_title' => [
                Rule::requiredIf(
                    $this->boolean('advanced_flag')
                ),
                'nullable',
                'min:5'
            ],

            /*
            |--------------------------------------------------------------------------
            | METHOD 3 — sometimes
            |--------------------------------------------------------------------------
            */

            'sometimes_field' => 'sometimes|min:5',

            /*
            |--------------------------------------------------------------------------
            | METHOD 4 — exclude_if
            |--------------------------------------------------------------------------
            */

            'excluded_title' => 'exclude_if:exclude_flag,1|required|min:3',

            'exclude_flag' => 'required|boolean',

            /*
            |--------------------------------------------------------------------------
            | METHOD 5 — required_unless
            |--------------------------------------------------------------------------
            */

            'unless_title' => 'required_unless:status,draft|min:3',

            /*
            |--------------------------------------------------------------------------
            | METHOD 6 — required_with
            |--------------------------------------------------------------------------
            */

            'password' => 'required_with:email|min:6',

            'email' => 'nullable|email',

            /*
            |--------------------------------------------------------------------------
            | METHOD 7 — required_without
            |--------------------------------------------------------------------------
            */

            'phone' => 'required_without:contact_email',

            'contact_email' => 'nullable|email',

            /*
            |--------------------------------------------------------------------------
            | METHOD 8 — required_without_all
            |--------------------------------------------------------------------------
            */

            'backup_phone' => 'required_without_all:github,linkedin',

            'github' => 'nullable|url',

            'linkedin' => 'nullable|url',

            /*
            |--------------------------------------------------------------------------
            | METHOD 9 — prohibited_if
            |--------------------------------------------------------------------------
            */

            'secret_field' => 'prohibited_if:is_public,1',

            'is_public' => 'required|boolean',

            /*
            |--------------------------------------------------------------------------
            | METHOD 10 — present_if
            |--------------------------------------------------------------------------
            */

            'present_title' => 'present_if:present_flag,1',

            'present_flag' => 'required|boolean',

            /*
            |--------------------------------------------------------------------------
            | METHOD 11 — Conditional Arrays
            |--------------------------------------------------------------------------
            */

            'items' => 'nullable|array',

            'items.*.type' => 'required_with:items',

            'items.*.discount' => [
                'nullable',
                Rule::requiredIf(function () {

                    if (!$this->items) {
                        return false;
                    }

                    foreach ($this->items as $item) {

                        if (($item['type'] ?? null) === 'sale') {
                            return true;
                        }
                    }

                    return false;
                })
            ],
        ];
    }

    public function withValidator($validator)
    {
        /*
        |--------------------------------------------------------------------------
        | METHOD 3 EXTRA — sometimes()
        |--------------------------------------------------------------------------
        */

        $validator->sometimes(
            'sometimes_field',
            'required',
            function ($input) {
                return $input->flag == true;
            }
        );

        /*
        |--------------------------------------------------------------------------
        | AFTER VALIDATION HOOK
        |--------------------------------------------------------------------------
        */

        $validator->after(function ($validator) {

            if ($this->title === 'admin') {

                $validator->errors()->add(
                    'title',
                    'admin is not allowed.'
                );
            }
        });
    }

    public function messages(): array
    {
        return [

            'title.required_if' =>
            'Title required when flag=true',

            'advanced_title.required' =>
            'Advanced title required.',

            'excluded_title.required' =>
            'Excluded title required.',

            'unless_title.required_unless' =>
            'Title required unless status=draft',

            'password.required_with' =>
            'Password required when email exists.',

            'phone.required_without' =>
            'Phone required when contact email missing.',

            'backup_phone.required_without_all' =>
            'Backup phone required if github and linkedin both missing.',

            'secret_field.prohibited_if' =>
            'Secret field not allowed when public.',

            'present_title.present_if' =>
            'Present title field must exist.',

        ];
    }
}
