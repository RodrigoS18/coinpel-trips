<?php

namespace App\Http\Requests;

use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class ChangePasswordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'current_password' => [
                'bail',
                'required',
                'string',
                'current_password',
            ],

            'password' => [
                'bail',
                'required',
                'string',
                'confirmed',
                'different:current_password',
                Password::min(15),
                'max:64',

                function (string $attribute, mixed $value, Closure $fail): void {
                    if (strlen($value) > 72) {
                        $fail('A senha não pode ultrapassar 72 bytes.');
                    }
                },
            ],
        ];
    }
}
