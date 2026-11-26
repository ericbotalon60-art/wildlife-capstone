<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AttachEnclosureRouteNodeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'route_node_id' => ['nullable', 'integer', 'exists:route_nodes,id'],
        ];
    }
}
