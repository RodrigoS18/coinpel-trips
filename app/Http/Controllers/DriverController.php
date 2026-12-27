<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDriverRequest;
use App\Http\Requests\UpdateDriverRequest;
use App\Models\Driver;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class DriverController extends Controller
{
    public function index(): View
    {
        return view('drivers.index', [
            'drivers' => Driver::orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('drivers.create');
    }

    public function store(StoreDriverRequest $request): RedirectResponse
    {
        $validated = $request->safe()->except(['profile_photo']);

        $driver = new Driver;
        $driver->fill($validated);

        $this->handleProfilePhoto($request, $driver);

        $driver->save();

        return redirect()->route('drivers.index')
            ->with('success', "Motorista {$driver->name} cadastrado com sucesso!");
    }

    public function show(Driver $driver): View
    {
        return view('drivers.show', [
            'driver' => $driver,
        ]);
    }

    public function edit(Driver $driver): View
    {
        return view('drivers.edit', [
            'driver' => $driver,
        ]);
    }

    public function update(UpdateDriverRequest $request, Driver $driver): RedirectResponse
    {
        $validated = $request->safe()->except(['profile_photo']);
        $oldPhoto = $driver->profile_photo_path;

        $driver->fill($validated);

        $this->handleProfilePhoto($request, $driver);

        $driver->save();

        // Remove a foto anterior somente após persistir a nova.
        if ($oldPhoto && $driver->wasChanged('profile_photo_path')) {
            Storage::disk('local')->delete($oldPhoto);
        }

        return redirect()->route('drivers.index')
            ->with('success', "Motorista {$driver->name} editado com sucesso!");
    }

    public function destroy(Driver $driver): RedirectResponse
    {
        $photoPath = $driver->profile_photo_path;
        $deleted = $driver->delete();

        if (! $deleted) {
            return back()
                ->with('error', 'Não foi possível excluir o motorista.');
        }

        if ($photoPath) {
            Storage::disk('local')->delete($photoPath);
        }

        return redirect()->route('drivers.index')
            ->with('success', "Motorista {$driver->name} excluído com sucesso!");
    }

    private function handleProfilePhoto(StoreDriverRequest $request, Driver $driver): void
    {
        if (! $request->hasFile('profile_photo')) {
            return;
        }

        $path = $request->file('profile_photo')->store('drivers', 'local');

        if ($path === false) {
            throw ValidationException::withMessages([
                'profile_photo' => 'Não foi possível salvar a foto.',
            ]);
        }

        $driver->profile_photo_path = $path;
    }
}
