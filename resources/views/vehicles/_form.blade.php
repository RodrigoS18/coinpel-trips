<div class="grid gap-[17px]">
    <x-input
        name="name"
        label="Nome de identificação"
        :value="$vehicle->name ?? null"
        maxlength="255"
        required
    />

    <x-input
        name="license_plate"
        label="Placa"
        :value="$vehicle->license_plate ?? null"
        maxlength="8"
        required
    />

    <x-input
        name="model"
        label="Modelo"
        :value="$vehicle->model ?? null"
        maxlength="255"
        required
    />

    <x-input
        name="chassis"
        label="Chassi"
        :value="$vehicle->chassis ?? null"
        maxlength="255"
        required
    />

    <x-input
        name="capacity"
        label="Capacidade de passageiros"
        :value="$vehicle->capacity ?? null"
        type="number"
        min="1"
        :max="\App\Models\Vehicle::MAX_CAPACITY"
        required
    />

    <x-input
        name="vehicle_type"
        label="Tipo de veículo"
        :value="$vehicle->vehicle_type ?? null"
        maxlength="255"
        required
    />

    @php
        $currentSeat = $vehicle->seat_type ?? null;
        $seatTypes = \App\Models\Vehicle::SEAT_TYPES;
        if ($currentSeat && ! in_array($currentSeat, $seatTypes, true)) {
            $seatTypes[] = $currentSeat;
        }
    @endphp
    <x-trip-select name="seat_type" label="Tipo de assento">
        @foreach ($seatTypes as $seat)
            <option value="{{ $seat }}" @selected(old('seat_type', $currentSeat) === $seat)>{{ $seat }}</option>
        @endforeach
    </x-trip-select>

    <x-input
        name="year"
        label="Ano"
        :value="$vehicle->year ?? null"
        type="number"
        required
    />
</div>

<fieldset class="mt-[30px] min-w-0">
    <legend class="sr-only">Comodidades</legend>

    @php
        // A ordem visual e a de tabulação seguem o Figma. Os rótulos vêm do model.
        $order = [
            'has_internet' => 1, 'has_toilet' => 2,
            'has_power_outlet' => 3, 'has_air_conditioning' => 4,
            'has_fridge' => 5, 'has_heating' => 6,
            'has_video' => 7,
        ];
        $options = collect($amenities)->sortBy(fn ($label, $key) => $order[$key] ?? 8);
    @endphp

    <div class="grid grid-cols-2 gap-x-2 gap-y-gutter sm:gap-x-5">
        @foreach ($options as $amenity => $label)
            <x-checkbox
                :name="$amenity"
                :label="$label"
                :icon="asset('images/' . $amenity . '.svg')"
                :checked="$vehicle->{$amenity} ?? false"
            />
        @endforeach
    </div>
</fieldset>
