<?php

namespace App\Http\Requests\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    protected function prepareForValidation(): void
    {
        $email = $this->input('email', $this->input('account'));
        $this->merge(['email' => is_string($email) ? Str::lower(trim($email)) : $email]);
    }

    public function rules(): array
    {
        return ['email' => ['bail', 'required', 'string', 'email:rfc', 'max:254'], 'password' => ['bail', 'required', 'string', 'max:1024']];
    }

    public function attributes(): array { return ['email' => 'email', 'password' => 'kata sandi']; }

    public function messages(): array { return ['email.email' => 'Masukkan alamat email yang valid.']; }

    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();
        $email = Str::lower(trim((string) $this->input('email', '')));
        if (! Schema::hasColumn('users', 'is_admin')) {
            throw ValidationException::withMessages(['email' => 'Akses admin belum dikonfigurasi. Hubungi pengelola SaKiRa.']);
        }

        // Cocokkan email tanpa membedakan huruf besar/kecil, lalu biarkan
        // guard Laravel memverifikasi hash sandi dan status admin.
        $ids = DB::table('users')->where('is_admin', true)->whereRaw('LOWER(email) = ?', [$email])->limit(2)->pluck('id');
        $credentials = ['id' => $ids->count() === 1 ? $ids->first() : -1, 'password' => $this->input('password'), 'is_admin' => true];

        if (! Auth::attempt($credentials, $this->boolean('remember'))) {
            RateLimiter::hit($this->throttleKey());
            throw ValidationException::withMessages(['email' => 'Email atau kata sandi tidak sesuai.']);
        }
        RateLimiter::clear($this->throttleKey());
    }

    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) return;
        event(new Lockout($this));
        $seconds = RateLimiter::availableIn($this->throttleKey());
        throw ValidationException::withMessages(['email' => 'Terlalu banyak percobaan masuk. Coba lagi dalam '.$seconds.' detik.']);
    }

    public function throttleKey(): string
    {
        $email = Str::lower(trim((string) $this->input('email', $this->input('account', ''))));
        return 'sakira-admin-login:'.hash('sha256', $email.'|'.$this->ip());
    }
}
