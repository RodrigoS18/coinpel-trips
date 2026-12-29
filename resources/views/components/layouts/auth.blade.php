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
    <main data-auth-page class="grid min-h-dvh lg:grid-cols-2">
        <div @class([
            'flex flex-col items-center justify-center px-5 py-8 sm:px-12',
            'lg:pb-[15vh]' => request()->routeIs('login'),
        ])>
            <div class="w-full max-w-[450px]">
                <img src="{{ asset('images/coinpel-color.png') }}" alt="Coinpel"
                    @class([
                        'mx-auto',
                        'w-48 sm:w-56' => request()->routeIs('password.edit'),
                        'w-64 sm:w-full' => request()->routeIs('login'),
                    ])>
                @if (session('error'))
                    <p role="alert" class="mb-4 rounded-control bg-red-50 p-3 text-red-900">{{ session('error') }}</p>
                @endif
                {{ $slot }}
            </div>
        </div>

        {{-- As quatro camadas mantêm as posições relativas da ilustração do Figma. --}}
        <div aria-hidden="true" class="relative hidden overflow-hidden bg-primary lg:block">
            <div class="absolute inset-x-0 bottom-0 aspect-[720/551]">
                <div class="absolute inset-x-0 bottom-0 h-[24.5%] bg-[#e9e9e9]"></div>
                <img src="{{ asset('images/auth-city.png') }}" alt=""
                    class="absolute left-[1.25%] h-[86.75%] w-[99.58%] object-contain">
                <img src="{{ asset('images/auth-bus.png') }}" alt=""
                    class="absolute top-[31.76%] left-[14.72%] h-[63.16%] w-[72.92%] object-contain">
                <img src="{{ asset('images/auth-person-left.png') }}" alt=""
                    class="absolute top-[52.63%] -left-[0.83%] h-[31.4%] w-[36.11%] object-contain">
                <img src="{{ asset('images/auth-person-right.png') }}" alt=""
                    class="absolute top-[52.63%] left-[24.72%] h-[32.31%] w-[37.36%] object-contain">
            </div>
            <div class="absolute inset-0 bg-primary/80"></div>
        </div>
    </main>
</body>
</html>
