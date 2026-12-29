<x-layouts.auth title="Entrar">
    <h1 class="mb-5 text-xl font-medium">Faça login</h1>
    <form action="{{ route('login.store') }}" method="POST" class="grid gap-5">
        @csrf
        <x-input name="email" label="E-mail" type="email" autocomplete="username" maxlength="255"
            required class="min-h-[45px]! text-base!" />
        <x-password-input name="password" label="Senha" autocomplete="current-password" />
        <button type="submit" class="primary-button mt-2 sm:min-h-[45px]">Entrar</button>
    </form>
</x-layouts.auth>
