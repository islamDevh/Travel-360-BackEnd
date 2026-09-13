<?php

namespace App\Http\Requests\API\Guide;

use Illuminate\Foundation\Http\FormRequest;

class StoreGuideActivityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'activity_id' => ['required', 'integer', 'exists:activities,id'],
            'price'       => ['required', 'numeric', 'min:0'],
        ];
    }
}
