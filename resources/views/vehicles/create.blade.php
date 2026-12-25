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
            <label for="name">Nome:</label>
            <input
                type="text"
                id="name"
                name="name"
                maxlength="255"
                value="{{ old('name') }}"
                required
            >

            @error('name')
                <p>{{ $message }}</p>
            @enderror

            <label for="license_plate">Placa:</label>
            <input
                type="text"
                id="license_plate"
                name="license_plate"
                maxlength="8"
                value="{{ old('license_plate') }}"
                required
            >

            @error('license_plate')
                <p>{{ $message }}</p>
            @enderror

            <label for="model">Modelo:</label>
            <input
                type="text"
                id="model"
                name="model"
                maxlength="255"
                value="{{ old('model') }}"
                required
            >
            
            @error('model')
                <p>{{ $message }}</p>
            @enderror

            <label for="capacity">Capacidade de passageiros:</label>
            <input
                type="number"
                id="capacity"
                name="capacity"
                min="1"
                value="{{ old('capacity') }}"
                required
            >

            @error('capacity')
                <p>{{ $message }}</p>
            @enderror

            <label for="has_internet">Tem internet?</label>
            <input
                type="checkbox"
                id="has_internet"
                name="has_internet"
                value="1"
                @checked(old('has_internet'))
            >

            @error('has_internet')
                <p>{{ $message }}</p>
            @enderror

            <button type="submit">
                Cadastrar
            </button>
        </form>
    </main>
</body>
</html>