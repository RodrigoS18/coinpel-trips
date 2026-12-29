@props(['user'])

{{ $user->isSuperAdmin() ? 'Administrador Geral' : 'Administrador' }}
