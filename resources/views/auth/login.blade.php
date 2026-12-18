<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Masuk Admin — SaKiRa</title>
  <link rel="stylesheet" href="{{ asset('css/sakira-login-admin.css') }}?v=20261101-admin-4">
  <script src="{{ asset('js/sakira-login-admin.js') }}?v=20261101-admin-1" defer></script>
</head>
<body id="sakira-admin-login">
  <div class="sa-backdrop" aria-hidden="true"><img src="{{ asset('images/sakira-login-office.jpg') }}" alt="" fetchpriority="high"></div>
  <main class="sa-card">
    <section class="sa-intro" aria-label="Tentang SaKiRa">
      <svg class="sa-waves" viewBox="0 0 550 720" preserveAspectRatio="none" aria-hidden="true"><path d="M60 720C160 630 180 450 550 380M120 720C220 620 235 490 550 430M200 720C280 600 340 530 550 490M300 720C380 625 445 580 550 560" fill="none" stroke="currentColor" stroke-width="1"/></svg>
      <img class="sa-intro-flower" src="{{ asset('images/sakira-login-flower.png') }}" alt="" aria-hidden="true">
      <div class="sa-brand">
        <div class="sa-ministry"><img src="{{ asset('images/sakira-login-mark.png') }}" alt="Kementerian Kesehatan"><span>KEMENTERIAN<br>KESEHATAN<br>REPUBLIK<br>INDONESIA</span></div>
        <span class="sa-brand-divider" aria-hidden="true"></span><strong>SaKiRa</strong>
      </div>
      <p class="sa-eyebrow">AKUNTABILITAS · TRANSPARANSI · KINERJA</p>
      <h1>Kinerja terukur.<br><span>Langkah terarah.</span></h1>
      <p class="sa-description">Satu ruang untuk perencanaan, pengukuran, dan pelaporan kinerja.</p>
      <ul class="sa-features">
        <li><span class="sa-feature-icon">@include('auth.sakira-admin-icon',['icon'=>'target'])</span><div><strong>Perencanaan</strong><span>Susun arah dan target kinerja.</span></div></li>
        <li><span class="sa-feature-icon">@include('auth.sakira-admin-icon',['icon'=>'chart'])</span><div><strong>Pengukuran</strong><span>Pantau realisasi dan capaian.</span></div></li>
        <li><span class="sa-feature-icon">@include('auth.sakira-admin-icon',['icon'=>'report'])</span><div><strong>Pelaporan</strong><span>Rangkum hasil kinerja tahunan.</span></div></li>
      </ul>
      <footer class="sa-institution">Balai Kekarantinaan Kesehatan<br>Kelas I Banjarmasin</footer>
    </section>
    <section class="sa-form-panel" aria-labelledby="sa-login-title">
      <img class="sa-form-flower" src="{{ asset('images/sakira-login-flower.png') }}" alt="" aria-hidden="true">
      <div class="sa-form-content">
        <span class="sa-admin-badge">@include('auth.sakira-admin-icon',['icon'=>'shield']) Akses admin</span>
        <h2 id="sa-login-title">Selamat datang</h2>
        <p class="sa-introduction">Masuk dengan email Anda untuk mengelola SaKiRa.</p>
        @if (session('status'))<div class="sa-notice" role="status">{{ session('status') }}</div>@endif
        <form method="post" action="{{ route('login') }}">
          @csrf
          <input type="hidden" name="remember" value="1">
          <div class="sa-field">
            <label for="sa-email">Email</label>
            <div class="sa-input-wrap"><span class="sa-input-icon">@include('auth.sakira-admin-icon',['icon'=>'user'])</span>
              <input id="sa-email" type="email" inputmode="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email" maxlength="254" required autofocus autocomplete="username" autocapitalize="none" spellcheck="false" @error('email') aria-invalid="true" aria-describedby="sa-email-error" @enderror>
            </div>
            @error('email')<p class="sa-error" id="sa-email-error" role="alert">{{ $message }}</p>@enderror
          </div>
          <div class="sa-field">
            <label for="sa-password">Kata sandi</label>
            <div class="sa-input-wrap"><span class="sa-input-icon">@include('auth.sakira-admin-icon',['icon'=>'lock'])</span>
              <input id="sa-password" type="password" name="password" placeholder="Masukkan kata sandi" required autocomplete="current-password" @error('password') aria-invalid="true" aria-describedby="sa-password-error" @enderror>
              <button class="sa-password-toggle" type="button" data-sa-password-toggle aria-controls="sa-password" aria-label="Tampilkan kata sandi" aria-pressed="false" hidden>@include('auth.sakira-admin-icon',['icon'=>'eye'])</button>
            </div>
            @error('password')<p class="sa-error" id="sa-password-error" role="alert">{{ $message }}</p>@enderror
          </div>
          @if (\Illuminate\Support\Facades\Route::has('password.request'))<div class="sa-forgot"><a href="{{ route('password.request') }}">Lupa kata sandi?</a></div>@endif
          <button type="submit" class="sa-submit"><span>Masuk ke SaKiRa</span>@include('auth.sakira-admin-icon',['icon'=>'arrow-right'])</button>
        </form>
        <div class="sa-back"><a href="{{ route('dashboard') }}">@include('auth.sakira-admin-icon',['icon'=>'arrow-left']) Kembali ke beranda</a></div>
        <p class="sa-caption">Sistem Akuntabilitas Kinerja Terpadu<br>BKK Kelas I Banjarmasin</p>
      </div>
    </section>
  </main>
</body>
</html>
