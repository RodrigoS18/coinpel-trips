@php
    $licensed = (bool) old('has_driver_license', $driver->has_driver_license ?? false);
    $states = ['AC', 'AL', 'AP', 'AM', 'BA', 'CE', 'DF', 'ES', 'GO', 'MA', 'MT', 'MS', 'MG',
        'PA', 'PB', 'PR', 'PE', 'PI', 'RJ', 'RN', 'RS', 'RO', 'RR', 'SC', 'SP', 'SE', 'TO'];
@endphp

<form data-driver-form method="POST" enctype="multipart/form-data"
    action="{{ $driver ? route('drivers.update', $driver) : route('drivers.store') }}"
    class="flex flex-1 flex-col gap-6">
    @csrf
    @if ($driver)
        @method('PUT')
    @endif

    <fieldset class="driver-fields">
        <legend>Dados pessoais</legend>
        <x-input name="name" label="Nome completo" :value="$driver?->name" maxlength="255" autocomplete="name" required />
        <x-input name="birth_date" label="Data de nascimento" type="date" :value="$driver?->birth_date"
            :max="now()->subDay()->toDateString()" autocomplete="bday" required />
        <x-input name="registration_number" label="Matrícula" :value="$driver?->registration_number" maxlength="255" required />
        <x-input name="cpf" label="CPF" :value="$driver?->cpf" inputmode="numeric" pattern="[0-9]{11}"
            placeholder="11 dígitos" title="Informe os 11 dígitos do CPF" required />
        <x-input name="rg" label="RG" :value="$driver?->rg" maxlength="255" required />
    </fieldset>

    <fieldset class="driver-fields">
        <legend>Endereço</legend>
        <x-input name="zip_code" label="CEP" :value="$driver?->zip_code" inputmode="numeric" pattern="[0-9]{8}"
            placeholder="8 dígitos" title="Informe os 8 dígitos do CEP" autocomplete="postal-code" required />
        <x-input name="street" label="Logradouro" :value="$driver?->street" maxlength="255" autocomplete="address-line1" required />
        <x-input name="address_number" label="Número" :value="$driver?->address_number" maxlength="255" required />

        <div class="grid grid-cols-2 gap-5">
            <x-input name="city" label="Cidade" :value="$driver?->city" maxlength="255" autocomplete="address-level2" required />
            <x-input name="state" label="Estado (UF)" :value="$driver?->state" list="states" minlength="2"
                maxlength="2" autocapitalize="characters" autocomplete="address-level1" required />
            <datalist id="states">
                @foreach ($states as $state)
                    <option value="{{ $state }}"></option>
                @endforeach
            </datalist>
        </div>
    </fieldset>

    <fieldset class="driver-fields">
        <legend>Contato</legend>
        <x-input name="email" label="E-mail" type="email" :value="$driver?->email" maxlength="255" autocomplete="email" required />
        <x-input name="phone" label="Telefone" type="tel" :value="$driver?->phone" maxlength="20" autocomplete="tel" required />
    </fieldset>

    <fieldset class="driver-fields">
        <legend>CNH</legend>
        <div class="grid grid-cols-2 items-start gap-x-5 gap-y-7">
            <div>
                <label for="has_driver_license" class="mb-2.5 block text-sm text-data">Possui CNH?</label>
                <div class="relative">
                    <select id="has_driver_license" name="has_driver_license" required
                        @error('has_driver_license') aria-invalid="true" aria-describedby="license-error" @enderror
                        class="min-h-11 w-full appearance-none rounded-control border border-divider bg-white px-4
                            aria-invalid:border-red-600 lg:min-h-control lg:text-sm">
                        <option value="0" @selected(! $licensed)>Não</option>
                        <option value="1" @selected($licensed)>Sim</option>
                    </select>
                    <img src="{{ asset('images/select-arrow.svg') }}" alt=""
                        class="pointer-events-none absolute top-1/2 right-5 -translate-y-1/2 rotate-90">
                </div>
                @error('has_driver_license')
                    <p id="license-error" class="mt-1 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>

            {{-- O Request aceita outras categorias. A lista apenas sugere valores. --}}
            <div data-license-fields>
                <x-input name="license_category" label="Categoria" :value="$driver?->license_category" list="categories" maxlength="255" />
                <datalist id="categories">
                    @foreach (['A', 'B', 'C', 'D', 'E', 'AB', 'AC', 'AD', 'AE'] as $category)
                        <option value="{{ $category }}"></option>
                    @endforeach
                </datalist>
                <div class="col-span-full">
                    <x-input name="license_number" label="Número da CNH" :value="$driver?->license_number" maxlength="255" />
                </div>
                <div class="col-span-full">
                    <x-input name="license_expiration_date" label="Validade" type="date" :value="$driver?->license_expiration_date" />
                </div>
                <p class="col-span-full text-sm text-data">Categoria, número e validade são obrigatórios para quem possui CNH.</p>
            </div>
        </div>
    </fieldset>

    <fieldset class="min-w-0">
        <legend class="mb-3 font-medium">Foto de perfil</legend>
        <input type="file" id="profile_photo" name="profile_photo"  data-max-size-mb="{{ \App\Models\Driver::MAX_PHOTO_SIZE_MB }}" accept="image/jpeg,image/png,image/webp"
            class="peer mb-2 w-full text-sm" aria-describedby="photo-info photo-status @error('profile_photo') photo-error @enderror"
            @error('profile_photo') aria-invalid="true" @enderror>
        <label for="profile_photo" class="mx-auto flex w-fit cursor-pointer flex-col items-center gap-3 rounded-control
            font-medium text-primary underline peer-focus-visible:outline-2 peer-focus-visible:outline-offset-4">
            <x-driver-photo :driver="$driver" large>
                <img hidden data-photo-preview class="absolute inset-0 size-full bg-white object-cover" alt="">
                <img src="{{ asset('images/photo-overlay.svg') }}" alt="" class="absolute">
                <img src="{{ asset('images/camera.svg') }}" alt="" class="absolute">
            </x-driver-photo>
            {{ $driver?->profile_photo_path ? 'Atualizar foto' : 'Escolher foto' }}
        </label>
        <p id="photo-info" class="mt-2 text-center text-sm text-data">
            Opcional · JPG, PNG ou WebP de até {{ \App\Models\Driver::MAX_PHOTO_SIZE_MB }} MB.
            @if ($errors->any())
                Se você escolheu uma foto, selecione o arquivo novamente.
            @endif
        </p>
        <p id="photo-status" role="status" class="text-center text-sm wrap-anywhere empty:hidden"></p>
        <button type="button" hidden data-clear-photo class="mx-auto block min-h-11 text-sm text-primary underline">
            Desfazer seleção
        </button>
        @error('profile_photo')
            <p id="photo-error" class="mt-1 text-center text-sm text-red-700">{{ $message }}</p>
        @enderror
    </fieldset>

    <div class="mt-auto grid gap-gutter pt-2 lg:-mx-[5px]">
        <button type="submit" class="primary-button max-lg:min-h-12">
            {{ $driver ? 'Salvar alterações' : 'Finalizar cadastro' }}
        </button>
        <a href="{{ route('drivers.index') }}" data-panel-close class="secondary-button">Cancelar</a>
    </div>
</form>
