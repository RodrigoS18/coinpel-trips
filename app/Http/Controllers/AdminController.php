<?php

namespace App\Http\Controllers;

use App\Http\Requests\ResetAdminPasswordRequest;
use App\Http\Requests\StoreAdminRequest;
use App\Http\Requests\UpdateAdminRequest;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use League\Flysystem\FilesystemException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class AdminController extends Controller
{
    public function index(): View
    {
        Gate::authorize('viewAny', User::class);

        return view('admins.index', [
            'admins' => User::orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', User::class);

        return view('admins.create');
    }

    public function store(StoreAdminRequest $request): RedirectResponse
    {
        $validated = $request->safe()->except(['profile_photo']);
        $actorId = auth()->id();
        $newPhoto = $this->uploadPhoto($request->file('profile_photo'));

        try {
            $admin = DB::transaction(function () use ($validated, $actorId, $newPhoto) {
                $actor = User::whereKey($actorId)
                    ->lockForUpdate()
                    ->first();

                abort_unless($actor, 403);
                abort_if($actor->must_change_password, 403);

                Gate::forUser($actor)->authorize('create', User::class);

                $admin = new User($validated);
                $admin->profile_photo_path = $newPhoto;
                if (! $admin->save()) {
                    throw ValidationException::withMessages(['name' => 'Não foi possível cadastrar o usuário.']);
                }

                return $admin;
            });
        } catch (UniqueConstraintViolationException $exception) {
            $this->deletePhoto($newPhoto);

            return back()
                ->withInput($request->only(['name', 'email']))
                ->withErrors([
                    'email' => 'Este e-mail já está cadastrado.',
                ]);
        } catch (Throwable $exception) {
            $this->deletePhoto($newPhoto);

            throw $exception;
        }

        return redirect()->route('admins.index')
            ->with('success', "Usuário {$admin->name} cadastrado com sucesso!");
    }

    public function show(User $admin): View
    {
        Gate::authorize('view', $admin);

        return view('admins.show', [
            'admin' => $admin,
        ]);
    }

    public function edit(User $admin): View
    {
        Gate::authorize('update', $admin);

        return view('admins.edit', [
            'admin' => $admin,
        ]);

    }

    public function update(UpdateAdminRequest $request, User $admin): RedirectResponse
    {
        $validated = $request->safe()->except(['profile_photo', 'remove_photo']);
        $newPhoto = $this->uploadPhoto($request->file('profile_photo'));
        $remove = $request->boolean('remove_photo');
        $oldPhoto = null;

        try {
            $updated = DB::transaction(function () use ($admin, $validated, $newPhoto, $remove, &$oldPhoto) {
                [$actor, $target] = $this->getLockedUsers($admin);
                Gate::forUser($actor)->authorize('update', $target);

                if ($newPhoto || $remove) {
                    $oldPhoto = $target->profile_photo_path;
                    $target->profile_photo_path = $newPhoto;
                }

                return $target->update($validated);
            });
        } catch (Throwable $exception) {
            $this->deletePhoto($newPhoto);

            throw $exception;
        }

        if (! $updated) {
            $this->deletePhoto($newPhoto);

            return back()
                ->withInput($request->only(['name', 'email']))
                ->with('error', 'Não foi possível atualizar o usuário.');
        }

        // A foto anterior só pode ser removida depois da confirmação no banco.
        if (! $this->deletePhoto($oldPhoto)) {
            return redirect()->route('admins.index')
                ->with('error', 'Usuário atualizado, mas não foi possível remover a fotografia anterior.');
        }

        return redirect()->route('admins.index')
            ->with('success', "Usuário {$validated['name']} editado com sucesso!");
    }

    public function destroy(User $admin): RedirectResponse
    {
        $photo = null;
        $deleted = DB::transaction(function () use ($admin, &$photo) {
            [$actor, $target] = $this->getLockedUsers($admin);

            Gate::forUser($actor)->authorize('delete', $target);

            $photo = $target->profile_photo_path;

            return $target->delete();
        });

        if (! $deleted) {
            return back()
                ->with('error', 'Não foi possível excluir o usuário.');
        }

        if (! $this->deletePhoto($photo)) {
            return redirect()->route('admins.index')
                ->with('error', 'Usuário excluído, mas não foi possível remover a fotografia.');
        }

        return redirect()->route('admins.index')
            ->with('success', "Usuário {$admin->name} excluído com sucesso!");
    }

    public function photo(User $admin): StreamedResponse
    {
        Gate::authorize('view', $admin);
        $disk = Storage::disk('local');
        $path = $admin->profile_photo_path;

        abort_unless($path && $disk->exists($path), 404);

        return $disk->response($path, null, ['Cache-Control' => 'private, no-store']);
    }

    private function uploadPhoto(?UploadedFile $photo): ?string
    {
        if (! $photo) {
            return null;
        }

        $name = $photo->hashName();
        try {
            $path = $photo->storeAs('users', $name, 'local');
            if ($path !== false) {
                return $path;
            }
        } catch (FilesystemException $exception) {
            Log::warning('Falha ao gravar fotografia de usuário.');
        }

        $this->deletePhoto('users/'.$name);

        throw ValidationException::withMessages(['profile_photo' => 'Não foi possível salvar a fotografia.']);
    }

    private function deletePhoto(?string $path): bool
    {
        if (! $path) {
            return true;
        }

        try {
            if (Storage::disk('local')->delete($path)) {
                return true;
            }
        } catch (FilesystemException $exception) {
            // A falha deve ser registrada sem expor o caminho privado.
        }

        Log::warning('Falha ao remover fotografia de usuário.');

        return false;
    }

    public function promote(User $admin): RedirectResponse
    {
        return $this->changeAdminLevel($admin, true);
    }

    public function demote(User $admin): RedirectResponse
    {
        return $this->changeAdminLevel($admin, false);
    }

    public function resetPassword(ResetAdminPasswordRequest $request, User $admin): RedirectResponse
    {
        $validated = $request->validated();

        $updated = DB::transaction(function () use ($admin, $validated) {
            [$actor, $target] = $this->getLockedUsers($admin);

            Gate::forUser($actor)->authorize('resetPassword', $target);

            // Confirma a senha atual do Administrador Geral.
            if (! Hash::check($validated['current_password'], $actor->password)) {
                throw ValidationException::withMessages([
                    'current_password' => 'A senha atual está incorreta.',
                ]);
            }

            // Impede a reutilização da senha anterior.
            if (Hash::check($validated['password'], $target->password)) {
                throw ValidationException::withMessages([
                    'password' => 'A nova senha deve ser diferente da anterior.',
                ]);
            }

            $target->password = $validated['password'];
            $target->must_change_password = true;

            if (! $target->save()) {
                return false;
            }

            // Encerra as sessões do administrador afetado.
            DB::table('sessions')
                ->where('user_id', $target->id)
                ->delete();

            return true;
        });

        if (! $updated) {
            return back()
                ->with('error', 'Não foi possível redefinir a senha.');
        }

        return redirect()->route('admins.index')
            ->with('success', "Senha de {$admin->name} redefinida com sucesso!");
    }

    private function getLockedUsers(User $admin): array
    {
        $actorId = auth()->id();

        abort_if($actorId === null, 403);

        $users = User::whereIn('id', [$actorId, $admin->id])
            ->orderBy('id')
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        $actor = $users->get($actorId);
        $target = $users->get($admin->id);

        abort_unless($actor, 403);
        abort_unless($target, 404);

        return [$actor, $target];
    }

    private function changeAdminLevel(
        User $admin,
        bool $shouldBeSuperAdmin
    ): RedirectResponse {

        $ability = $shouldBeSuperAdmin ? 'promote' : 'demote';

        $saved = DB::transaction(function () use (
            $admin,
            $ability,
            $shouldBeSuperAdmin
        ) {
            [$actor, $target] = $this->getLockedUsers($admin);

            Gate::forUser($actor)->authorize($ability, $target);

            $target->is_super_admin = $shouldBeSuperAdmin;

            return $target->save();
        });

        if (! $saved) {
            return back()
                ->with('error', 'Não foi possível alterar o nível de acesso.');
        }

        $message = $shouldBeSuperAdmin
            ? "Usuário {$admin->name} promovido a Administrador Geral!"
            : "Usuário {$admin->name} rebaixado para administrador!";

        return redirect()->route('admins.index')
            ->with('success', $message);
    }
}
