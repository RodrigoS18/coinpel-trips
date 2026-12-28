<x-layouts.app title="Detalhes da viagem">
    <x-trip-panel title="Detalhes">
        <div class="space-y-6 wrap-anywhere">
            <div class="text-center">
                <h2 class="flex items-center justify-center gap-3 text-xl font-medium">
                    <span>{{ $trip->origin }}</span>
                    <img src="{{ asset('images/trip-detail-arrow.svg') }}" alt="para" class="shrink-0">
                    <span>{{ $trip->destination }}</span>
                </h2>
                <p class="mt-1 mb-4 text-data">{{ $trip->name }}</p>
                <x-trip-status :trip="$trip" />
            </div>

            @php
                $sections = [
                    'Sobre a viagem' => [
                        'Finalidade da viagem' => $trip->trip_type,
                        'Partida' => $trip->departure_at->format('d/m/Y H:i'),
                        'Chegada' => $trip->arrival_at->format('d/m/Y H:i'),
                        'Passagem avulsa' => 'R$ ' . number_format($trip->ticket_price, 2, ',', '.'),
                        'Passageiros' => $trip->passenger_count,
                    ],
                    'Dados do veículo' => [
                        'Veículo' => $trip->vehicle->name . ' - ' . $trip->vehicle->vehicle_type,
                        'Capacidade' => $trip->vehicle->capacity,
                        'Placa' => $trip->vehicle->license_plate,
                        'Modelo' => $trip->vehicle->model,
                    ],
                    'Motorista' => [
                        'Nome' => $trip->driver->name,
                        'Matrícula' => $trip->driver->registration_number,
                    ],
                ];
            @endphp

            @foreach ($sections as $heading => $items)
                <section class="border-t border-divider pt-4">
                    <h3 class="mb-3 font-medium">
                        {{ $heading }}
                        @if ($loop->first)
                            <x-trip-timezone />
                        @endif
                    </h3>
                    <dl class="space-y-2 text-sm">
                        @foreach ($items as $label => $value)
                            <div class="flex justify-between gap-4">
                                <dt class="shrink-0 text-data">{{ $label }}</dt>
                                <dd class="text-right">{{ $value }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </section>
            @endforeach
        </div>

        <div class="mt-auto grid gap-gutter pt-8">
            @if ($trip->isScheduled())
                <a href="{{ route('trips.edit', $trip) }}" id="edit-trip" data-panel-open class="primary-button">
                    Editar viagem
                </a>
                <x-trip-cancel :trip="$trip" panel />
            @endif
            <a href="{{ route('trips.index') }}" data-panel-close class="secondary-button">Voltar</a>
        </div>
    </x-trip-panel>
</x-layouts.app>
