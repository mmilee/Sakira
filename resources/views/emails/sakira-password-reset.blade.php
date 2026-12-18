<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"></head>
<body style="margin:0;padding:28px 12px;background:#f5f3e9;font-family:Arial,sans-serif;color:#164e40">
  <table role="presentation" width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">
    <table role="presentation" width="560" cellspacing="0" cellpadding="0" style="max-width:560px;width:100%;background:#fffdf5;border:1px solid #d6b66a;border-radius:22px;overflow:hidden">
      <tr><td style="background:#005442;padding:25px 30px;color:#f0d27a"><strong style="font:36px Georgia,serif">SaKiRa</strong><p style="margin:7px 0 0;font-size:12px;color:#f7f1dd">BKK Kelas I Banjarmasin</p></td></tr>
      <tr><td style="padding:30px">
        <h1 style="margin:0 0 18px;font:700 27px Georgia,serif;color:#064c3b">Reset kata sandi</h1>
        <p style="font-size:14px;line-height:1.8">Kami menerima permintaan untuk mengganti kata sandi akun admin SaKiRa Anda.</p>
        <p style="font-size:14px;line-height:1.8">Klik tombol berikut untuk membuat sandi SaKiRa yang baru:</p>
        <p style="margin:25px 0"><a href="{{ $resetUrl }}" style="display:inline-block;background:#005442;color:#fff9e5;padding:14px 23px;border:1px solid #d6b66a;border-radius:14px;text-decoration:none;font-size:14px;font-weight:bold">Buat sandi baru</a></p>
        <p style="font-size:13px;line-height:1.8">Tautan berlaku <strong>{{ $minutes }} menit</strong> dan hanya bisa digunakan sekali.</p>
        <p style="font-size:13px;line-height:1.8">Jika Anda tidak meminta perubahan ini, abaikan email ini. Sandi akun Anda tidak berubah sampai proses reset berhasil.</p>
        <p style="font-size:12px;line-height:1.8;color:#687b6e;border-top:1px solid #e8ddbc;padding-top:18px">Jika tombol tidak terbuka, salin alamat berikut ke browser:<br><a href="{{ $resetUrl }}" style="color:#075c48;word-break:break-all">{{ $resetUrl }}</a></p>
      </td></tr>
      <tr><td style="padding:0 30px 25px;font-size:11px;color:#6c7c70">Sistem Akuntabilitas Kinerja Terpadu</td></tr>
    </table>
  </td></tr></table>
</body></html>
