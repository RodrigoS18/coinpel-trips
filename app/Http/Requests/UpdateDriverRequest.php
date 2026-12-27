<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdateDriverRequest extends StoreDriverRequest
{
    public function rules(): array
    {
        $driver = $this->route('driver');

        $rules = parent::rules();

        $rules['registration_number'] = [
            'required',
            'string',
            'max:255',
            Rule::unique('drivers', 'registration_number')->ignore($driver),
        ];

        $rules['cpf'] = [
            'required',
            'string',
            'digits:11',
            Rule::unique('drivers', 'cpf')->ignore($driver),
        ];

        $rules['email'] = [
            'required',
            'email',
            'max:255',
            Rule::unique('drivers', 'email')->ignore($driver),
        ];

        $rules['license_number'] = [
            'nullable',
            'required_if_accepted:has_driver_license',
            'string',
            'max:255',
            Rule::unique('drivers', 'license_number')->ignore($driver),
        ];

        return $rules;
    }
}
