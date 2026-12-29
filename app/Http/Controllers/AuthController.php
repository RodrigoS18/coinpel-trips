<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->validated();

        // Identifica as tentativas pela combinação de e-mail e IP.
        $key = 'login:'.hash(
            'sha256',
            strtolower($credentials['email']).'|'.$request->ip()
        );

        // Verifica se o limite de tentativas foi atingido.
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);

            return back()
                ->withErrors([
                    'email' => "Muitas tentativas de login. Tente novamente em {$seconds} segundos.",
                ])
                ->withInput($request->only('email'));
        }

        if (! Auth::attempt($credentials)) {
            RateLimiter::hit($key, 60);

            return back()
                ->withErrors([
                    'email' => 'E-mail ou senha incorretos.',
                ])
                ->withInput($request->only('email'));
        }

        RateLimiter::clear($key);

        $request->session()->regenerate();

        return redirect()->intended(route('vehicles.index'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
