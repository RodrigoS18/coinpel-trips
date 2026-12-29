<x-layouts.app title="Usuários">
    <x-list-toolbar title="Usuários" search-placeholder="Pesquisar usuário" filter-label="Nível de acesso">
        @can('create', \App\Models\User::class)
            <a href="{{ route('admins.create') }}" data-panel-open
                class="primary-button flex-1 max-lg:min-h-12 md:flex-none">+ Adicionar usuário</a>
        @endcan
    </x-list-toolbar>

    <table class="vehicle-table admin-table mt-0">
        <caption class="sr-only">Usuários cadastrados</caption>
        <colgroup class="max-md:hidden">
            <col class="w-[22%]">
            <col>
            <col class="w-[29%]">
            <col class="w-[9%]">
        </colgroup>
        <thead class="max-md:sr-only">
            <tr class="h-[60px] border-b border-divider">
                <th scope="col" class="font-normal">Usuário</th>
                <th scope="col" class="font-normal">E-mail</th>
                <th scope="col" class="font-normal">Nível de acesso</th>
                <th scope="col"><span class="sr-only">Ações</span></th>
            </tr>
        </thead>
        <tbody class="max-md:block">
            @forelse ($admins as $admin)
                <tr class="vehicle-row" data-search-name="{{ $admin->name }}" data-search-category="{{ $admin->isSuperAdmin() ? 'Administrador Geral' : 'Administrador' }}">
                    <td class="min-w-0 wrap-anywhere">
                        @can('view', $admin)
                            <a href="{{ route('admins.show', $admin) }}" class="vehicle-link flex items-center gap-2" data-panel-open>
                                <x-user-avatar :user="$admin" />
                                <span class="min-w-0 wrap-anywhere"><span class="sr-only">Ver detalhes de </span>{{ $admin->name }}</span>
                            </a>
                        @else
                            {{ $admin->name }}
                        @endcan
                    </td>
                    <td class="min-w-0 wrap-anywhere max-md:col-span-2">{{ $admin->email }}</td>
                    <td class="max-md:col-span-2"><x-user-level :user="$admin" /></td>
                    <td class="text-center max-md:absolute max-md:top-3 max-md:right-0">
                        @canany(['update', 'resetPassword', 'promote', 'demote', 'delete'], $admin)
                            <x-row-actions :label="'Ações de ' . $admin->name">
                                @can('update', $admin)
                                    <a href="{{ route('admins.edit', $admin) }}" data-panel-open class="row-action">
                                        <img src="{{ asset('images/edit.svg') }}" alt="">
                                        Editar usuário
                                    </a>
                                @endcan
                                @can('resetPassword', $admin)
                                    <a href="{{ route('admins.show', ['admin' => $admin, 'action' => 'reset-password']) }}"
                                        data-panel-open class="row-action">
                                        <svg aria-hidden="true" class="mx-auto size-5 text-primary" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round">
                                            <rect x="5" y="10" width="14" height="11" rx="2" />
                                            <path d="M8 10V7a4 4 0 0 1 8 0v3M12 14v3" />
                                        </svg>
                                        Redefinir senha
                                    </a>
                                @endcan
                                @can('promote', $admin)
                                    <x-admin-action :admin="$admin" action="promote" />
                                @endcan
                                @can('demote', $admin)
                                    <x-admin-action :admin="$admin" action="demote" />
                                @endcan
                                @can('delete', $admin)
                                    <x-admin-action :admin="$admin" action="destroy" />
                                @endcan
                            </x-row-actions>
                        @endcanany
                    </td>
                </tr>
            @empty
                <tr class="max-md:block">
                    <td colspan="4" class="border-b border-divider py-8 text-center text-data max-md:block">
                        Nenhum usuário cadastrado.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</x-layouts.app>
