<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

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

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $driver = $this->route('driver');

                $trips = $driver->trips()->ongoingOrUpcoming();

                // Impede a remoção da CNH com viagens em aberto.
                if (! $this->boolean('has_driver_license')) {
                    if ($trips->exists()) {
                        $validator->errors()->add(
                            'has_driver_license',
                            'O motorista possui viagens agendadas ou em andamento.'
                        );
                    }

                    return;
                }

                $expirationDate = $this->date('license_expiration_date');

                if (! $expirationDate) {
                    $validator->errors()->add(
                        'license_expiration_date',
                        'Informe a validade da CNH.'
                    );

                    return;
                }

                // Verifica se a CNH permanece válida até a última chegada.
                if ($trips->whereDate('arrival_at', '>', $expirationDate)->exists()) {
                    $validator->errors()->add(
                        'license_expiration_date',
                        'A CNH deve permanecer válida até a conclusão das viagens vinculadas.'
                    );
                }
            },
        ];
    }
}
