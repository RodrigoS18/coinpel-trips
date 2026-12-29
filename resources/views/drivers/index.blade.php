<x-layouts.app title="Motoristas">
    <x-list-toolbar
        title="Motoristas"
        :create-url="route('drivers.create')"
        search-placeholder="Pesquisar motorista"
        filter-label="Habilitação"
    >
        + Adicionar motorista
    </x-list-toolbar>

    <ul aria-label="Motoristas cadastrados" class="mt-4 grid gap-5 md:grid-cols-2 xl:mt-[17px] xl:mr-[17px] xl:ml-[7px]">
        @forelse ($drivers as $driver)
            <li data-search-name="{{ $driver->name }}"
                data-search-category="{{ $driver->has_driver_license ? 'Com CNH' : 'Sem CNH' }}"
                class="driver-card relative flex items-start rounded-control bg-white shadow-card transition-colors
                hover:bg-primary/5 focus-within:bg-primary/5 motion-reduce:transition-none">
                <a href="{{ route('drivers.show', $driver) }}" data-panel-open
                    class="flex min-h-[118px] min-w-0 flex-1 items-center gap-3 self-stretch rounded-control
                        py-5 pr-14 pl-4 sm:gap-5 xl:gap-[25px] xl:pl-[47px]">
                    <x-driver-photo :driver="$driver" />
                    <span class="min-w-0 wrap-anywhere">
                        <span class="sr-only">Ver detalhes de </span>
                        <span class="block font-medium">{{ $driver->name }}</span>
                        <span class="block text-sm text-data sm:text-base">{{ $driver->email }}</span>
                    </span>
                </a>

                <div class="absolute top-3 right-2 sm:top-[13px] sm:right-[14px]">
                    <x-row-actions :label="'Ações de ' . $driver->name">
                        <a href="{{ route('drivers.edit', $driver) }}" data-panel-open class="row-action">
                            <img src="{{ asset('images/edit.svg') }}" alt="">
                            Editar motorista
                        </a>
                        <x-driver-delete :driver="$driver" />
                    </x-row-actions>
                </div>
            </li>
        @empty
            <li class="col-span-full border-b border-divider py-8 text-center text-data">
                Nenhum motorista cadastrado.
            </li>
        @endforelse
    </ul>
</x-layouts.app>
