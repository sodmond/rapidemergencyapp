<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TowSwiftRequest extends FormRequest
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
            'name' => ['required', 'min:3', 'max:255', 'string'],
            'email' => ['required', 'min:3', 'max:255', 'email:rfc.dns'],
            'phone' => ['required', 'numeric' ],
            'phone_alt' => ['nullable', 'numeric'],
            'state' => ['required', 'integer'],
            'lga' => ['required', 'integer'],
            'lcda' => ['required', 'integer'],
            'vehicle_plate_no' => ['required', 'min:3', 'max:255', 'string'],
            'vehicle_image' => ['nullable', 'array', 'max:20'],
            'vehicle_image.*' => ['nullable', 'image', 'mimes:png,jpg,jpeg,bmp', 'max:51200', Rule::dimensions()->minWidth(300)->minHeight(300)],
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'vehicle_image.*.dimensions' => 'One of the vehicle image is small, you need to upload a bigger image',
        ];
    }
}
