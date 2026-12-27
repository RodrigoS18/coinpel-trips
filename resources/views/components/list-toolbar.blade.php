@props(['title', 'createUrl', 'searchPlaceholder'])

<header class="flex flex-wrap items-start gap-3 lg:min-h-[51px] lg:gap-2.5">
    <h1 class="w-full text-xl font-medium text-heading lg:sr-only">{{ $title }}</h1>

    <a href="{{ $createUrl }}" data-panel-open class="primary-button flex-1 max-lg:min-h-12 max-lg:px-2 md:flex-none lg:min-w-[174px]">
        {{ $slot }}
    </a>

    {{-- Os controles ficam inativos até existirem as respectivas ações. --}}
    <button
        type="button"
        disabled
        title="Filtros em desenvolvimento"
        class="min-h-12 w-1/3 max-w-28 rounded-control bg-white font-medium text-muted shadow-control lg:min-h-control"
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
            class="hidden opacity-60 grayscale lg:block"
        >
            <img src="{{ asset('images/notifications.svg') }}" alt="">
        </button>
    </div>
</header>
