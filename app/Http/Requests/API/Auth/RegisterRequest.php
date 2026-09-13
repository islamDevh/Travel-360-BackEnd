<?php

namespace App\Http\Requests\API\Auth;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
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
    protected function prepareForValidation(): void
    {
        $this->merge([
            'type'      => 'user',
            'full_name' => $this->first_name . ' ' . $this->last_name,
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'registered_by' => ['required', 'in:email,phone'],
            'type'          => ['required', 'in:user'],
            'first_name'    => ['required', 'string', 'max:255'],
            'last_name'     => ['required', 'string', 'max:255'],
            'full_name'     => ['required', 'string', 'max:255'],
            'email'         => ['required_if:registered_by,email', 'string', 'email', 'unique:users,email'],
            'phone'         => ['required_if:registered_by,phone', 'string', 'regex:/^\+[1-9]\d{6,14}$/', 'unique:users,phone'],
            'password'      => ['required', 'string', 'confirmed', 'min:8'],
            'fcm_token'     => ['required', 'string'],
            'device_type'   => ['required', 'string', 'in:android,ios'],
        ];
    }
}
