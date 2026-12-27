@props(['vehicle' => null])

@if ($vehicle)
    {{-- Sem JavaScript, o navegador exige confirmação antes de permitir a exclusão. --}}
    <noscript>
        <label class="mx-auto flex min-h-11 max-w-panel items-center justify-end gap-2 text-sm">
            <input type="checkbox" form="delete-vehicle" required>
            Confirmar exclusão do veículo
        </label>
    </noscript>
@endif

{{-- A mesma seção funciona na página independente e dentro do diálogo. --}}
<section
    data-panel-body
    aria-labelledby="panel-title"
    class="mx-auto flex w-full max-w-panel flex-1 flex-col bg-white"
>
    <header class="mb-[17px] grid grid-cols-[44px_1fr_44px] items-center">
        <a
            href="{{ route('vehicles.index') }}"
            data-panel-close
            class="grid size-11 place-items-center rounded-control hover:bg-primary/5"
            aria-label="Fechar formulário"
        >
            <img src="{{ asset('images/close.svg') }}" alt="">
        </a>
        <h1 id="panel-title" tabindex="-1" class="text-center text-xl font-medium">
            {{ $vehicle ? 'Editar veículo' : 'Cadastrar veículo' }}
        </h1>

        @if ($vehicle)
            <form
                id="delete-vehicle"
                action="{{ route('vehicles.destroy', $vehicle) }}"
                method="POST"
                onsubmit="return confirm('Tem certeza de que deseja excluir este veículo?')"
            >
                @csrf
                @method('DELETE')
                <button
                    type="submit"
                    aria-label="Excluir veículo"
                    class="grid size-11 place-items-center rounded-control hover:bg-red-50"
                >
                    <img src="{{ asset('images/delete.svg') }}" alt="">
                </button>
            </form>
        @endif
    </header>

    <form
        action="{{ $vehicle ? route('vehicles.update', $vehicle) : route('vehicles.store') }}"
        method="POST"
        class="flex flex-1 flex-col"
    >
        @csrf
        @if ($vehicle)
            @method('PUT')
        @endif

        {{ $slot }}

        <div class="mt-auto grid gap-gutter pt-8 lg:-mx-[5px]">
            <button type="submit" class="primary-button max-lg:min-h-12">
                {{ $vehicle ? 'Salvar alterações' : 'Finalizar cadastro' }}
            </button>
            <a href="{{ route('vehicles.index') }}" data-panel-close class="secondary-button">Cancelar</a>
        </div>
    </form>
</section>
