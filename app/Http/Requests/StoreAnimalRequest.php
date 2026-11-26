<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAnimalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array($this->user()?->role, ['admin', 'staff'], true);
    }

    public function rules(): array
    {
        return [
            'enclosure_id' => ['required', 'integer', 'exists:enclosures,id'],
            'common_name' => ['required', 'string', 'max:255'],
            'scientific_name' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'diet' => ['nullable', 'string', 'max:255'],
            'habitat' => ['nullable', 'string', 'max:255'],
            'conservation_status' => ['nullable', 'string', 'max:32'],
            'cover_emoji' => ['required', 'string', 'max:16'],
            'is_published' => ['nullable', 'boolean'],
        ];
    }
}
