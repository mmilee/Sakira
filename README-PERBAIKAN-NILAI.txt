PATCH PERBAIKAN NILAI PEMETAAN SEL GOOGLE SHEETS

Masalah yang diperbaiki:
1. Pembacaan nilai sel sebelumnya disimpan dalam cache 30 detik dengan kunci hanya berdasarkan tahun dan semester. Akibatnya, perubahan di Google Sheets atau sumber/tab yang berbeda dapat masih menampilkan nilai lama.
2. Nilai angka berformat Indonesia seperti 1.234,56 dan persentase seperti 131,58% sebelumnya dapat gagal dikonversi menjadi angka.

File yang diganti:
app/Services/SakiraCapaianCellMapper.php

Cara pemasangan:
1. Cadangkan file lama.
2. Salin file dari folder app/Services ke lokasi yang sama pada proyek Laravel.
3. Jalankan:
   php artisan optimize:clear
4. Buka kembali halaman Capaian Kinerja dan tekan Perbarui data.

Catatan:
- Patch ini membuat pembacaan sel dilakukan langsung setiap kali endpoint data dipanggil, bukan memakai cache nilai sel.
- Pastikan referensi Sel Nama, Sel Target, Sel Realisasi, dan Sel Capaian menunjuk ke sel yang benar pada tab sumber yang dipilih.
- Jika nilai tetap tidak berubah, periksa apakah rumus pada Google Sheets sudah menghitung ulang dan apakah sel yang dipetakan memang berubah.
- Perbaikan ini belum dapat membuktikan kesesuaian alamat sel dengan spreadsheet pengguna karena file Google Sheets sumber tidak disertakan.
