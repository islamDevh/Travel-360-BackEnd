<?php

namespace App\Http\Requests\API\Booking;

use Illuminate\Foundation\Http\FormRequest;

class FilterPoiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
        ];
    }
}
