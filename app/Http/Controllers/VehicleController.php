<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVehicleRequest;
use App\Http\Requests\UpdateVehicleRequest;
use App\Models\Vehicle;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class VehicleController extends Controller
{
    public function index(): View
    {
        return view('vehicles.index', [
            'vehicles' => Vehicle::orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('vehicles.create', [
            'amenities' => Vehicle::AMENITIES,
        ]);
    }

    public function store(StoreVehicleRequest $request): RedirectResponse
    {
        $vehicle = Vehicle::create($request->validated());

        return redirect()->route('vehicles.index')
            ->with('success', "Veículo {$vehicle->name} cadastrado com sucesso!");
    }

    public function show(Vehicle $vehicle): View
    {
        return view('vehicles.show', [
            'vehicle' => $vehicle,
            'amenities' => Vehicle::AMENITIES,
        ]);
    }

    public function edit(Vehicle $vehicle): View
    {
        return view('vehicles.edit', [
            'vehicle' => $vehicle,
            'amenities' => Vehicle::AMENITIES,
        ]);
    }

    public function update(UpdateVehicleRequest $request, Vehicle $vehicle): RedirectResponse
    {
        $vehicle->update($request->validated());

        return redirect()->route('vehicles.index')
            ->with('success', "Veículo {$vehicle->name} editado com sucesso!");
    }

    public function destroy(Vehicle $vehicle): RedirectResponse
    {
        try {
            $deleted = $vehicle->delete();
        } catch (QueryException $exception) {
            if (! in_array((string) $exception->getCode(), ['23001', '23503'], true)) {
                throw $exception;
            }

            return redirect()->route('vehicles.index')
                ->with('error', 'Não é possível excluir um veículo com viagens vinculadas.');
        }

        if (! $deleted) {
            return redirect()->route('vehicles.index')
                ->with('error', 'Não foi possível excluir o veículo.');
        }

        return redirect()->route('vehicles.index')
            ->with('success', "Veículo {$vehicle->name} excluído com sucesso!");
    }
}
