<x-layouts.app title="Editar usuário">
    <x-admin-panel title="Editar usuário">
        <x-slot:action>
            @can('delete', $admin)
                <x-admin-action :admin="$admin" action="destroy" compact />
            @endcan
        </x-slot:action>
        @include('admins._form')
    </x-admin-panel>
</x-layouts.app>
