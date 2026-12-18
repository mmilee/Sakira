<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="referrer" content="no-referrer"><meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Sandi Baru — SaKiRa</title>
  <link rel="stylesheet" href="{{ asset('css/sakira-login-admin.css') }}?v=20261101-recovery-1">
  <script src="{{ asset('js/sakira-login-admin.js') }}?v=20261101-admin-1" defer></script>
</head>
<body id="sakira-admin-login">
  <div class="sa-backdrop" aria-hidden="true"><img src="{{ asset('images/sakira-login-office.jpg') }}" alt=""></div>
  <main class="sa-card sa-password-card">
    @include('auth.sakira-admin-intro')
    <section class="sa-form-panel" aria-labelledby="sa-reset-title">
      <img class="sa-form-flower" src="{{ asset('images/sakira-login-flower.png') }}" alt="" aria-hidden="true">
      <div class="sa-form-content">
        <span class="sa-admin-badge">@include('auth.sakira-admin-icon',['icon'=>'shield']) Pemulihan akun admin</span>
        <h2 id="sa-reset-title">Buat sandi baru</h2>
        <p class="sa-introduction">Atur kata sandi baru untuk masuk kembali ke SaKiRa.</p>
        @error('token')<div class="sa-error" role="alert">{{ $message }}</div>@enderror
        <form method="post" action="{{ route('password.store') }}">
          @csrf
          <input type="hidden" name="token" value="{{ $request->route('token') }}">
          <div class="sa-field">
            <label for="sa-reset-email">Email</label>
            <div class="sa-input-wrap"><span class="sa-input-icon">@include('auth.sakira-admin-icon',['icon'=>'user'])</span>
              <input id="sa-reset-email" type="email" name="email" value="{{ old('email', $request->input('email')) }}" required maxlength="254" autocomplete="username" @error('email') aria-invalid="true" aria-describedby="sa-reset-email-error" @enderror>
            </div>
            @error('email')<p class="sa-error" id="sa-reset-email-error" role="alert">{{ $message }}</p>@enderror
          </div>
          @foreach ([['password','Kata sandi baru'],['password_confirmation','Ulangi kata sandi baru']] as [$field,$label])
          <div class="sa-field">
            <label for="sa-reset-{{ $field }}">{{ $label }}</label>
            <div class="sa-input-wrap"><span class="sa-input-icon">@include('auth.sakira-admin-icon',['icon'=>'lock'])</span>
              <input id="sa-reset-{{ $field }}" type="password" name="{{ $field }}" placeholder="{{ $label }}" required minlength="8" maxlength="1024" autocomplete="new-password" @error($field) aria-invalid="true" aria-describedby="sa-reset-error-{{ $field }}" @enderror>
              <button class="sa-password-toggle" type="button" data-sa-password-toggle aria-controls="sa-reset-{{ $field }}" aria-label="Tampilkan kata sandi" aria-pressed="false" hidden>@include('auth.sakira-admin-icon',['icon'=>'eye'])</button>
            </div>
            @error($field)<p class="sa-error" id="sa-reset-error-{{ $field }}" role="alert">{{ $message }}</p>@enderror
          </div>
          @endforeach
          <p class="sa-password-hint">Minimal 8 karakter. Gunakan sandi yang panjang dan unik.</p>
          <button type="submit" class="sa-submit"><span>Simpan sandi baru</span>@include('auth.sakira-admin-icon',['icon'=>'arrow-right'])</button>
        </form>
        <div class="sa-back"><a href="{{ route('password.request') }}">Minta tautan reset baru</a></div>
      </div>
    </section>
  </main>
</body>
</html>
