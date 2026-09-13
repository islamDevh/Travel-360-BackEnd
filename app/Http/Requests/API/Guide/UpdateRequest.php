<?php

namespace App\Http\Requests\API\Guide;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Prepare the data for validation.
     */
    public function prepareForValidation()
    {
        foreach ($this->all() as $key => $value) {
            if ($value == 'true' || $value == 'false') {
                $this->merge([$key => filter_var($value, FILTER_VALIDATE_BOOLEAN)]);
            }
        }
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'phone'                  => ['required', 'string', 'regex:/^\+[1-9]\d{6,14}$/'],
            'address'                => ['required', 'string', 'max:255'],
            'image'                  => ['nullable', 'image', 'max:8192'],
            'experience'             => ['required', 'string', 'max:1000'],
            'years_experience'       => ['required', 'integer', 'min:0'],
            'cv'                     => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:20480'],
            'langs'                  => ['required', 'array', 'min:1'],
            'langs.*'                => ['required', 'integer', 'exists:languages,id'],
            'has_car'                => ['nullable', 'boolean'],
            'car_type'               => ['required_if:has_car,true', 'nullable', 'string', 'max:100'],
            'driving_license'        => ['nullable', 'image', 'max:8192'],
            'driving_license_expiry' => ['required_if:has_car,true', 'nullable', 'date', 'after:today'],
            'car_number'             => ['required_if:has_car,true', 'nullable', 'string', 'max:50'],
            'country_id'             => ['required', 'integer', 'exists:countries,id'],
            'area_id'                => ['required', 'integer', 'exists:areas,id'],
        ];
    }
}
