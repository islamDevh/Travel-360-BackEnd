<?php

namespace App\Http\Requests\API\Booking;

use Illuminate\Foundation\Http\FormRequest;

class StoreGuideActivityBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'guide_activity_id' => ['required', 'integer', 'exists:guide_activities,id'],
            'notes'             => ['nullable', 'string', 'max:1000'],
        ];
    }
}
