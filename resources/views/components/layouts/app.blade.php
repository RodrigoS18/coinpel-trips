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

        <header class="flex items-center justify-between gap-3 bg-primary px-gutter py-2 text-white lg:hidden">
            <img src="{{ asset('images/coinpel.png') }}" alt="Coinpel" width="72">
            <span class="font-navigation">{{ $title }}</span>
            <button
                id="open-navigation"
                type="button"
                aria-haspopup="dialog"
                aria-controls="mobile-navigation"
                class="min-h-11 rounded-control border border-white/60 px-3 focus-visible:outline-white"
            >
                Menu
            </button>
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
            @if (session('success'))
                <p role="status" class="mb-5 rounded-control bg-green-50 p-3 wrap-anywhere text-green-900">
                    {{ session('success') }}
                </p>
            @endif

            {{ $slot }}
        </main>
    </div>
</body>
</html>
