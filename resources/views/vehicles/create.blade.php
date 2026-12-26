<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Veículos</title>
</head>
<body>
    <main>
        <h1>Dados do veículo</h1>

        <form action="{{ route('vehicles.store') }}" method="POST">
            @csrf

            @include('vehicles._form')

            <button type="submit">
                Cadastrar
            </button>
        </form>
    </main>
</body>
</html>