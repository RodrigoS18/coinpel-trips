<x-layouts.app title="Detalhes do motorista">
    @php
        $editUrl = route('drivers.edit', $driver);
        $sections = [
            'name' => ['Dados pessoais', [
                'Nome' => $driver->name,
                'Data de nascimento' => date('d/m/Y', strtotime($driver->birth_date)),
                'Matrícula' => $driver->registration_number,
                'CPF' => preg_replace('/^(\d{3})(\d{3})(\d{3})(\d{2})$/', '$1.$2.$3-$4', $driver->cpf),
                'RG' => $driver->rg,
            ]],
            'zip_code' => ['Endereço', [
                'CEP' => preg_replace('/^(\d{5})(\d{3})$/', '$1-$2', $driver->zip_code),
                'Logradouro' => $driver->street,
                'Número' => $driver->address_number,
                'Cidade/Estado' => $driver->city . '/' . $driver->state,
            ]],
            'email' => ['Contato', [
                'E-mail' => $driver->email,
                'Telefone' => $driver->phone,
            ]],
            'has_driver_license' => ['CNH', $driver->has_driver_license ? [
                'Categoria' => $driver->license_category,
                'Número' => $driver->license_number,
                'Validade' => $driver->license_expiration_date
                    ? date('d/m/Y', strtotime($driver->license_expiration_date)) : null,
            ] : ['Possui CNH' => 'Não']],
        ];
    @endphp

    <x-driver-panel title="Motorista" :driver="$driver">
        <section>
            <h2 class="mb-3 font-medium">Foto de perfil</h2>
            <div class="flex flex-col items-center">
                <x-driver-photo :driver="$driver" large />
                <a href="{{ $editUrl }}#profile_photo" id="edit-photo" data-panel-open
                    class="mt-1 inline-flex min-h-11 items-center text-sm font-medium text-primary underline">
                    Atualizar foto
                </a>
            </div>
        </section>

        @foreach ($sections as $field => [$title, $details])
            <section class="mt-4">
                <div class="flex items-center">
                    <h2 class="font-medium">{{ $title }}</h2>
                    <a href="{{ $editUrl }}#{{ $field }}" data-panel-open id="edit-{{ $field }}"
                        class="grid size-11 place-items-center rounded-control hover:bg-primary/5"
                        aria-label="Editar {{ $title }}">
                        <img src="{{ asset('images/edit-section.svg') }}" alt="">
                    </a>
                </div>
                <dl class="grid gap-3 text-sm text-data">
                    @foreach ($details as $label => $value)
                        <div class="wrap-anywhere">
                            <dt class="inline font-medium">{{ $label }}:</dt>
                            <dd class="inline">{{ $value ?? 'Não informado' }}</dd>
                        </div>
                    @endforeach
                </dl>
            </section>
        @endforeach

        <a href="{{ $editUrl }}" id="edit-driver" data-panel-open class="primary-button mt-8">Editar motorista</a>
    </x-driver-panel>
</x-layouts.app>
