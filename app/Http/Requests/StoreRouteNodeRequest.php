<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRouteNodeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'type' => ['required', Rule::in(['entrance', 'junction', 'enclosure_entrance', 'landmark'])],
            'latitude' => ['required', 'numeric', 'between:13.156,13.160'],
            'longitude' => ['required', 'numeric', 'between:123.729,123.732'],
        ];
    }
}
