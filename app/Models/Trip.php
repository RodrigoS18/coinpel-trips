<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Trip extends Model
{
    public const STATUS_SCHEDULED = 'scheduled';

    public const STATUS_IN_PROGRESS = 'in_progress';

    public const STATUS_COMPLETED = 'completed';

    public const STATUS_CANCELLED = 'cancelled';

    public const TYPES = [
        'Turismo',
        'Escolar',
        'Faculdade',
        'Negócios',
        'Eventos',
        'Outros',
    ];

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }

    public function currentStatus(): string
    {
        if ($this->status === self::STATUS_CANCELLED) {
            return self::STATUS_CANCELLED;
        }

        $now = now();

        if ($now < $this->departure_at) {
            return self::STATUS_SCHEDULED;
        }

        if ($now < $this->arrival_at) {
            return self::STATUS_IN_PROGRESS;
        }

        return self::STATUS_COMPLETED;
    }

    public function isScheduled(): bool
    {
        return $this->currentStatus() === self::STATUS_SCHEDULED;
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    protected $fillable = [
        'name',
        'trip_type',
        'origin',
        'destination',
        'departure_at',
        'arrival_at',
        'ticket_price',
        'passenger_count',
        'vehicle_id',
        'driver_id',
    ];

    protected function casts(): array
    {
        return [
            'departure_at' => 'datetime',
            'arrival_at' => 'datetime',
            'ticket_price' => 'decimal:2',
            'passenger_count' => 'integer',
        ];
    }

    #[Scope]
    protected function ongoingOrUpcoming(Builder $query): void
    {
        $query->where('status', '!=', self::STATUS_CANCELLED)
            ->where('arrival_at', '>', now());
    }
}
