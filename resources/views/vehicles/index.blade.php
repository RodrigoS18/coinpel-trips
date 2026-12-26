<x-layouts.app title="Veículos">
    <x-list-toolbar
        title="Veículos"
        :create-url="route('vehicles.create')"
        search-placeholder="Pesquisar veículo"
    >
        + Adicionar veículo
    </x-list-toolbar>

    @php
        $columns = [
            'name' => 'Prefixo',
            'license_plate' => 'Placa',
            'model' => 'Modelo',
            'chassis' => 'Chassi',
            'vehicle_type' => 'Tipo de veículo',
            'capacity' => 'Capacidade',
            'year' => 'Ano',
        ];
    @endphp

    <table class="vehicle-table">
        <caption class="sr-only">Veículos cadastrados</caption>
        <colgroup class="max-md:hidden">
            <col class="w-[11.6%]">
            <col class="w-[12.5%]">
            <col class="w-[14.1%]">
            <col class="w-[11.8%]">
            <col class="w-[14.6%]">
            <col class="w-[12.4%]">
            <col>
            <col class="w-[9%]">
        </colgroup>
        <thead class="max-md:sr-only">
            <tr class="h-[60px] border-b border-divider">
                @foreach ($columns as $label)
                    <th scope="col" class="font-normal">{{ $label }}</th>
                @endforeach
                <th scope="col"><span class="sr-only">Ações</span></th>
            </tr>
        </thead>

        <tbody class="max-md:block">
            @forelse ($vehicles as $vehicle)
                <tr class="vehicle-row">
                    @foreach ($columns as $field => $label)
                        <td class="min-w-0 wrap-anywhere">
                            <span aria-hidden="true" class="block text-sm font-normal text-muted md:hidden">
                                {{ $label }}
                            </span>
                            {{ $vehicle->{$field} }}
                        </td>
                    @endforeach
                    <td class="text-center max-md:absolute max-md:top-4 max-md:right-0">
                        <x-row-actions :label="'Ações de ' . $vehicle->name">
                            <a href="{{ route('vehicles.show', $vehicle) }}" class="row-action">
                                <img src="{{ asset('images/search.svg') }}" alt="">
                                Visualizar
                            </a>

                            <a href="{{ route('vehicles.edit', $vehicle) }}" class="row-action">
                                <img src="{{ asset('images/edit.svg') }}" alt="">
                                Editar veículo
                            </a>

                            <form
                                action="{{ route('vehicles.destroy', $vehicle) }}"
                                method="POST"
                                onsubmit="return confirm('Tem certeza de que deseja excluir este veículo?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="row-action">
                                    <img src="{{ asset('images/delete.svg') }}" alt="">
                                    Excluir veículo
                                </button>
                            </form>
                        </x-row-actions>
                    </td>
                </tr>
            @empty
                <tr class="max-md:block">
                    <td colspan="8" class="border-b border-divider py-8 text-center text-muted max-md:block">
                        Nenhum veículo cadastrado.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</x-layouts.app>
