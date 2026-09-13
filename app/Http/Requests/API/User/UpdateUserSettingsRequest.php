<?php

namespace App\Http\Requests\API\User;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'lang_ids'             => ['nullable', 'array'],
            'lang_ids.*'           => ['integer', 'exists:languages,id'],
            'budget'               => ['nullable', 'integer', 'min:0'],
            'transportation_ids'   => ['nullable', 'array'],
            'transportation_ids.*' => ['integer', 'exists:transportations,id'],
        ];
    }
}
