<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth('web')->check();
    }

    public function rules(): array
    {
        $cityId = $this->route('id');

        return [
            'state_id' => ['required', 'integer', 'exists:states,id'],
            'name' => [
                'required',
                'string',
                'min:2',
                'max:255',
                Rule::unique('cities', 'name')->ignore($cityId)->where(fn ($query) => $query->where('state_id', $this->state_id)),
            ],
            'status' => ['required', 'boolean'],
        ];
    }
}
