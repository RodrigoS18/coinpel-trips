@props([
    'name',
    'label',
    'type' => 'text',
    'value' => null,
])

<div class="min-w-0">
    <label for="{{ $name }}" class="mb-1.5 block text-sm">
        {{ $label }}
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
        {{ $attributes->class('min-h-control w-full rounded-control border border-divider px-3 aria-invalid:border-red-600') }}
    >

    @error($name)
        <p id="{{ $name }}-error" class="mt-1 text-sm text-red-700">{{ $message }}</p>
    @enderror
</div>
