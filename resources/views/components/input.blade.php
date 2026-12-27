@props([
    'name',
    'label',
    'type' => 'text',
    'value' => null,
])

<div class="min-w-0">
    <label for="{{ $name }}" class="mb-2.5 block text-sm text-data">
        {{ $label }}:
    </label>

    <input
        type="{{ $type }}"
        id="{{ $name }}"
        name="{{ $name }}"
        value="{{ old($name, $value) }}"
        @error($name)
            aria-invalid="true"
            aria-describedby="{{ $name }}-error"
        @enderror
        {{ $attributes->class([
            'min-h-11 w-full rounded-control border border-divider px-5',
            'aria-invalid:border-red-600 lg:min-h-control lg:text-sm',
        ]) }}
    >

    @error($name)
        <p id="{{ $name }}-error" class="mt-1 text-sm text-red-700">{{ $message }}</p>
    @enderror
</div>
