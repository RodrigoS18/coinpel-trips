@props(['mobile' => false])

@php($user = auth()->user())

<div @class(['lg:hidden justify-self-end' => $mobile, 'max-lg:hidden' => ! $mobile])>
    <details name="row-actions" data-row-actions class="relative z-30 text-left text-body">
        <summary @class([
            'flex min-h-11 list-none items-center gap-3 rounded-control [&::-webkit-details-marker]:hidden',
            'min-w-11 justify-center focus-visible:outline-white' => $mobile,
            'max-w-64 pr-4 hover:bg-primary/5' => ! $mobile,
        ])>
            <span class="sr-only">Menu do perfil de </span>
            <x-user-avatar :user="$user" class="lg:size-[51px]" />
            <span @class(['min-w-0', 'sr-only' => $mobile, 'leading-tight' => ! $mobile])>
                <span class="block truncate font-medium ">{{ $user->name }}</span>
                <span class="block truncate text-sm text-data"><x-user-level :user="$user" /></span>
            </span>
        </summary>

        <div data-action-list class="profile-options absolute right-0 grid gap-1 rounded-control bg-white p-1.5 text-sm shadow-action">
            <div class="border-b border-divider px-4 py-2 wrap-anywhere">
                <p class="font-medium">{{ $user->name }}</p>
                <p class="text-data"><x-user-level :user="$user" /></p>
            </div>
            @can('update', $user)
                <a href="{{ route('admins.edit', $user) }}" data-panel-open
                    class="flex min-h-11 items-center gap-2 rounded-control px-4 hover:bg-primary/5">
                    <img src="{{ asset('images/edit.svg') }}" alt="">
                    Editar perfil
                </a>
            @endcan
            <a href="{{ route('password.edit') }}" class="flex min-h-11 items-center gap-2 rounded-control px-4 hover:bg-primary/5">
                <img src="{{ asset('images/edit.svg') }}" alt="">
                Alterar senha
            </a>
            <x-logout />
        </div>
    </details>
</div>
