<form method="POST" action="{{ route('admins.reset-password', $admin) }}" class="flex flex-1 flex-col gap-5">
    @csrf
    @method('PATCH')

    <div class="wrap-anywhere">
        <p class="font-medium">{{ $admin->name }}</p>
        <p class="text-sm text-data">{{ $admin->email }}</p>
    </div>
    <p class="rounded-control bg-primary/5 p-3 text-sm leading-relaxed" id="reset-warning">
        Todas as sessões deste administrador serão encerradas. No próximo acesso, ele deverá
        entrar com a senha provisória e criar uma nova senha.
    </p>

    <x-password-input name="current_password" label="Sua senha atual de Administrador Geral"
        autocomplete="current-password" />
    <x-password-input name="password" label="Nova senha provisória do administrador"
        autocomplete="new-password" new-password hint />
    <x-password-input name="password_confirmation" label="Confirmar senha provisória"
        autocomplete="new-password" new-password />

    <div class="mt-auto grid gap-gutter pt-3">
        <button type="submit" class="primary-button max-lg:min-h-12" aria-describedby="reset-warning">
            Redefinir senha
        </button>
        <a href="{{ route('admins.index') }}" data-panel-close class="secondary-button">Cancelar</a>
    </div>
</form>
