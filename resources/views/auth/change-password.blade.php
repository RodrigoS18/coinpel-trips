<x-layouts.auth title="Alterar senha">
    @php($requiredChange = auth()->user()->must_change_password)
    <section class="rounded-control p-5 shadow-card sm:p-[30px]">
        <h1 class="text-xl font-medium">{{ $requiredChange ? 'Crie uma nova senha' : 'Alterar senha' }}</h1>
        <p class="mt-2 text-sm text-data">
            {{ $requiredChange
                ? 'No primeiro acesso, informe sua senha provisória como senha atual.'
                : 'Escolha uma senha diferente da atual.' }}
        </p>
        <form method="POST" action="{{ route('password.update') }}" class="mt-5 grid gap-4">
            @csrf
            @method('PUT')
            <x-password-input name="current_password" label="Senha atual" autocomplete="current-password" />
            <x-password-input name="password" label="Nova senha" autocomplete="new-password" new-password hint />
            <x-password-input name="password_confirmation" label="Confirmar nova senha" autocomplete="new-password" new-password />
            <button type="submit" class="primary-button mt-2 sm:min-h-11">Confirmar alteração</button>
            @unless ($requiredChange)
                <a href="{{ route('home') }}" class="secondary-button">Cancelar</a>
            @endunless
        </form>
        <x-logout class="mt-3 justify-center text-sm" />
    </section>
</x-layouts.auth>
