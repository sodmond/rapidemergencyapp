<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LcdaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth('web')->check();
    }

    public function rules(): array
    {
        $lcdaId = $this->route('id');

        return [
            'city_id' => ['required', 'integer', 'exists:cities,id'],
            'name' => [
                'required',
                'string',
                'min:2',
                'max:255',
                Rule::unique('lcdas', 'name')->ignore($lcdaId)->where(fn ($query) => $query->where('city_id', $this->city_id)),
            ],
            'status' => ['required', 'boolean'],
        ];
    }
}
