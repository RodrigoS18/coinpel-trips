<?php

namespace App\Http\Controllers;

use App\Http\Requests\ChangePasswordRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PasswordController extends Controller
{
    public function edit(): View
    {
        return view('auth.change-password');
    }

    public function update(ChangePasswordRequest $request): RedirectResponse
    {
        $user = $request->user();

        $user->password = $request->validated('password');
        $user->must_change_password = false;

        if (! $user->save()) {
            return back()
                ->with('error', 'Não foi possível alterar a senha.');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('vehicles.index'))
            ->with('success', 'Senha alterada com sucesso!');
    }
}
