@props(['name', 'label', 'autocomplete', 'newPassword' => false, 'hint' => false])

<div class="min-w-0">
    <label for="{{ $name }}" class="mb-2 block text-sm text-data">{{ $label }}:</label>
    <div class="relative">
        {{-- Senhas nunca recebem value, mesmo após um erro de validação. --}}
        <input type="password" id="{{ $name }}" name="{{ $name }}" autocomplete="{{ $autocomplete }}" required
            @if ($newPassword) minlength="15" @endif
            @if ($hint || $errors->has($name))
                aria-describedby="{{ $hint ? $name . '-hint' : '' }} {{ $errors->has($name) ? $name . '-error' : '' }}"
            @endif
            @error($name) aria-invalid="true" @enderror
            class="min-h-11 w-full rounded-control border border-divider pr-24 pl-5 aria-invalid:border-red-600">
        <button type="button" hidden data-toggle-password aria-controls="{{ $name }}"
            aria-label="Mostrar {{ mb_strtolower($label) }}"
            class="absolute inset-y-0 right-0 min-w-20 rounded-control px-3 text-sm font-medium text-primary hover:bg-primary/5">
            Mostrar
        </button>
    </div>
    @if ($hint)
        <p id="{{ $name }}-hint" class="mt-2 text-sm text-data">
            Use de 15 a 64 caracteres, até 72 bytes. Acentos e emojis podem ocupar mais de um byte.
        </p>
    @endif
    @error($name)
        <p id="{{ $name }}-error" role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p>
    @enderror
</div>
