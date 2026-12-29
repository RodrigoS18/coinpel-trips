@props(['mobile' => false])

@php($user = auth()->user())

<details name="row-actions" data-row-actions @class([
    'relative z-30 text-left text-body',
    'lg:hidden' => $mobile,
    'hidden lg:block' => ! $mobile,
])>
    <summary @class([
        'flex min-h-11 list-none items-center gap-3 rounded-control [&::-webkit-details-marker]:hidden',
        'w-11 justify-center focus-visible:outline-white' => $mobile,
        'max-w-56 hover:bg-primary/5' => ! $mobile,
    ])>
        <span class="sr-only">Menu do perfil de </span>
        <span aria-hidden="true" class="grid size-10 shrink-0 place-items-center rounded-full bg-violet-50
            text-lg font-medium text-primary lg:size-[51px]">
            {{ mb_strtoupper(mb_substr(trim($user->name), 0, 1)) }}
        </span>
        <span @class(['min-w-0', 'sr-only' => $mobile])>
            <span class="block truncate font-medium">{{ $user->name }}</span>
            <span class="block text-sm text-data"><x-user-level :user="$user" /></span>
        </span>
    </summary>

    <div data-action-list class="profile-options absolute right-0 grid gap-1 rounded-control bg-white p-1.5 text-sm shadow-action">
        <div class="border-b border-divider px-4 py-2 wrap-anywhere">
            <p class="font-medium">{{ $user->name }}</p>
            <p class="text-data"><x-user-level :user="$user" /></p>
        </div>
        @can('viewAny', \App\Models\User::class)
            <a href="{{ route('admins.index') }}" @if (request()->routeIs('admins.*')) aria-current="page" @endif
                class="flex min-h-11 items-center gap-2 rounded-control px-4 hover:bg-primary/5 aria-[current=page]:bg-primary/5">
                <img src="{{ asset('images/profile-users.svg') }}" alt="">
                Usuários
            </a>
        @endcan
        <a href="{{ route('password.edit') }}" class="flex min-h-11 items-center gap-2 rounded-control px-4 hover:bg-primary/5">
            <img src="{{ asset('images/edit.svg') }}" alt="">
            Alterar senha
        </a>
        <x-logout />
    </div>
</details>
