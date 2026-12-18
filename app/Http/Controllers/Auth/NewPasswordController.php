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
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class NewPasswordController extends Controller
{
    public function create(Request $request): Response
    {
        return response()->view('auth.reset-password', ['request' => $request])
            ->header('Cache-Control', 'no-store, private')->header('Referrer-Policy', 'no-referrer');
    }

    public function store(Request $request, SakiraPasswordRecovery $recovery): RedirectResponse
    {
        $email = $request->input('email');
        if (is_string($email)) $request->merge(['email' => Str::lower(trim($email))]);
        try {
            $validated = $request->validate([
                'token' => ['bail', 'required', 'string', 'regex:/\A[a-f0-9]{64}\z/D'],
                'email' => ['bail', 'required', 'string', 'email:rfc', 'max:254'],
                'password' => ['bail', 'required', 'string', 'min:8', 'max:1024', Password::defaults(), 'confirmed'],
            ], [
                'token.*' => 'Tautan reset tidak valid. Minta tautan baru dari Lupa kata sandi.',
                'email.email' => 'Masukkan alamat email yang valid.',
                'password.min' => 'Gunakan sandi baru minimal 8 karakter.',
                'password.confirmed' => 'Pengulangan sandi baru belum sama.',
            ]);
            if (config('hashing.driver') === 'bcrypt' && strlen($validated['password']) > 72) throw ValidationException::withMessages(['password' => 'Sandi baru melebihi batas 72 byte. Gunakan sandi yang lebih pendek.']);
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput($request->only('email'));
        }
        $key = 'sakira-reset-submit:'.hash('sha256', $validated['email'].'|'.$request->ip());
        $success = false;
        if (! RateLimiter::tooManyAttempts($key, 5)) {
            RateLimiter::hit($key, 60);
            try { $success = $recovery->reset($validated); }
            catch (\Throwable $e) { Log::warning('SaKiRa: pemulihan sandi tidak selesai.', ['jenis' => $e::class]); }
        }
        if (! $success) return back()->withInput($request->only('email'))->withErrors(['email' => 'Tautan tidak valid, sudah kedaluwarsa, atau sudah digunakan. Minta tautan baru melalui Lupa kata sandi.']);
        RateLimiter::clear($key);
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('status', 'Kata sandi berhasil diperbarui. Silakan masuk dengan email dan sandi SaKiRa yang baru.');
    }
}
