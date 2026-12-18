<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\View\View;

class AdminPasswordResetController extends Controller
{
    public function create(): View
    {
        return view('auth.admin-forgot-password');
    }

    public function email(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        // Only an account explicitly marked as admin may request a reset.
        $admin = User::query()
            ->where('email', $request->input('email'))
            ->where('is_admin', true)
            ->first();

        // Use a generic response to avoid revealing whether an email is registered.
        if (! $admin) {
            return back()->with('status', 'Jika email tersebut terdaftar sebagai admin, tautan pemulihan akan dikirim.');
        }

        $status = Password::broker()->sendResetLink([
            'email' => $admin->email,
        ]);

        return $status === Password::RESET_LINK_SENT
            ? back()->with('status', 'Tautan pemulihan telah dikirim jika email dapat dijangkau. Periksa kotak masuk dan folder spam.')
            : back()->withErrors(['email' => __($status)]);
    }

    public function resetForm(string $token): View
    {
        return view('auth.admin-reset-password', ['token' => $token]);
    }

    public function reset(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', PasswordRule::defaults()],
        ]);

        $status = Password::broker()->reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                // Re-check role when the token is redeemed, not only when requested.
                abort_unless((bool) $user->is_admin, 403, 'Hanya akun admin yang dapat mengatur ulang kata sandi.');

                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('status', 'Kata sandi admin berhasil diperbarui. Silakan masuk kembali.')
            : back()->withErrors(['email' => [__($status)]]);
    }
}
