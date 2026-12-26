<x-layouts.app title="Cadastro de veículos">
    <div class="mx-auto max-w-3xl">
        <h1 class="mb-6 text-xl font-medium">Dados do veículo</h1>

        <form action="{{ route('vehicles.store') }}" method="POST">
            @csrf

            @include('vehicles._form')

            <div class="mt-6 flex items-center gap-5">
                <button type="submit" class="primary-button">Cadastrar</button>
                <a href="{{ route('vehicles.index') }}" class="text-primary hover:underline">Cancelar</a>
            </div>
        </form>
    </div>
</x-layouts.app>
