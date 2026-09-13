<?php

namespace App\Http\Requests\API\Payment;

use Illuminate\Foundation\Http\FormRequest;

class CreateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'    => ['required', 'string', 'max:255'],
            'email'   => ['required', 'email', 'max:255'],
            'phone'   => ['required', 'string', 'regex:/^\+[1-9]\d{6,14}$/'],
            'city'    => ['required', 'string', 'max:100'],
            'state'   => ['required', 'string', 'max:100'],
            'country' => ['required', 'string', 'max:100'],
            'amount'  => ['required', 'numeric', 'min:0.01'],
        ];
    }
}
