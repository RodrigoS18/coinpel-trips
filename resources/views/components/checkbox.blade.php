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
        {{ $attributes }}
    >

    <label for="{{ $name }}">
        {{ $label }}
    </label>

    @error($name)
        <p>{{ $message }}</p>
    @enderror
</div>