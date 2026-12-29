<x-layouts.app title="Viagens">
    <x-list-toolbar title="Viagens" :create-url="route('trips.create')" search-placeholder="Pesquisar viagem" filter-label="Finalidade">
        + Adicionar viagem
    </x-list-toolbar>

    <table class="trip-table w-full table-fixed text-left max-xl:block xl:-mx-gutter xl:w-[calc(100%+30px)]">
        <caption class="sr-only">Viagens por data de partida</caption>
        <colgroup class="max-xl:hidden">
            <col class="w-[13%]">
            <col class="w-[11%]">
            <col class="w-[11%]">
            <col class="w-[9%]">
            <col class="w-[17%]">
            <col class="w-[8%]">
            <col class="w-[9%]">
            <col>
            <col class="w-[9%]">
        </colgroup>
        <thead class="max-xl:sr-only">
            <tr class="h-[60px] border-b border-divider">
                <th scope="col">Status</th>
                <th scope="col">Nome</th>
                <th scope="col">Data</th>
                <th scope="col">Horário</th>
                <th scope="col">Rota</th>
                <th scope="col">Veículo</th>
                <th scope="col">Finalidade</th>
                <th scope="col">Motorista</th>
                <th scope="col"><span class="sr-only">Ações</span></th>
            </tr>
        </thead>
        <tbody class="max-xl:block">
            @forelse ($trips as $trip)
                <tr class="trip-row" data-search-name="{{ $trip->name }}" data-search-category="{{ $trip->trip_type }}">
                    <td class="max-xl:col-span-2 max-xl:pr-12">
                        <x-trip-status :trip="$trip" />
                    </td>
                    <td class="max-xl:col-span-2 max-xl:font-medium max-xl:text-body">
                        <a href="{{ route('trips.show', $trip) }}" data-panel-open class="trip-link">
                            <span class="sr-only">Ver detalhes de </span>{{ $trip->name }}
                        </a>
                    </td>
                    <td>
                        <span aria-hidden="true" class="block text-sm xl:hidden">Data de partida</span>
                        {{ $trip->departure_at->format('d/m/Y') }}
                    </td>
                    <td>
                        <span aria-hidden="true" class="block text-sm xl:hidden">Horário</span>
                        {{ $trip->departure_at->format('H:i') }}
                    </td>
                    <td class="max-xl:col-span-2">
                        <div class="flex items-center gap-2">
                            <span>{{ $trip->origin }}</span>
                            <img src="{{ asset('images/trip-arrow.svg') }}" alt="para" class="shrink-0">
                            <span>{{ $trip->destination }}</span>
                        </div>
                    </td>
                    <td>
                        <span aria-hidden="true" class="block text-sm xl:hidden">Veículo</span>
                        {{ $trip->vehicle->name }}
                    </td>
                    <td>
                        <span aria-hidden="true" class="block text-sm xl:hidden">Finalidade</span>
                        {{ $trip->trip_type }}
                    </td>
                    <td class="max-xl:col-span-2">
                        <span aria-hidden="true" class="block text-sm xl:hidden">Motorista</span>
                        {{ $trip->driver->name }}
                    </td>
                    <td class="text-center max-xl:absolute max-xl:top-3 max-xl:right-0">
                        @if ($trip->isScheduled())
                            <x-row-actions :label="'Ações de ' . $trip->name">
                                <a href="{{ route('trips.edit', $trip) }}" data-panel-open class="row-action">
                                    <img src="{{ asset('images/edit.svg') }}" alt="">
                                    Editar viagem
                                </a>

                                <x-trip-cancel :trip="$trip" />

                                <form method="POST" action="{{ route('trips.destroy', $trip) }}"
                                    onsubmit="return confirm('Excluir definitivamente esta viagem? O registro será removido. Esta ação não pode ser desfeita.')">
                                    @csrf
                                    @method('DELETE')
                                    <noscript>
                                        <label class="flex min-h-11 items-center gap-1 bg-white p-1 text-sm">
                                            <input type="checkbox" required>
                                            Confirmar exclusão
                                        </label>
                                    </noscript>
                                    <button type="submit" class="row-action text-red-800">
                                        <img src="{{ asset('images/delete.svg') }}" alt="">
                                        Excluir viagem
                                    </button>
                                </form>
                            </x-row-actions>
                        @endif
                    </td>
                </tr>
            @empty
                <tr class="max-xl:block">
                    <td colspan="9" class="border-b border-divider py-8 text-center text-data max-xl:block">
                        Nenhuma viagem cadastrada.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</x-layouts.app>
