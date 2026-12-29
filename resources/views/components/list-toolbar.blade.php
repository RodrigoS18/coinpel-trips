@props(['title', 'createUrl' => null, 'searchPlaceholder'])

<header class="flex flex-wrap items-start gap-3 lg:min-h-[51px] lg:gap-2.5">
    <h1 @class(['text-xl font-medium text-heading max-lg:w-full', 'lg:sr-only' => ! $slot->isEmpty()])>
        {{ $title }}
    </h1>

    @if ($createUrl)
        <a href="{{ $createUrl }}" data-panel-open class="primary-button flex-1 max-lg:min-h-12 max-lg:px-2 md:flex-none lg:min-w-[174px]">
            {{ $slot }}
        </a>
    @else
        {{ $slot }}
    @endif

    {{-- Os controles ficam inativos até existirem as respectivas ações. --}}
    <button
        type="button"
        disabled
        title="Filtros em desenvolvimento"
        class="min-h-12 w-1/3 max-w-28 rounded-control bg-white font-medium text-muted shadow-control lg:min-h-control"
    >
        Filtrar
    </button>

    <div class="ml-auto hidden items-start gap-3 md:flex xl:gap-[25px]">
        <div class="relative">
            <input
                type="search"
                disabled
                aria-label="{{ $searchPlaceholder }}"
                placeholder="{{ $searchPlaceholder }}"
                title="Busca em desenvolvimento"
                class="h-control w-60 rounded-control pr-10 pl-gutter shadow-control placeholder:text-placeholder lg:w-48 xl:w-[336px]"
            >
            <img src="{{ asset('images/search.svg') }}" alt="" class="pointer-events-none absolute top-1/2 right-4 -translate-y-1/2">
        </div>

        <button
            type="button"
            disabled
            aria-label="Notificações indisponíveis"
            title="Notificações em desenvolvimento"
            class="mt-1 hidden opacity-60 grayscale lg:block"
        >
            <img src="{{ asset('images/notifications.svg') }}" alt="">
        </button>
        <x-profile-menu />
    </div>
</header>
