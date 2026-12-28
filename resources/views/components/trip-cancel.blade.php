@props(['trip', 'panel' => false])

<form method="POST" action="{{ route('trips.cancel', $trip) }}" data-trip-cancel>
    @csrf
    @method('PATCH')

    {{-- Sem JavaScript, a confirmação continua obrigatória antes do envio. --}}
    <label class="flex min-h-11 items-center justify-center gap-2 bg-white p-1 text-sm">
        <input type="checkbox" required>
        Confirmar cancelamento
    </label>
    <button type="submit" @class([
        'secondary-button w-full border-red-200 text-red-800 hover:bg-red-50' => $panel,
        'row-action' => ! $panel,
    ])>
        @unless ($panel)
            <img src="{{ asset('images/close.svg') }}" alt="">
        @endunless
        Cancelar viagem
    </button>
</form>
