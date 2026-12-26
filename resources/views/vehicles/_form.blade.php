            <x-input
                name="name"
                label="Nome"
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
                name="capacity"
                label="Capacidade de passageiros"
                :value="$vehicle->capacity ?? null"
                type="number"
                min="1"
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
                name="vehicle_type"
                label="Tipo de veículo"
                :value="$vehicle->vehicle_type ?? null"
                maxlength="255"
                required
            />

            <x-input
                name="seat_type"
                label="Tipo de assento"
                :value="$vehicle->seat_type ?? null"
                maxlength="255"
                required
            />

            <x-input
                name="year"
                label="Ano"
                :value="$vehicle->year ?? null"
                type="number"
                required
            />
            
            <fieldset>
                <legend>Comodidades</legend>

                @foreach ($amenities as $amenity => $label)
                    <x-checkbox
                        :name="$amenity"
                        :label="$label"
                        :checked="$vehicle->{$amenity} ?? false"
                    />
                @endforeach
            </fieldset>