<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="referrer" content="no-referrer"><meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Lupa Kata Sandi — SaKiRa</title>
  <link rel="stylesheet" href="{{ asset('css/sakira-login-admin.css') }}?v=20261101-recovery-1">
</head>
<body id="sakira-admin-login">
  <div class="sa-backdrop" aria-hidden="true"><img src="{{ asset('images/sakira-login-office.jpg') }}" alt=""></div>
  <main class="sa-card sa-recovery-card">
    @include('auth.sakira-admin-intro')
    <section class="sa-form-panel" aria-labelledby="sa-recovery-title">
      <img class="sa-form-flower" src="{{ asset('images/sakira-login-flower.png') }}" alt="" aria-hidden="true">
      <div class="sa-form-content">
        <span class="sa-admin-badge">@include('auth.sakira-admin-icon',['icon'=>'shield']) Pemulihan akun admin</span>
        <h2 id="sa-recovery-title">Lupa kata sandi?</h2>
        <p class="sa-introduction">Masukkan email admin Anda. Kami akan mengirim tautan untuk membuat sandi SaKiRa yang baru.</p>
        @if (session('status'))<div class="sa-notice" role="status">{{ session('status') }}</div>@endif
        <form method="post" action="{{ route('password.email') }}">
          @csrf
          <div class="sa-field">
            <label for="sa-recovery-email">Email</label>
            <div class="sa-input-wrap"><span class="sa-input-icon">@include('auth.sakira-admin-icon',['icon'=>'user'])</span>
              <input id="sa-recovery-email" type="email" inputmode="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email admin" maxlength="254" required autofocus autocomplete="username" autocapitalize="none" spellcheck="false" @error('email') aria-invalid="true" aria-describedby="sa-recovery-email-error" @enderror>
            </div>
            @error('email')<p class="sa-error" id="sa-recovery-email-error" role="alert">{{ $message }}</p>@enderror
          </div>
          <button type="submit" class="sa-submit"><span>Kirim tautan reset</span>@include('auth.sakira-admin-icon',['icon'=>'arrow-right'])</button>
        </form>
        <div class="sa-recovery-note"><strong>Periksa kotak masuk Anda</strong><p>Tautan berlaku selama 30 menit dan hanya dapat digunakan sekali. Periksa juga folder Spam.</p></div>
        <div class="sa-back"><a href="{{ route('login') }}">@include('auth.sakira-admin-icon',['icon'=>'arrow-left']) Kembali ke halaman masuk</a></div>
        <p class="sa-caption">Sistem Akuntabilitas Kinerja Terpadu<br>BKK Kelas I Banjarmasin</p>
      </div>
    </section>
  </main>
</body>
</html>
