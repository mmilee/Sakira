<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Buat Akun — SaKiRa</title>
    <link rel="stylesheet" href="{{ asset('css/sakira-ui.css') }}">
    <link rel="stylesheet" href="{{ asset('css/sakira-background.css') }}">
    <link rel="stylesheet" href="{{ asset('css/sakira-auth.css') }}">
<link rel="stylesheet" href="{{ asset('css/sakira-typography.css') }}">
</head>
<body class="login-page">
    <main class="login-panel register-panel">
        <section class="login-intro" aria-label="Tentang SaKiRa">
            <img class="login-logo" src="{{ asset('images/sakira.png') }}" alt="Logo SaKiRa">
            <span class="eyebrow">Akuntabilitas · Transparansi · Kinerja</span>
            <h1>Mulai bersama.<br><span class="auth-highlight">Kinerja terarah.</span></h1>
            <p>Satu ruang untuk perencanaan, pengukuran, dan pelaporan kinerja.</p>
            <ul class="auth-features" aria-label="Fungsi SaKiRa">
                <li><span class="auth-feature-icon" aria-hidden="true">◎</span><div><strong>Perencanaan</strong><small>Susun arah dan target kinerja.</small></div></li>
                <li><span class="auth-feature-icon" aria-hidden="true">▥</span><div><strong>Pengukuran</strong><small>Pantau realisasi dan capaian.</small></div></li>
                <li><span class="auth-feature-icon" aria-hidden="true">▤</span><div><strong>Pelaporan</strong><small>Rangkum hasil kinerja tahunan.</small></div></li>
            </ul>
            <footer>Balai Kekarantinaan Kesehatan<br>Kelas I Banjarmasin</footer>
        </section>
        <section class="login-form" aria-labelledby="register-heading">
            <div class="auth-mobile-brand"><img src="{{ asset('images/sakira.png') }}" alt="Logo SaKiRa"><strong>SaKiRa</strong></div>
            <h2 id="register-heading">Buat akun SaKiRa</h2>
            <p>Lengkapi data berikut untuk mulai menggunakan aplikasi.</p>
            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="form-field">
                    <label for="name">Nama lengkap</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" maxlength="255" @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
                    @error('name') <p id="name-error" class="form-error" role="alert">{{ $message }}</p> @enderror
                </div>
                <div class="form-field">
                    <label for="email">Alamat email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" maxlength="255" @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                    @error('email') <p id="email-error" class="form-error" role="alert">{{ $message }}</p> @enderror
                </div>
                <div class="form-field">
                    <label for="password">Kata sandi</label>
                    <x-sakira-password-input id="password" name="password" autocomplete="new-password" />
                    @error('password') <p id="password-error" class="form-error" role="alert">{{ $message }}</p> @enderror
                </div>
                <div class="form-field">
                    <label for="password_confirmation">Konfirmasi kata sandi</label>
                    <x-sakira-password-input id="password_confirmation" name="password_confirmation" autocomplete="new-password" />
                    @error('password_confirmation') <p id="password_confirmation-error" class="form-error" role="alert">{{ $message }}</p> @enderror
                </div>
                <button class="login-submit" type="submit">Buat akun →</button>
            </form>
            <p class="auth-account-switch">Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></p>
            <p class="login-caption">Sistem Akuntabilitas Kinerja<br>BKK Kelas I Banjarmasin</p>
        </section>
    </main>
    <script type="module" src="{{ asset('js/sakira-auth.js') }}"></script>
@include('components.sakira-panorama')
<link rel="stylesheet" href="{{ asset('css/sakira-panorama.css') }}?v=20261022-4">
<script defer src="{{ asset('js/sakira-panorama.js') }}?v=20261022-4"></script>
</body>
</html>
