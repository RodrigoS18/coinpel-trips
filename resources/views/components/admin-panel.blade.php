@props(['title'])

<section data-panel-body aria-labelledby="panel-title" class="mx-auto flex w-full max-w-panel flex-1 flex-col bg-white">
    <header class="mb-4 grid grid-cols-[44px_1fr_44px] items-center">
        <a href="{{ route('admins.index') }}" data-panel-close aria-label="Fechar painel"
            class="grid size-11 place-items-center rounded-control hover:bg-primary/5">
            <img src="{{ asset('images/close.svg') }}" alt="">
        </a>
        <h1 id="panel-title" tabindex="-1" class="text-center text-xl font-medium">{{ $title }}</h1>
        {{ $action ?? '' }}
    </header>
    {{ $slot }}
</section>
