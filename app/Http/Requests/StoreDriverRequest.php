<?php

namespace App\Http\Requests;

use App\Models\Driver;
use Illuminate\Foundation\Http\FormRequest;

class StoreDriverRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (! $this->boolean('has_driver_license')) {
            $this->merge([
                'license_category' => null,
                'license_number' => null,
                'license_expiration_date' => null,
            ]);
        }
    }

    public function rules(): array
    {
        return [
            // Dados pessoais
            'name' => ['required', 'string', 'max:255'],
            'birth_date' => ['required', 'date', 'before:today'],
            'registration_number' => ['required', 'string', 'max:255', 'unique:drivers,registration_number'],
            'cpf' => ['required', 'string', 'digits:11', 'unique:drivers,cpf'],
            'rg' => ['required', 'string', 'max:255'],

            // Endereço
            'zip_code' => ['required', 'string', 'digits:8'],
            'street' => ['required', 'string', 'max:255'],
            'address_number' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'state' => ['required', 'string', 'size:2'],

            // Contato
            'email' => ['required', 'email', 'max:255', 'unique:drivers,email'],
            'phone' => ['required', 'string', 'max:20'],

            // Habilitação
            'has_driver_license' => ['required', 'boolean'],

            'license_category' => [
                'nullable',
                'required_if_accepted:has_driver_license',
                'string',
                'max:255',
            ],

            'license_number' => [
                'nullable',
                'required_if_accepted:has_driver_license',
                'string',
                'max:255',
                'unique:drivers,license_number',
            ],

            'license_expiration_date' => [
                'nullable',
                'required_if_accepted:has_driver_license',
                'date',
            ],

            // Foto de perfil
            'profile_photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:'.(Driver::MAX_PHOTO_SIZE_MB * 1024),
            ],
        ];
    }
}
