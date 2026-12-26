@props(['title', 'createUrl', 'searchPlaceholder'])

<header class="flex flex-wrap items-start gap-2.5 md:min-h-[51px]">
    <h1 class="sr-only">{{ $title }}</h1>

    <a href="{{ $createUrl }}" class="primary-button flex-1 max-sm:px-3 sm:min-w-[174px] sm:flex-none">
        {{ $slot }}
    </a>

    {{-- Os controles ficam inativos até existirem as respectivas ações. --}}
    <button
        type="button"
        disabled
        title="Filtros em desenvolvimento"
        class="min-h-11 w-28 rounded-control bg-white font-medium text-muted shadow-control sm:min-h-control"
    >
        Filtrar
    </button>

    <div class="ml-auto hidden items-center gap-[25px] md:flex">
        <div class="relative">
            <input
                type="search"
                disabled
                aria-label="{{ $searchPlaceholder }}"
                placeholder="{{ $searchPlaceholder }}"
                title="Busca em desenvolvimento"
                class="h-control w-[336px] rounded-control pr-10 pl-gutter shadow-control placeholder:text-placeholder"
            >
            <img src="{{ asset('images/search.svg') }}" alt="" class="pointer-events-none absolute top-1/2 right-4 -translate-y-1/2">
        </div>

        <button
            type="button"
            disabled
            aria-label="Notificações indisponíveis"
            title="Notificações em desenvolvimento"
            class="opacity-60 grayscale"
        >
            <img src="{{ asset('images/notifications.svg') }}" alt="">
        </button>
    </div>
</header>
