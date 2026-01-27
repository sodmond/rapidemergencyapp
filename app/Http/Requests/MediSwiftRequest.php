<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MediSwiftRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth('web')->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'hospital_name' => ['required', 'min:3', 'max:255', 'string'],
            'emergency_phone' => ['required', 'numeric' ],
            'hospital_email' => ['nullable', 'min:3', 'max:255', 'email:rfc.dns'],
            'team_name' => ['required', 'min:3', 'max:255', 'string'],
            'team_phone' => ['nullable', 'numeric'],
            'state' => ['required', 'integer'],
            'lga' => ['required', 'integer'],
            'lcda' => ['required', 'integer'],
            'address' => ['required', 'min:3', 'max:255', 'string'],
            'agreement' => ['nullable', 'mimes:pdf', 'max:10240'],
        ];
    }
}
