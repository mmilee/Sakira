<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="referrer" content="same-origin">
  <title>Ubah Kata Sandi — SaKiRa</title>
  <link rel="stylesheet" href="{{ asset('css/sakira-login-admin.css') }}?v=20261101-admin-4">
  <script src="{{ asset('js/sakira-login-admin.js') }}?v=20261101-admin-1" defer></script>
</head>
<body id="sakira-admin-login">
  <div class="sa-backdrop" aria-hidden="true"><img src="{{ asset('images/sakira-login-office.jpg') }}" alt=""></div>
  <main class="sa-card sa-password-card">
    <section class="sa-intro" aria-label="Akun SaKiRa">
      <img class="sa-intro-flower" src="{{ asset('images/sakira-login-flower.png') }}" alt="" aria-hidden="true">
      <div class="sa-brand">
        <div class="sa-ministry"><img src="{{ asset('images/sakira-login-mark.png') }}" alt="Kementerian Kesehatan"><span>KEMENTERIAN<br>KESEHATAN<br>REPUBLIK<br>INDONESIA</span></div>
        <span class="sa-brand-divider" aria-hidden="true"></span><strong>SaKiRa</strong>
      </div>
      <p class="sa-eyebrow">PENGATURAN AKUN</p>
      <h1>Akun terjaga.<br><span>Kinerja berlanjut.</span></h1>
      <p class="sa-description">Perbarui kata sandi untuk akses pengelolaan SaKiRa Anda.</p>
      <footer class="sa-institution">Balai Kekarantinaan Kesehatan<br>Kelas I Banjarmasin</footer>
    </section>
    <section class="sa-form-panel" aria-labelledby="sa-password-title">
      <img class="sa-form-flower" src="{{ asset('images/sakira-login-flower.png') }}" alt="" aria-hidden="true">
      <div class="sa-form-content">
        <span class="sa-admin-badge">@include('auth.sakira-admin-icon',['icon'=>'shield']) Akses admin</span>
        <h2 id="sa-password-title">Ubah kata sandi</h2>
        <p class="sa-introduction">Isi sandi saat ini dan sandi baru. Tekan ikon mata untuk melihat ketikan.</p>
        @if (session('status'))<div class="sa-notice" role="status">{{ session('status') }}</div>@endif
        <form method="post" action="{{ route('sakira.password.update') }}">
          @csrf
          @method('put')
          @foreach ([['current_password','Kata sandi saat ini','current-password'],['password','Kata sandi baru','new-password'],['password_confirmation','Ulangi kata sandi baru','new-password']] as [$field,$label,$autocomplete])
          <div class="sa-field">
            <label for="sa-change-{{ $field }}">{{ $label }}</label>
            <div class="sa-input-wrap">
              <span class="sa-input-icon">@include('auth.sakira-admin-icon',['icon'=>'lock'])</span>
              <input id="sa-change-{{ $field }}" type="password" name="{{ $field }}" placeholder="{{ $label }}" required maxlength="1024" @if ($field !== 'current_password') minlength="8" @endif autocomplete="{{ $autocomplete }}" @error($field) aria-invalid="true" aria-describedby="sa-error-{{ $field }}" @enderror>
              <button class="sa-password-toggle" type="button" data-sa-password-toggle aria-controls="sa-change-{{ $field }}" aria-label="Tampilkan kata sandi" aria-pressed="false" hidden>@include('auth.sakira-admin-icon',['icon'=>'eye'])</button>
            </div>
            @error($field)<p class="sa-error" id="sa-error-{{ $field }}" role="alert">{{ $message }}</p>@enderror
          </div>
          @endforeach
          <p class="sa-password-hint">Sandi baru minimal 8 karakter.</p>
          <button type="submit" class="sa-submit"><span>Simpan kata sandi</span>@include('auth.sakira-admin-icon',['icon'=>'arrow-right'])</button>
        </form>
        <div class="sa-back"><a href="{{ route('dashboard') }}">@include('auth.sakira-admin-icon',['icon'=>'arrow-left']) Kembali ke beranda</a></div>
      </div>
    </section>
  </main>
</body>
</html>
