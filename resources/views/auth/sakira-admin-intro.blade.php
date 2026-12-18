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
