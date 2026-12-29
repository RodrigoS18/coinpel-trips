<x-layouts.app title="Detalhes do veículo">
    @php
        $details = [
            'Placa' => $vehicle->license_plate,
            'Modelo' => $vehicle->model,
            'Chassi' => $vehicle->chassis,
            'Capacidade de passageiros' => $vehicle->capacity,
            'Tipo de veículo' => $vehicle->vehicle_type,
            'Tipo de assento' => $vehicle->seat_type,
            'Ano' => $vehicle->year,
        ];
    @endphp

    <article class="mx-auto max-w-4xl lg:pt-2">
        <a href="{{ route('vehicles.index') }}" class="inline-flex min-h-11 items-center gap-2 text-primary hover:underline">
            <svg aria-hidden="true" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m10 5-7 7 7 7M3 12h17" />
            </svg>
            Voltar para veículos
        </a>

        <header class="mt-4 flex flex-wrap items-center gap-4 border-b border-divider pb-6">
            <span class="grid size-14 shrink-0 place-items-center rounded-full bg-primary">
                @if (preg_match('/^van\b/iu', trim($vehicle->vehicle_type)))
                    <svg aria-hidden="true" class="size-8 text-violet-200" viewBox="0 0 32 32" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 22H5V11a2 2 0 0 1 2-2h13l7 7v6h-4m-10 0h6M18 9v7h9M9 13h4" />
                        <circle cx="11" cy="22" r="2" /><circle cx="21" cy="22" r="2" />
                    </svg>
                @else
                    <img src="{{ asset('images/bus.svg') }}" alt="">
                @endif
            </span>
            <div class="min-w-0 flex-1">
                <p class="text-sm text-data">Nome de identificação</p>
                <h1 class="text-2xl font-medium wrap-anywhere text-heading">{{ $vehicle->name }}</h1>
            </div>
            <a href="{{ route('vehicles.edit', $vehicle) }}" data-panel-open class="primary-button max-sm:w-full max-lg:min-h-12">
                Editar veículo
            </a>
        </header>

        <dl class="grid grid-cols-2 gap-x-4 gap-y-6 border-b border-divider py-7 md:grid-cols-3">
            @foreach ($details as $label => $value)
                <div class="min-w-0">
                    <dt class="text-sm text-data">{{ $label }}</dt>
                    <dd class="mt-1 wrap-anywhere">{{ $value }}</dd>
                </div>
            @endforeach
        </dl>

        <h2 class="mt-7 mb-4 text-xl font-medium">Comodidades</h2>
        <dl class="grid gap-x-8 sm:grid-cols-2">
            @foreach ($amenities as $amenity => $label)
                <div class="flex items-center justify-between gap-3 border-b border-divider py-3">
                    <dt class="flex items-center gap-3">
                        <span class="grid size-8 place-items-center">
                            <img src="{{ asset('images/' . $amenity . '.svg') }}" alt=""
                                @class(['opacity-60 grayscale' => ! $vehicle->{$amenity}])>
                        </span>
                        {{ $label }}
                    </dt>
                    <dd @class(['font-medium text-primary' => $vehicle->{$amenity}, 'text-data' => ! $vehicle->{$amenity}])>
                        {{ $vehicle->{$amenity} ? 'Sim' : 'Não' }}
                    </dd>
                </div>
            @endforeach
        </dl>
    </article>
</x-layouts.app>
