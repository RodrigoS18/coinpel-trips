<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Veículos</title>
</head>
<body>
    <main>
        <header>
            <h1>Veículos</h1>

            <a href="{{ route('vehicles.create')}}">
                Cadastrar veículo
            </a>
        </header>

        @if (session('success'))
            <p role="status">{{ session('success') }}</p>
        @endif

        <table>
            <thead>
                <tr>
                    <th scope="col">Nome</th>
                    <th scope="col">Placa</th>
                    <th scope="col">Modelo</th>
                    <th scope="col">Capacidade</th>
                    <th scope="col">Ano</th>
                    <th scope="col">Ações</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($vehicles as $vehicle)
                    <tr>
                        <td>{{ $vehicle->name }}</td>
                        <td>{{ $vehicle->license_plate }}</td>
                        <td>{{ $vehicle->model }}</td>
                        <td>{{ $vehicle->capacity }}</td>
                        <td>{{ $vehicle->year }}</td>
                        <td>
                            <a href="{{route('vehicles.show', $vehicle)}}">
                                Visualizar
                            </a>

                            <a href="{{route('vehicles.edit', $vehicle)}}">
                                Editar
                            </a>

                            <form
                                action="{{ route('vehicles.destroy', $vehicle)}}"
                                method="POST"
                                onsubmit="return confirm('Tem certeza de que deseja excluir este veículo?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit">
                                    Excluir
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            Nenhum veículo cadastrado.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </main>
</body>
</html>