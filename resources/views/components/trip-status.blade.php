@props(['trip'])

@php
    [$label, $color] = match ($trip->currentStatus()) {
        \App\Models\Trip::STATUS_SCHEDULED => ['Agendada', 'bg-primary/10 text-primary'],
        \App\Models\Trip::STATUS_IN_PROGRESS => ['Em andamento', 'bg-trip-progress/30 text-yellow-950'],
        \App\Models\Trip::STATUS_COMPLETED => ['Concluída', 'bg-trip-completed/30 text-green-950'],
        \App\Models\Trip::STATUS_CANCELLED => ['Cancelada', 'bg-trip-cancelled/15 text-red-900'],
    };
@endphp

<span class="inline-block rounded-control px-2.5 py-1 text-sm font-medium {{ $color }}">
    {{ $label }}
</span>
