@props([
    'name',
    'label',
    'type' => 'text',
    'value' => null,
])

<div>
    <label for="{{ $name }}">
        {{ $label }}
    </label>

    <input
        type="{{ $type }}"
        id="{{ $name }}"
        name="{{ $name }}"
        value="{{ old($name, $value) }}"
        {{ $attributes }}
    >

    @error($name)
        <p>{{ $message }}</p>
    @enderror
</div>