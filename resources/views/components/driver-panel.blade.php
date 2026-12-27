@props(['title', 'driver' => null])

@if ($driver)
    <noscript>
        <label class="mx-auto flex min-h-11 max-w-panel items-center justify-end gap-2 text-sm">
            <input type="checkbox" form="delete-driver" required>
            Confirmar exclusão do motorista
        </label>
    </noscript>
@endif

<section data-panel-body aria-labelledby="panel-title" class="mx-auto flex w-full max-w-panel flex-1 flex-col bg-white">
    <header class="mb-[17px] grid grid-cols-[44px_1fr_44px] items-center">
        <a href="{{ route('drivers.index') }}" data-panel-close aria-label="Fechar painel"
            class="grid size-11 place-items-center rounded-control hover:bg-primary/5">
            <img src="{{ asset('images/close.svg') }}" alt="">
        </a>
        <h1 id="panel-title" tabindex="-1" class="text-center text-xl font-medium">{{ $title }}</h1>

        @if ($driver)
            <x-driver-delete :driver="$driver" compact />
        @endif
    </header>

    {{ $slot }}
</section>
