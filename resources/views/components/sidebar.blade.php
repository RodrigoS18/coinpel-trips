@php
    $modules = [
        ['label' => 'Clientes', 'icon' => 'clients'],
        ['label' => 'Motoristas', 'icon' => 'drivers', 'route' => 'drivers'],
        ['label' => 'Estatísticas', 'icon' => 'statistics'],
        ['label' => 'Veículos', 'icon' => 'bus', 'route' => 'vehicles'],
        ['label' => 'Viagens', 'icon' => 'bus', 'document' => true, 'route' => 'trips'],
        ['label' => 'Contratos', 'icon' => 'contracts'],
        ['label' => 'Pacotes', 'icon' => 'packages'],
    ];
@endphp

<nav aria-label="Módulos" class="pb-6 font-navigation text-white lg:pt-[22px]">
    <img src="{{ asset('images/coinpel.png') }}" alt="Coinpel" width="124" height="82" class="mx-auto lg:ml-[34px]">

    <ul class="mt-[31px] space-y-2 lg:space-y-[24px]">
        @foreach ($modules as $module)
            <li @class(['lg:pt-1' => isset($module['document'])])>
                @isset($module['route'])
                    @php($active = request()->routeIs($module['route'] . '.*'))
                    <a
                        href="{{ route($module['route'] . '.index') }}"
                        @if ($active) aria-current="page" @endif
                        @class(['sidebar-item hover:bg-white/10', 'bg-nav-active' => $active])
                    >
                        <span class="relative grid size-8 place-items-center">
                            <img src="{{ asset('images/' . $module['icon'] . '.svg') }}" alt="" class="size-8 object-contain">
                            @isset($module['document'])
                                <img src="{{ asset('images/trip-document.svg') }}" alt="" class="absolute right-0 bottom-1">
                            @endisset
                        </span>
                        {{ $module['label'] }}
                    </a>
                @else
                    <span
                        class="sidebar-item cursor-not-allowed text-on-primary/80"
                        aria-disabled="true"
                        title="Módulo em desenvolvimento"
                    >
                        <span class="relative grid size-8 place-items-center">
                            <img src="{{ asset('images/' . $module['icon'] . '.svg') }}" alt="">
                        </span>
                        {{ $module['label'] }}
                    </span>
                @endisset
            </li>
        @endforeach
    </ul>
</nav>
