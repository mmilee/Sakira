<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Support\SakiraPasswordRecovery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class PasswordResetLinkController extends Controller
{
    public function create(): Response
    {
        return response()->view('auth.forgot-password')->header('Cache-Control', 'no-store, private')->header('Referrer-Policy', 'no-referrer');
    }

    public function store(Request $request, SakiraPasswordRecovery $recovery): RedirectResponse
    {
        $email = $request->input('email');
        if (is_string($email)) $request->merge(['email' => Str::lower(trim($email))]);
        $validated = $request->validate(['email' => ['bail', 'required', 'string', 'email:rfc', 'max:254']], ['email.email' => 'Masukkan alamat email yang valid.']);
        $key = 'sakira-reset-request:'.hash('sha256', $validated['email'].'|'.$request->ip());
        if (! RateLimiter::tooManyAttempts($key, 3)) {
            RateLimiter::hit($key, 60);
            try {
                if ($recovery->problems()) return back()->withInput($request->only('email'))->withErrors(['email' => 'Layanan pengiriman email belum siap. Silakan hubungi pengelola SaKiRa.']);
                app()->terminating(static function () use ($recovery, $validated): void { $recovery->send($validated['email']); });
            } catch (\Throwable $e) {
                Log::warning('SaKiRa: konfigurasi pemulihan belum siap.', ['jenis' => $e::class]);
                return back()->withInput($request->only('email'))->withErrors(['email' => 'Layanan pengiriman email belum siap. Silakan hubungi pengelola SaKiRa.']);
            }
        }
        return back()->with('status', SakiraPasswordRecovery::MESSAGE);
    }
}
