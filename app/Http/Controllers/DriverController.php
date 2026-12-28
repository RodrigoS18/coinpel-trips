<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDriverRequest;
use App\Http\Requests\UpdateDriverRequest;
use App\Models\Driver;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use League\Flysystem\FilesystemException;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class DriverController extends Controller
{
    private function saveDriver(StoreDriverRequest $request, Driver $driver): void
    {
        DB::transaction(function () use ($request, $driver) {
            $this->handleProfilePhoto($request, $driver);

            try {
                if (! $driver->save()) {
                    throw new RuntimeException(
                        'Não foi possível salvar o motorista.'
                    );
                }
            } catch (Throwable $exception) {
                // Remove apenas a nova fotografia se a gravação falhar.
                if ($request->hasFile('profile_photo')) {
                    $this->deleteProfilePhoto($driver->profile_photo_path);
                }

                throw $exception;
            }
        });
    }

    private function deleteProfilePhoto(?string $photoPath): bool
    {
        if (! $photoPath) {
            return true;
        }

        try {
            $deleted = Storage::disk('local')->delete($photoPath);

            if (! $deleted) {
                Log::warning('Falha ao remover fotografia de motorista.');
            }

            return $deleted;
        } catch (FilesystemException $exception) {
            Log::error('Erro de armazenamento ao remover fotografia.');

            return false;
        }
    }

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

        $this->saveDriver($request, $driver);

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

        $this->saveDriver($request, $driver);

        // Remove a foto anterior somente após persistir a nova.
        if (
            $driver->wasChanged('profile_photo_path')
            && ! $this->deleteProfilePhoto($oldPhoto)
        ) {
            return redirect()->route('drivers.index')
                ->with('error', 'Motorista atualizado, mas houve uma falha ao remover a fotografia anterior.');
        }

        return redirect()->route('drivers.index')
            ->with('success', "Motorista {$driver->name} editado com sucesso!");
    }

    public function destroy(Driver $driver): RedirectResponse
    {
        $photoPath = $driver->profile_photo_path;

        try {
            $deleted = $driver->delete();
        } catch (QueryException $exception) {
            if (! in_array((string) $exception->getCode(), ['23001', '23503'], true)) {
                throw $exception;
            }

            return redirect()->route('drivers.index')
                ->with('error', 'Não é possível excluir um motorista com viagens vinculadas.');
        }

        if (! $deleted) {
            return redirect()->route('drivers.index')
                ->with('error', 'Não foi possível excluir o motorista.');
        }

        // Remove a fotografia somente após excluir o motorista.
        if (! $this->deleteProfilePhoto($photoPath)) {
            return redirect()->route('drivers.index')
                ->with('error', 'Motorista excluído, mas houve uma falha ao remover a fotografia.');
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

    public function photo(Driver $driver): StreamedResponse
    {
        abort_unless(auth()->check(), 403);

        $photoPath = $driver->profile_photo_path;
        $disk = Storage::disk('local');

        abort_unless($photoPath && $disk->exists($photoPath), 404);

        return $disk->response($photoPath, null, [
            'Cache-Control' => 'private, no-store',
        ]);
    }
}
