<?php

namespace App\Http\Controllers;

use App\Http\Requests\ResetAdminPasswordRequest;
use App\Http\Requests\StoreAdminRequest;
use App\Http\Requests\UpdateAdminRequest;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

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
        $validated = $request->validated();
        $actorId = auth()->id();

        try {
            $admin = DB::transaction(function () use ($validated, $actorId) {
                $actor = User::whereKey($actorId)
                    ->lockForUpdate()
                    ->first();

                abort_unless($actor, 403);
                abort_if($actor->must_change_password, 403);

                Gate::forUser($actor)->authorize('create', User::class);

                return User::create($validated);
            });
        } catch (UniqueConstraintViolationException $exception) {
            return back()
                ->withInput($request->only(['name', 'email']))
                ->withErrors([
                    'email' => 'Este e-mail já está cadastrado.',
                ]);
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
        $validated = $request->validated();

        $updated = DB::transaction(function () use ($admin, $validated) {
            [$actor, $target] = $this->getLockedUsers($admin);

            Gate::forUser($actor)->authorize('update', $target);

            return $target->update($validated);
        });

        if (! $updated) {
            return back()
                ->withInput($request->only(['name', 'email']))
                ->with('error', 'Não foi possível atualizar o usuário.');
        }

        return redirect()->route('admins.index')
            ->with('success', "Usuário {$validated['name']} editado com sucesso!");
    }

    public function destroy(User $admin): RedirectResponse
    {
        $deleted = DB::transaction(function () use ($admin) {
            [$actor, $target] = $this->getLockedUsers($admin);

            Gate::forUser($actor)->authorize('delete', $target);

            return $target->delete();
        });

        if (! $deleted) {
            return back()
                ->with('error', 'Não foi possível excluir o usuário.');
        }

        return redirect()->route('admins.index')
            ->with('success', "Usuário {$admin->name} excluído com sucesso!");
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
