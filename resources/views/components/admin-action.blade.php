@props(['admin', 'action', 'compact' => false])

@php
    [$label, $question] = match ($action) {
        'promote' => ['Promover usuário', "Promover {$admin->name} a Administrador Geral? Essa pessoa poderá gerenciar outros usuários."],
        'demote' => ['Rebaixar usuário', "Rebaixar {$admin->name} para Administrador? Essa pessoa perderá as permissões de Administrador Geral."],
        'destroy' => ['Excluir usuário', "Excluir definitivamente a conta de {$admin->name}? Esta ação não pode ser desfeita."],
    };
@endphp

<form action="{{ route('admins.' . $action, $admin) }}" method="POST" data-admin-confirm="{{ $question }}">
    @csrf
    @method($action === 'destroy' ? 'DELETE' : 'PATCH')
    <label data-confirm-fallback class="flex min-h-11 items-center gap-2 bg-white p-2 text-sm wrap-anywhere">
        <input type="checkbox" required>
        {{ $question }}
    </label>
    <button type="submit" @class([
        'grid size-11 place-items-center rounded-control hover:bg-red-50' => $compact,
        'row-action' => ! $compact,
        'text-red-800' => $action === 'destroy',
    ])>
        @if ($action === 'destroy')
            <img src="{{ asset('images/delete.svg') }}" alt="">
        @else
            <span aria-hidden="true" class="text-center text-lg text-primary">{{ $action === 'promote' ? '↑' : '↓' }}</span>
        @endif
        <span @class(['sr-only' => $compact])>{{ $label }}</span>
    </button>
</form>
