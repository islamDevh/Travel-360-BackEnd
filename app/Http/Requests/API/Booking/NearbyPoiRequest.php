<?php

namespace App\Http\Requests\API\Booking;

use Illuminate\Foundation\Http\FormRequest;

class NearbyPoiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'lat'   => ['required', 'numeric', 'between:-90,90'],
            'lng'   => ['required', 'numeric', 'between:-180,180'],
            'limit' => ['nullable', 'integer', 'min:1', 'max:100'],
        ];
    }
}
