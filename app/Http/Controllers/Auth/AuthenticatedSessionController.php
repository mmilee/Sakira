<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function createTeam(): View
    {
        return view('auth.team-login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();
        $request->session()->regenerate();
        if ($request->user()?->isTeamAccount()) {
            return redirect()->route('monev.ikk-tim-kerja');
        }
        return redirect()->intended(route('dashboard', absolute: false));
    }

    public function storeTeam(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'username' => ['required', 'string', 'max:60'],
            'password' => ['required', 'string', 'max:1024'],
        ], [], ['username' => 'username', 'password' => 'kata sandi']);

        $username = Str::lower(trim($data['username']));
        $key = 'sakira-team-login:'.hash('sha256', $username.'|'.$request->ip());
        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages(['username' => 'Terlalu banyak percobaan masuk. Coba lagi nanti.']);
        }

        if (! Auth::attempt([
            'username' => $username,
            'password' => $data['password'],
            'is_admin' => false,
        ], $request->boolean('remember'))) {
            RateLimiter::hit($key, 60);
            throw ValidationException::withMessages(['username' => 'Username atau kata sandi tidak sesuai.']);
        }

        $request->session()->regenerate();
        RateLimiter::clear($key);
        abort_unless($request->user()->isTeamAccount(), 403, 'Akun ini bukan akun Tim Kerja yang aktif.');
        return redirect()->route('monev.ikk-verval.index');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
