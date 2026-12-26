<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar veículo</title>
</head>
<body>
    <main>
        <h1>Editar veículo — {{ $vehicle->name }}</h1>

        <form action="{{route('vehicles.update', $vehicle)}}" method="POST">
            @csrf
            @method('PUT')

            @include('vehicles._form')

            <button type="submit">
                Salvar alterações
            </button>

            <a href="{{ route('vehicles.index') }}">Cancelar</a>
        </form>
    </main>
</body>
</html>