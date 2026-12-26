@props([
    'name',
    'label',
    'checked' => false,
])

<div>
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
        {{ $attributes->class('size-4 align-middle accent-primary') }}
    >

    <label for="{{ $name }}" class="inline-block cursor-pointer py-2 pl-1 align-middle">
        {{ $label }}
    </label>

    @error($name)
        <p id="{{ $name }}-error" class="text-sm text-red-700">{{ $message }}</p>
    @enderror
</div>
