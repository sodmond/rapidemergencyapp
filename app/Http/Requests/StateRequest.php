<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth('web')->check();
    }

    public function rules(): array
    {
        $stateId = $this->route('id');

        return [
            'name' => ['required', 'string', 'min:2', 'max:255', Rule::unique('states', 'name')->ignore($stateId)],
            'status' => ['required', 'boolean'],
        ];
    }
}
