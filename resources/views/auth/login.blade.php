<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk — SaKiRa</title>
    <link rel="stylesheet" href="{{ asset('css/sakira-ui.css') }}">
    <link rel="stylesheet" href="{{ asset('css/sakira-background.css') }}">
    <link rel="stylesheet" href="{{ asset('css/sakira-auth.css') }}">
<link rel="stylesheet" href="{{ asset('css/sakira-typography.css') }}">
</head>
<body class="login-page">
    <main class="login-panel">
        <section class="login-intro" aria-label="Tentang SaKiRa">
            <img class="login-logo" src="{{ asset('images/sakira.png') }}" alt="Logo SaKiRa">
            <span class="eyebrow">Akuntabilitas · Transparansi · Kinerja</span>
            <h1>Kinerja terukur.<br><span class="auth-highlight">Langkah terarah.</span></h1>
            <p>Satu ruang untuk perencanaan, pengukuran, dan pelaporan kinerja.</p>
            <ul class="auth-features" aria-label="Fungsi SaKiRa">
                <li><span class="auth-feature-icon" aria-hidden="true">◎</span><div><strong>Perencanaan</strong><small>Susun arah dan target kinerja.</small></div></li>
                <li><span class="auth-feature-icon" aria-hidden="true">▥</span><div><strong>Pengukuran</strong><small>Pantau realisasi dan capaian.</small></div></li>
                <li><span class="auth-feature-icon" aria-hidden="true">▤</span><div><strong>Pelaporan</strong><small>Rangkum hasil kinerja tahunan.</small></div></li>
            </ul>
            <footer>Balai Kekarantinaan Kesehatan<br>Kelas I Banjarmasin</footer>
        </section>
        <section class="login-form" aria-labelledby="login-heading">
            <div class="auth-mobile-brand"><img src="{{ asset('images/sakira.png') }}" alt="Logo SaKiRa"><strong>SaKiRa</strong></div>
            <h2 id="login-heading">Selamat datang</h2>
            <p>Masuk ke akun Anda untuk melanjutkan ke SaKiRa.</p>
            @if (session('status'))
                <div class="form-notice" role="status">{{ session('status') }}</div>
            @endif
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="form-field">
                    <label for="email">Alamat email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                    @error('email') <p id="email-error" class="form-error" role="alert">{{ $message }}</p> @enderror
                </div>
                <div class="form-field">
                    <label for="password">Kata sandi</label>
                    <x-sakira-password-input id="password" name="password" />
                    @error('password') <p id="password-error" class="form-error" role="alert">{{ $message }}</p> @enderror
                </div>
                <div class="login-options">
                    <label><input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}> Ingat saya</label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}">Lupa kata sandi?</a>
                    @endif
                </div>
                <button class="login-submit" type="submit">Masuk ke SaKiRa →</button>
            </form>
            @if (Route::has('register'))
                <div class="auth-divider">Belum punya akun?</div>
                
            @endif
            <p class="login-caption">Sistem Akuntabilitas Kinerja<br>BKK Kelas I Banjarmasin</p>
        </section>
    </main>
    <script type="module" src="{{ asset('js/sakira-auth.js') }}"></script>
@include('components.sakira-panorama')
<link rel="stylesheet" href="{{ asset('css/sakira-panorama.css') }}?v=20261022-4">
<script defer src="{{ asset('js/sakira-panorama.js') }}?v=20261022-4"></script>
</body>
</html>
