@php
    $tripType = old('trip_type', $trip?->trip_type);
    $vehicleId = old('vehicle_id', $trip?->vehicle_id);
    $driverId = old('driver_id', $trip?->driver_id);
    $missingOptions = $vehicles->isEmpty() || $drivers->isEmpty();
@endphp

<form data-trip-form method="POST" action="{{ $trip ? route('trips.update', $trip) : route('trips.store') }}"
    class="flex min-w-0 flex-1 flex-col gap-6">
    @csrf
    @if ($trip)
        @method('PUT')
    @endif

    @if ($missingOptions)
        <p role="alert" class="rounded-control bg-amber-50 p-3 text-sm text-amber-950">
            Para salvar, é necessário ter pelo menos um veículo e um motorista com CNH.
            @if ($vehicles->isEmpty())
                <a class="underline" href="{{ route('vehicles.create') }}">Cadastrar veículo</a>
            @endif
            @if ($drivers->isEmpty())
                <a class="underline" href="{{ route('drivers.create') }}">Cadastrar motorista</a>
            @endif
        </p>
    @endif

    <fieldset class="grid min-w-0 gap-4">
        <legend class="mb-3 font-medium">Informações da viagem</legend>
        <x-input name="name" label="Nome da viagem" :value="$trip?->name" maxlength="255" required />
        <x-trip-select name="trip_type" label="Finalidade da viagem">
            @foreach (\App\Models\Trip::TYPES as $type)
                <option value="{{ $type }}" @selected($tripType === $type)>{{ $type }}</option>
            @endforeach
        </x-trip-select>
        @if (is_string($tripType) && $tripType !== '' && ! in_array($tripType, \App\Models\Trip::TYPES, true))
            <p class="text-sm wrap-anywhere text-data">
                A finalidade anterior “{{ $tripType }}” não está na lista. Selecione uma opção disponível.
            </p>
        @endif
        <x-input name="origin" label="Origem" :value="$trip?->origin" maxlength="255" required />
        <x-input name="destination" label="Destino" :value="$trip?->destination" maxlength="255" required />
    </fieldset>

    <fieldset class="grid min-w-0 gap-4">
        <legend class="mb-3 font-medium">
            Datas e horários
            <x-trip-timezone />
        </legend>
        {{-- Os horários usam o fuso da aplicação, sem conversão pelo navegador. --}}
        <x-input name="departure_at" label="Partida" type="datetime-local" step="any" required
            :value="$trip?->departure_at->format('Y-m-d\TH:i:s')" class="min-w-0" />
        <x-input name="arrival_at" label="Chegada" type="datetime-local" step="any" required
            :value="$trip?->arrival_at->format('Y-m-d\TH:i:s')" class="min-w-0" />
    </fieldset>

    <fieldset class="grid min-w-0 gap-4">
        <legend class="mb-3 font-medium">Veículo e passagens</legend>
        <x-trip-select name="vehicle_id" label="Veículo">
            @foreach ($vehicles as $vehicle)
                <option value="{{ $vehicle->id }}" @selected((string) $vehicleId === (string) $vehicle->id)
                    data-info="Placa {{ $vehicle->license_plate }} · Modelo {{ $vehicle->model }} · Capacidade de {{ $vehicle->capacity }} passageiros">
                    {{ $vehicle->name }} - {{ $vehicle->vehicle_type }} · {{ $vehicle->license_plate }} ({{ $vehicle->capacity }} lugares)
                </option>
            @endforeach
        </x-trip-select>
        <x-input name="passenger_count" label="Número de passageiros" type="number" inputmode="numeric"
            :value="$trip?->passenger_count ?? 0" min="0" step="1" required />
        <x-input name="ticket_price" label="Valor da passagem avulsa (R$)" type="number" lang="pt-BR"
            :value="$trip?->ticket_price" inputmode="decimal" min="0" max="99999999.99" step="0.01" required />
    </fieldset>

    <x-trip-select name="driver_id" label="Motorista">
        @foreach ($drivers as $driver)
            @php
                $expiration = $driver->license_expiration_date
                    ? \Illuminate\Support\Carbon::parse($driver->license_expiration_date)->format('d/m/Y')
                    : 'não informada';
            @endphp
            <option value="{{ $driver->id }}" @selected((string) $driverId === (string) $driver->id)
                data-info="Matrícula {{ $driver->registration_number }} · CNH {{ $driver->license_category }} · Validade {{ $expiration }}">
                {{ $driver->name }} · {{ $driver->registration_number }}
            </option>
        @endforeach
    </x-trip-select>

    <div class="mt-auto grid gap-gutter pt-2">
        <button type="submit" @disabled($missingOptions) class="primary-button disabled:opacity-50">
            {{ $trip ? 'Salvar alterações' : 'Finalizar cadastro' }}
        </button>
        <a href="{{ route('trips.index') }}" data-panel-close class="secondary-button">Voltar</a>
    </div>
</form>
