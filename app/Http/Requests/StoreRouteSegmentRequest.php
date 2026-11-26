<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreRouteSegmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'from_node_id' => ['required', 'integer', 'exists:route_nodes,id', 'different:to_node_id'],
            'to_node_id' => ['required', 'integer', 'exists:route_nodes,id'],
            'name' => ['nullable', 'string', 'max:120'],
            'geometry' => ['nullable', 'json'],
            'is_bidirectional' => ['nullable', 'boolean'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->has('geometry') || blank($this->input('geometry'))) {
                    return;
                }

                $points = json_decode((string) $this->input('geometry'), true);
                $isValid = is_array($points) && count($points) >= 2;

                foreach ($points ?? [] as $point) {
                    $isValid = $isValid
                        && is_array($point)
                        && count($point) === 2
                        && is_numeric($point[0])
                        && is_numeric($point[1])
                        && $point[0] >= 13.156 && $point[0] <= 13.160
                        && $point[1] >= 123.729 && $point[1] <= 123.732;
                }

                if (! $isValid) {
                    $validator->errors()->add('geometry', 'Draw a valid route inside the park map.');
                }
            },
        ];
    }
}
