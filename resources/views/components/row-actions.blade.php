@props(['label'])

<details class="relative inline-block text-left align-middle" name="row-actions" data-row-actions>
    <summary
        class="grid size-11 list-none place-items-center rounded-full hover:bg-primary/5 [&::-webkit-details-marker]:hidden"
    >
        <img src="{{ asset('images/more.svg') }}" alt="">
        <span class="sr-only">{{ $label }}</span>
    </summary>

    <div
        class="absolute right-1.5 z-10 grid w-[155px] max-md:divide-y max-md:divide-divider
            max-md:rounded-control max-md:bg-white max-md:shadow-action md:gap-[9px]"
        data-action-list
    >
        {{ $slot }}
    </div>
</details>
