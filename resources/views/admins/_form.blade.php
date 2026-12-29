<form method="POST" enctype="multipart/form-data" action="{{ $admin ? route('admins.update', $admin) : route('admins.store') }}"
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

    <fieldset data-user-photo-field class="grid min-w-0 justify-items-center gap-2 text-center">
        <legend class="sr-only">Fotografia de perfil (opcional)</legend>
        <input type="file" id="profile_photo" name="profile_photo" accept="image/jpeg,image/png,image/webp"
            data-max-size-mb="{{ \App\Models\User::MAX_PHOTO_SIZE_MB }}"
            aria-describedby="user-photo-help photo-status @error('profile_photo') user-photo-error @enderror"
            @error('profile_photo') aria-invalid="true" @enderror
            class="peer order-1 w-full max-w-full text-sm file:mr-2 file:min-h-11 file:rounded-control file:bg-violet-50 file:px-2 file:text-primary">
        <label for="profile_photo" class="flex w-fit cursor-pointer flex-col items-center rounded-control
            text-sm font-medium text-primary peer-focus-visible:outline-2 peer-focus-visible:outline-offset-4">
            <x-user-avatar :user="$admin" large>
                <img hidden data-photo-preview class="absolute inset-0 size-full bg-violet-50 object-cover" alt="">
            </x-user-avatar>
            <span class="grid min-h-11 place-items-center underline underline-offset-2">
                {{ $admin?->profile_photo_path ? 'Alterar foto' : 'Adicionar foto' }}
            </span>
        </label>
        <p id="user-photo-help" class="order-2 text-sm text-data">
            Opcional · JPG, PNG ou WebP de até {{ \App\Models\User::MAX_PHOTO_SIZE_MB }} MB.
            @if ($admin?->profile_photo_path) Para remover a foto, deixe o campo de arquivo vazio. @endif
        </p>
        <p id="photo-status" role="status" class="order-2 text-sm wrap-anywhere empty:hidden"></p>
        <button type="button" data-clear-photo hidden class="order-2 min-h-11 text-sm text-primary underline">
            Desfazer seleção
        </button>
        @error('profile_photo')
            <p id="user-photo-error" role="alert" class="order-2 text-sm text-red-700">{{ $message }}</p>
        @enderror
        @if ($admin?->profile_photo_path)
            <label class="order-2 flex min-h-11 items-center gap-2 text-sm">
                <input type="checkbox" name="remove_photo" value="1" @checked(old('remove_photo'))>
                Remover fotografia ao salvar
            </label>
        @endif
    </fieldset>

    <div class="mt-auto grid gap-gutter pt-6">
        <button type="submit" class="primary-button max-lg:min-h-12">
            {{ $admin ? 'Salvar alterações' : 'Finalizar cadastro' }}
        </button>
        <a href="{{ route('admins.index') }}" data-panel-close class="secondary-button">Cancelar</a>
    </div>
</form>
