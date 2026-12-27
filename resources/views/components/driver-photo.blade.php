@props(['driver' => null, 'large' => false])

<span @class([
    'relative grid shrink-0 place-items-center overflow-hidden rounded-full bg-primary/10 font-medium text-primary',
    'size-portrait text-4xl' => $large,
    'size-14 text-xl sm:size-avatar' => ! $large,
]) aria-hidden="true">
    @if ($driver)
        {{ mb_strtoupper(mb_substr(trim($driver->name), 0, 1)) }}
        @if (auth()->check() && $driver->profile_photo_path)
            <img src="{{ route('drivers.photo', ['driver' => $driver]) }}" alt="" data-driver-photo
                class="absolute inset-0 size-full bg-white object-cover" loading="lazy">
        @endif
    @endif
    {{ $slot }}
</span>
