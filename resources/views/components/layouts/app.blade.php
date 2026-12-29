@props(['title'])

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} | Coinpel Trips</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-white font-sans text-body antialiased">
    <a
        href="#content"
        class="sr-only focus:fixed focus:top-2 focus:left-2 focus:z-50 focus:not-sr-only focus:bg-white focus:p-3"
    >
        Ir para o conteúdo
    </a>

    <div class="min-h-screen lg:flex">
        <aside class="hidden w-sidebar shrink-0 bg-primary lg:block">
            <div class="sticky top-0 max-h-dvh overflow-y-auto">
                <x-sidebar />
            </div>
        </aside>

        <header class="grid h-16 grid-cols-[88px_1fr_88px] items-center bg-primary px-2 text-white lg:hidden">
            <button
                id="open-navigation"
                hidden
                type="button"
                aria-label="Abrir menu de navegação"
                aria-haspopup="dialog"
                aria-controls="mobile-navigation"
                class="grid size-12 place-items-center rounded-control hover:bg-white/10 focus-visible:outline-white"
            >
                <span aria-hidden="true" class="grid w-6 gap-1.5">
                    <span class="h-0.5 rounded-full bg-current"></span>
                    <span class="h-0.5 rounded-full bg-current"></span>
                    <span class="h-0.5 rounded-full bg-current"></span>
                </span>
            </button>
            <noscript>
                <a href="#modules" class="grid size-12 place-items-center text-sm">Menu</a>
            </noscript>
            <img src="{{ asset('images/coinpel.png') }}" alt="Coinpel" width="72" class="justify-self-center">
            <div class="flex items-center">
                <button type="button" disabled aria-label="Notificações indisponíveis"
                    title="Notificações em desenvolvimento" class="grid size-11 place-items-center opacity-70">
                    <img src="{{ asset('images/notifications.svg') }}" alt="" class="brightness-0 invert">
                </button>
                <x-profile-menu mobile />
            </div>
        </header>

        <dialog
            id="mobile-navigation"
            aria-label="Navegação principal"
            class="m-0 h-dvh max-h-none w-60 bg-primary text-white backdrop:bg-black/35"
        >
            <form method="dialog" class="flex justify-end px-3 pt-2">
                <button type="submit" class="min-h-11 px-2 focus-visible:outline-white" autofocus>
                    Fechar ×
                </button>
            </form>
            <x-sidebar />
        </dialog>

        <main id="content" tabindex="-1" class="min-w-0 flex-1 px-gutter py-5 outline-none md:py-[30px]">
            @unless (request()->routeIs('*.index'))
                <div class="mb-4 hidden justify-end lg:flex">
                    <x-profile-menu />
                </div>
            @endunless
            @if (session('success'))
                <p role="status" class="mb-5 rounded-control bg-green-50 p-3 wrap-anywhere text-green-900">
                    {{ session('success') }}
                </p>
            @endif

            @if (session('error'))
                <p role="alert" class="mb-5 rounded-control bg-red-50 p-3 wrap-anywhere text-red-900">
                    {{ session('error') }}
                </p>
            @endif

            {{ $slot }}
        </main>
        <noscript>
            <nav id="modules" aria-label="Módulos" class="flex justify-evenly bg-primary text-white lg:hidden">
                <a href="{{ route('vehicles.index') }}" class="p-4">Veículos</a>
                <a href="{{ route('drivers.index') }}" class="p-4">Motoristas</a>
                <a href="{{ route('trips.index') }}" class="p-4">Viagens</a>
            </nav>
        </noscript>
    </div>

    <x-side-panel />
</body>
</html>
