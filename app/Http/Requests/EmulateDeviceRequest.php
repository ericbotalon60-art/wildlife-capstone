<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EmulateDeviceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'device_id' => ['required', 'integer', 'exists:devices,id'],
            'temperature' => ['required', 'numeric', 'between:0,60'],
            'humidity' => ['required', 'numeric', 'between:0,100'],
            'water_level' => ['required', 'numeric', 'between:0,100'],
            'light' => ['required', 'numeric', 'between:0,80000'],
            'battery_pct' => ['required', 'integer', 'between:0,100'],
        ];
    }
}
