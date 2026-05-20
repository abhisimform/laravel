<?php

namespace App\Http\Requests;

use App\Models\Blog;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BlogStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        // 1. AUTHORIZATION
        return true; // you can restrict admin-only here
    }

    protected function prepareForValidation()
    {
        // 2. INPUT NORMALIZATION
        $this->merge([
            'slug' => \Str::slug($this->title),
            'is_published' => filter_var($this->is_published, FILTER_VALIDATE_BOOLEAN),
        ]);
    }

    public function rules(): array
    {
        return [
            // basic validation
            'title' => [
                'required',
                'min:5',
                'max:100',
            ],

            'content' => [
                'required',
                'min:20',
            ],

            // conditional validation (draft vs publish)
            'is_published' => ['required', 'boolean'],

            'published_at' => [
                Rule::requiredIf($this->is_published),
                'date',
                'after_or_equal:now'
            ],

            // DB validation (IMPORTANT REAL CASE)
            'slug' => [
                'required',
                Rule::unique('blogs', 'slug')
            ],
        ];
    }

    public function withValidator($validator)
    {
        // 3. CUSTOM CROSS-FIELD + DB LOGIC

        $validator->after(function ($validator) {

            // BUSINESS RULE 1: no "admin" title allowed
            if (strtolower($this->title) === 'admin') {
                $validator->errors()->add(
                    'title',
                    'This title is not allowed.'
                );
            }

            // BUSINESS RULE 2: prevent duplicate draft spam
            if (!$this->is_published) {
                $draftCount = Blog::where('is_published', false)
                    ->where('title', $this->title)
                    ->count();

                if ($draftCount >= 3) {
                    $validator->errors()->add(
                        'title',
                        'Too many drafts with same title.'
                    );
                }
            }
        });
    }

    protected function passedValidation()
    {
        // 4. FINAL CLEANUP AFTER VALIDATION SUCCESS

        $this->merge([
            'title' => ucfirst($this->title),
        ]);
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Title is required',
            'content.required' => 'Content is required',
            'published_at.required' => 'Publish date required when publishing',
        ];
    }

    public function attributes(): array
    {
        return [
            'published_at' => 'publish date'
        ];
    }
}
