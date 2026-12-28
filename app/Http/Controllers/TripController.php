<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTripRequest;
use App\Http\Requests\UpdateTripRequest;
use App\Models\Driver;
use App\Models\Trip;
use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TripController extends Controller
{
    private function formOptions(): array
    {
        return [
            'vehicles' => Vehicle::orderBy('name')->get(),
            'drivers' => Driver::where('has_driver_license', true)
                ->orderBy('name')
                ->get(),
        ];
    }

    public function index(): View
    {
        return view('trips.index', [
            'trips' => Trip::with(['vehicle', 'driver'])
                ->orderBy('departure_at')
                ->get(),
        ]);
    }

    public function create(): View
    {
        return view('trips.create', $this->formOptions());
    }

    public function store(StoreTripRequest $request): RedirectResponse
    {
        $trip = Trip::create($request->validated());

        return redirect()->route('trips.index')
            ->with('success', "Viagem {$trip->name} cadastrada com sucesso!");
    }

    public function show(Trip $trip): View
    {
        return view('trips.show', [
            'trip' => $trip->load(['vehicle', 'driver']),
        ]);
    }

    public function edit(Trip $trip): View|RedirectResponse
    {
        if (! $trip->isScheduled()) {
            return redirect()->route('trips.index')
                ->with('error', 'Somente viagens agendadas podem ser editadas.');
        }

        return view('trips.edit', [
            'trip' => $trip,
            ...$this->formOptions(),
        ]);
    }

    public function update(UpdateTripRequest $request, Trip $trip): RedirectResponse
    {
        if (! $trip->isScheduled()) {
            return redirect()->route('trips.index')
                ->with('error', 'Somente viagens agendadas podem ser editadas.');
        }

        if (! $trip->update($request->validated())) {
            return back()
                ->withInput()
                ->with('error', 'Não foi possível atualizar a viagem.');
        }

        return redirect()->route('trips.index')
            ->with('success', "Viagem {$trip->name} atualizada com sucesso!");
    }

    public function destroy(Trip $trip): RedirectResponse
    {
        if (! $trip->isScheduled()) {
            return redirect()->route('trips.index')
                ->with('error', 'Somente viagens agendadas podem ser excluídas.');
        }

        if (! $trip->delete()) {
            return redirect()->route('trips.index')
                ->with('error', 'Não foi possível excluir a viagem.');
        }

        return redirect()->route('trips.index')
            ->with('success', "Viagem {$trip->name} excluída com sucesso!");
    }

    public function cancel(Trip $trip): RedirectResponse
    {
        if (! $trip->isScheduled()) {
            return redirect()->route('trips.index')
                ->with('error', 'Somente viagens agendadas podem ser canceladas.');
        }

        $trip->status = Trip::STATUS_CANCELLED;

        if (! $trip->save()) {
            return redirect()->route('trips.index')
                ->with('error', 'Não foi possível cancelar a viagem.');
        }

        return redirect()->route('trips.index')
            ->with('success', "Viagem {$trip->name} cancelada com sucesso!");
    }
}
