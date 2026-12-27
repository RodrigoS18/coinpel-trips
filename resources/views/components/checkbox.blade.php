@props([
    'name',
    'label',
    'checked' => false,
    'icon' => null,
])

<div @class(['amenity-option' => $icon])>
    {{-- O campo oculto envia zero quando a comodidade é desmarcada. --}}
    <input type="hidden" name="{{ $name }}" value="0">

    <input
        type="checkbox"
        id="{{ $name }}"
        name="{{ $name }}"
        value="1"
        @checked(old($name, $checked))
        @error($name)
            aria-invalid="true"
            aria-describedby="{{ $name }}-error"
        @enderror
        {{ $attributes->class($icon ? 'sr-only' : 'size-4 align-middle accent-primary') }}
    >

    <label for="{{ $name }}" @class([
        'cursor-pointer',
        'amenity-label' => $icon,
        'inline-block py-2 pl-1 align-middle' => ! $icon,
    ])>
        @if ($icon)
            <img src="{{ $icon }}" alt="" class="shrink-0">
        @endif
        {{ $label }}
    </label>

    @error($name)
        <p id="{{ $name }}-error" class="text-sm text-red-700">{{ $message }}</p>
    @enderror
</div>
