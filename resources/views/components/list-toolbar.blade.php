@props(['title', 'createUrl' => null, 'searchPlaceholder', 'filterLabel'])

<header class="flex flex-wrap items-start gap-3 lg:min-h-[51px] lg:items-center lg:gap-2.5 lg:pr-[9px]">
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

    <details data-list-filters hidden class="relative z-20 w-1/3 max-w-28">
        <summary class="grid min-h-12 list-none place-items-center rounded-control bg-white font-medium
            shadow-control lg:min-h-control [&::-webkit-details-marker]:hidden">Filtrar</summary>
        <div @class([
            'absolute mt-2 grid w-56 max-w-[85vw] gap-3 rounded-control bg-white p-3 shadow-action',
            'right-0 sm:right-auto' => $createUrl || ! $slot->isEmpty(),
            'left-0' => ! $createUrl && $slot->isEmpty(),
        ])>
            <label for="list-filter" class="text-sm font-medium">{{ $filterLabel }}</label>
            <select id="list-filter" data-list-filter class="min-h-11 w-full rounded-control border border-divider px-2">
                <option value="">Todos</option>
            </select>
            <button type="button" data-clear-filters class="secondary-button text-sm">Limpar pesquisa e filtro</button>
        </div>
    </details>

    <div class="ml-auto flex w-full items-center gap-3 md:w-auto xl:gap-[25px]">
        <div class="relative w-full md:w-auto">
            <input
                type="search"
                data-list-search
                disabled
                aria-label="{{ $searchPlaceholder }}"
                placeholder="{{ $searchPlaceholder }}"
                class="h-12 w-full rounded-control pr-10 pl-gutter shadow-control placeholder:text-placeholder md:h-control md:w-60 lg:w-48 xl:w-[336px]"
            >
            <img src="{{ asset('images/search.svg') }}" alt="" class="pointer-events-none absolute top-1/2 right-4 -translate-y-1/2">
        </div>

        <x-profile-menu />
    </div>
</header>
<p role="status" data-search-status class="sr-only py-8 text-center text-data"></p>
