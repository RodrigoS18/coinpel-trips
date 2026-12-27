@props(['driver', 'compact' => false])

<form action="{{ route('drivers.destroy', $driver) }}" method="POST"
    @if ($compact) id="delete-driver" @endif
    onsubmit="return confirm('Tem certeza de que deseja excluir este motorista?')">
    @csrf
    @method('DELETE')
    @unless ($compact)
        <noscript>
            <label class="flex min-h-11 items-center gap-1 bg-white px-1 text-sm">
                <input type="checkbox" required>
                Confirmar exclusão
            </label>
        </noscript>
    @endunless
    <button type="submit" @class([
        'grid size-11 place-items-center rounded-control hover:bg-red-50' => $compact,
        'row-action' => ! $compact,
    ])>
        <img src="{{ asset('images/delete.svg') }}" alt="">
        <span @class(['sr-only' => $compact])>Excluir motorista</span>
    </button>
</form>
