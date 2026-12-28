<x-layouts.app title="Cadastro de viagem">
    <x-trip-panel title="Cadastrar viagem">
        @include('trips._form', ['trip' => null])
    </x-trip-panel>
</x-layouts.app>
