<form method="POST" action="{{ $admin ? route('admins.update', $admin) : route('admins.store') }}"
    class="flex flex-1 flex-col gap-5">
    @csrf
    @if ($admin)
        @method('PUT')
    @endif

    <x-input name="name" label="Nome completo" :value="$admin?->name" maxlength="255" required />
    <x-input name="email" label="E-mail" type="email" :value="$admin?->email" maxlength="255" required
        autocomplete="{{ $admin ? 'email' : 'username' }}" />

    @unless ($admin)
        <x-password-input name="password" label="Senha provisória" autocomplete="new-password" new-password hint />
        <p class="text-sm text-data">
            O novo usuário terá acesso de Administrador e deverá trocar a senha no primeiro acesso.
        </p>
    @endunless

    <div class="mt-auto grid gap-gutter pt-6">
        <button type="submit" class="primary-button max-lg:min-h-12">
            {{ $admin ? 'Salvar alterações' : 'Finalizar cadastro' }}
        </button>
        <a href="{{ route('admins.index') }}" data-panel-close class="secondary-button">Cancelar</a>
    </div>
</form>
