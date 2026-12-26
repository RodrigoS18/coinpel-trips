<x-layouts.app title="Editar veículo">
    <div class="mx-auto max-w-3xl">
        <h1 class="mb-6 text-xl font-medium wrap-anywhere">Editar veículo — {{ $vehicle->name }}</h1>

        <form action="{{ route('vehicles.update', $vehicle) }}" method="POST">
            @csrf
            @method('PUT')

            @include('vehicles._form')

            <div class="mt-6 flex items-center gap-5">
                <button type="submit" class="primary-button">Salvar alterações</button>
                <a href="{{ route('vehicles.index') }}" class="text-primary hover:underline">Cancelar</a>
            </div>
        </form>
    </div>
</x-layouts.app>
