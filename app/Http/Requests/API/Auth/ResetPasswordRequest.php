<?php

namespace App\Http\Requests\API\Auth;

use Illuminate\Foundation\Http\FormRequest;

class ResetPasswordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'registered_by' => ['required', 'in:email,phone'],
            'email'         => ['required_if:registered_by,email', 'string', 'email'],
            'phone'         => ['required_if:registered_by,phone', 'string', 'regex:/^\+[1-9]\d{6,14}$/'],
            'otp'           => ['required', 'string'],
            'password'      => ['required', 'string', 'min:8', 'confirmed'],
        ];
    }
}
