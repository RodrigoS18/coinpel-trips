<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Veículos</title>
</head>
<body>
    <main>
        <form action="/vehicles" method="POST">
            @csrf
            <h1>Dados do veículo</h1>
            <x-input
                name="name"
                label="Nome"
                maxlength="255"
                required
            />

            <x-input
                name="license_plate"
                label="Placa"
                maxlength="8"
                required
            />

            <x-input
                name="model"
                label="Modelo"
                maxlength="255"
                required
            />

            <x-input
                name="capacity"
                label="Capacidade de passageiros"
                type="number"
                min="1"
                required
            />
            <x-input
                name="chassis"
                label="Chassi"
                maxlength="255"
                required
            />

            <x-input
                name="vehicle_type"
                label="Tipo de veículo"
                maxlength="255"
                required
            />

            <x-input
                name="seat_type"
                label="Tipo de assento"
                maxlength="255"
                required
            />

            <x-input
                name="year"
                label="Ano"
                type="number"
                required
            />
            
            <fieldset>
                <legend>Comodidades</legend>

                @foreach ($amenities as $amenity => $label)
                    <x-checkbox
                        :name="$amenity"
                        :label="$label"
                    />
                @endforeach
            </fieldset>

            <button type="submit">
                Cadastrar
            </button>
        </form>
    </main>
</body>
</html>