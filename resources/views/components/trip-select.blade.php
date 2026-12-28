@props(['name', 'label'])

<div class="min-w-0">
    <label for="{{ $name }}" class="mb-2.5 block text-sm text-data">{{ $label }}:</label>
    <select id="{{ $name }}" name="{{ $name }}" required
        aria-describedby="{{ $name }}-info @error($name) {{ $name }}-error @enderror"
        @error($name) aria-invalid="true" @enderror
        class="min-h-11 w-full rounded-control border border-divider bg-white px-4 aria-invalid:border-red-600
            lg:min-h-control lg:text-sm">
        <option value="">Selecione</option>
        {{ $slot }}
    </select>
    <p id="{{ $name }}-info" role="status" class="mt-2 text-sm wrap-anywhere text-data empty:hidden"></p>
    @error($name)
        <p id="{{ $name }}-error" class="mt-1 text-sm text-red-700">{{ $message }}</p>
    @enderror
</div>
