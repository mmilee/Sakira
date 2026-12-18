PATCH PERBAIKAN NILAI IKK - REFERENSI KOLOM AK

Penyebab yang ditemukan:
Pengaturan indikator memakai sel AK726, AK727, dan seterusnya, tetapi layanan
SakiraIkkSupport sebelumnya hanya meminta rentang A1:M{baris} dari Google Sheets.
Akibatnya kolom AK tidak ikut terbaca sehingga nilai ditampilkan sebagai tanda "—".

Perbaikan:
- Rentang pembacaan sekarang dihitung dari alamat sel indikator.
- Jika indikator memakai AK726, layanan akan membaca sampai kolom AK dan baris 726.
- Mendukung alamat kolom sampai 3 huruf.
- Cache menggunakan versi kunci baru agar hasil lama tidak tertahan.

Pemasangan:
1. Cadangkan file app/Services/SakiraIkkSupport.php.
2. Salin file dari patch ini ke app/Services/SakiraIkkSupport.php (timpa file lama).
3. Jalankan: php artisan optimize:clear
4. Muat ulang halaman dengan Ctrl+F5.

Catatan:
Patch ini memperbaiki pembacaan rentang kolom yang sebelumnya berhenti di M.
Pastikan AK726, AK727, dst. memang berisi nilai indikator di tab yang dipilih.
Pemeriksaan sintaks tidak sama dengan uji koneksi langsung ke Google Sheets.
