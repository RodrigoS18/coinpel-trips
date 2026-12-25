<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVehicleRequest;
use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Collection;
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

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
{
    return view('vehicles.create', [
        'amenities' => Vehicle::AMENITIES,
    ]);
}

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreVehicleRequest $request): array
    {
       $validated = $request->validated();

       foreach (array_keys(Vehicle::AMENITIES) as $amenity) {
            $validated[$amenity] = $request->boolean($amenity); 
        }

        return $validated;

    }

    /**
     * Display the specified resource.
     */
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
