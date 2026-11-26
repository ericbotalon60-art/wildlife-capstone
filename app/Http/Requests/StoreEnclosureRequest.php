<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEnclosureRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('enclosures', 'name')],
            'description' => ['nullable', 'string', 'max:2000'],
            'latitude' => ['required', 'numeric', 'between:13.156,13.160'],
            'longitude' => ['required', 'numeric', 'between:123.729,123.732'],
            'status' => ['required', Rule::in(['open', 'closed', 'maintenance'])],
        ];
    }
}
