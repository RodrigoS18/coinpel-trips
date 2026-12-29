{{-- A URL identifica o formulário também no retorno da validação do Laravel. --}}
@php($resetPassword = request()->query('action') === 'reset-password' && auth()->user()->can('resetPassword', $admin))

<x-layouts.app :title="$resetPassword ? 'Redefinir senha' : 'Detalhes do usuário'">
    <x-admin-panel :title="$resetPassword ? 'Redefinir senha' : 'Usuário'">
        @if ($resetPassword)
            @include('admins._reset-password')
        @else
            <dl class="space-y-6 wrap-anywhere">
                <div>
                    <dt class="mb-1 text-sm text-data">Nome completo</dt>
                    <dd class="font-medium">{{ $admin->name }}</dd>
                </div>
                <div>
                    <dt class="mb-1 text-sm text-data">E-mail</dt>
                    <dd>{{ $admin->email }}</dd>
                </div>
                <div>
                    <dt class="mb-1 text-sm text-data">Nível de acesso</dt>
                    <dd><x-user-level :user="$admin" /></dd>
                </div>
            </dl>
            <div class="mt-auto grid gap-gutter pt-8">
                @can('update', $admin)
                    <a href="{{ route('admins.edit', $admin) }}" id="edit-admin" data-panel-open class="primary-button">
                        Editar usuário
                    </a>
                @endcan
                @can('resetPassword', $admin)
                    <a href="{{ route('admins.show', ['admin' => $admin, 'action' => 'reset-password']) }}"
                        id="reset-admin-password" data-panel-open class="secondary-button">
                        Redefinir senha
                    </a>
                @endcan
                <a href="{{ route('admins.index') }}" data-panel-close class="secondary-button">Voltar</a>
            </div>
        @endif
    </x-admin-panel>
</x-layouts.app>
