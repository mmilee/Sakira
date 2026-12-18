<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SakiraAdminPasswordController extends Controller
{
    public function edit(Request $request): View
    {
        abort_unless($request->user()?->is_admin === true, 403);
        return view('auth.sakira-admin-password');
    }

    public function update(Request $request): RedirectResponse
    {
        abort_unless($request->user()?->is_admin === true, 403);
        $validated = $request->validate([
            'current_password' => ['bail', 'required', 'string', 'max:1024', 'current_password:web'],
            'password' => ['bail', 'required', 'string', 'min:8', 'max:1024', Password::defaults(), 'confirmed'],
        ], [
            'current_password.required' => 'Masukkan kata sandi Anda saat ini.',
            'current_password.current_password' => 'Kata sandi saat ini belum cocok. Belum ada perubahan.',
            'password.required' => 'Masukkan kata sandi baru.',
            'password.min' => 'Gunakan kata sandi baru minimal 8 karakter.',
            'password.confirmed' => 'Pengulangan kata sandi baru belum sama.',
        ]);
        if (config('hashing.driver') === 'bcrypt' && strlen($validated['password']) > 72) {
            throw ValidationException::withMessages(['password' => 'Kata sandi baru melebihi batas 72 byte. Gunakan kata sandi yang lebih pendek.']);
        }
        if (Hash::check($validated['password'], $request->user()->getAuthPassword())) {
            throw ValidationException::withMessages(['password' => 'Gunakan kata sandi baru yang berbeda dari sandi lama.']);
        }

        $id = $request->user()->getAuthIdentifier();
        $hash = Hash::make($validated['password']);
        $hasToken = Schema::hasColumn('users', 'remember_token');
        $hasUpdatedAt = Schema::hasColumn('users', 'updated_at');
        $changes = DB::transaction(function () use ($id, $validated, $hash, $hasToken, $hasUpdatedAt): array {
            $latest = DB::table('users')->where('id', $id)->lockForUpdate()->first();
            abort_unless($latest && (bool) $latest->is_admin, 403);
            if (! Hash::check($validated['current_password'], $latest->password)) {
                throw ValidationException::withMessages(['current_password' => 'Kata sandi berubah selama proses. Masukkan sandi saat ini lalu coba lagi.']);
            }
            $changes = ['password' => $hash];
            if ($hasToken) $changes['remember_token'] = Str::random(60);
            if ($hasUpdatedAt) $changes['updated_at'] = now();
            DB::table('users')->where('id', $id)->update($changes);
            return $changes;
        });
        $request->user()->forceFill($changes);
        $request->session()->regenerate();
        $request->session()->regenerateToken();
        $request->session()->put('password_hash_web', $hash);

        return redirect()->route('sakira.password.edit')
            ->with('status', 'Kata sandi berhasil diganti. Gunakan kata sandi baru untuk login berikutnya.');
    }
}
