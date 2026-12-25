<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVehicleRequest;
use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VehicleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): Collection
    {
        return Vehicle::all();
    }

    public function create(): View
    {
        return view('vehicles.create', [
            'amenities' => Vehicle::AMENITIES,
        ]);
    }

    public function store(StoreVehicleRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        // Checkboxes desmarcados não são enviados pelo formulário.
        foreach (array_keys(Vehicle::AMENITIES) as $amenity) {
            $validated[$amenity] = $request->boolean($amenity);
        }

        $vehicle = Vehicle::create($validated);

        return redirect('/vehicles')
            ->with('success', "Veículo {$vehicle->name} cadastrado com sucesso!");
    }

    public function show(Vehicle $vehicle): Vehicle
    {
        return $vehicle;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
