# SAKIRA_PKL

Versi dasar untuk ruang lingkup laporan PKL: direncanakan memuat 5 kelompok input dan 5 kelompok output.

## Status paket
Paket ini adalah salinan kode sumber SaKiRa dari arsip yang diberikan. Kode sumber asli tidak diubah.

**Penting:** pemisahan fitur pada level Route/Controller/View/Database belum diterapkan pada paket ini. Kedua paket masih membawa baseline kode yang sama agar tidak ada fitur yang terhapus atau aplikasi yang rusak akibat pemisahan yang belum diverifikasi. Daftar 5 input + 5 output dan 8 fitur Skripsi masih perlu dicocokkan satu per satu dengan implementasi nyata sebelum route/menu dinonaktifkan.

## Persiapan
1. Salin `.env.example` menjadi `.env`.
2. Buat database MySQL terpisah untuk paket ini.
3. Isi konfigurasi database pada `.env`.
4. Jalankan `composer install`.
5. Jalankan `php artisan key:generate`.
6. Jalankan migrasi hanya setelah database baru dan backup tersedia: `php artisan migrate`.
7. Jalankan `npm install` lalu `npm run build` bila diperlukan.

## Pemisahan database
Gunakan nama database berbeda:
- PKL: `sakira_pkl`
- Skripsi: `sakira_skripsi`

Jangan arahkan kedua aplikasi ke database produksi yang sama saat pengujian.

## Catatan keamanan
File `.env` asli sengaja tidak disertakan karena dapat berisi kata sandi, token, dan kredensial server. Folder `vendor`, `node_modules`, cache runtime, log, dan snapshot backup runtime juga tidak disertakan; dependensi dapat dipasang kembali sesuai langkah persiapan.
