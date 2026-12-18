PERBAIKAN KOLOM REALISASI – RINCIAN PELABUHAN & BANDARA

Masalah:
Tabel Rincian capaian per pelabuhan & bandara hanya menampilkan Wilayah Kerja,
Target, dan Capaian. Kolom Realisasi tidak dirender walaupun data actual tersedia.

Perbaikan:
- Menambahkan kolom Realisasi pada tabel wilayah kerja.
- Mengambil nilainya dari properti actual hasil pemetaan sel Google Sheets.
- Mempertahankan kolom Target dan Capaian serta fitur lainnya.

Pemasangan:
Salin public/js/sakira-capaian-premium.js ke folder public/js/ aplikasi,
menimpa file lama. Lalu bersihkan cache:
php artisan optimize:clear
Hard refresh browser (Ctrl+F5).

Catatan:
Agar kolom Realisasi terisi, setiap baris wilayah di menu Pemetaan Sel harus
memiliki Sel Realisasi yang menunjuk ke sel angka realisasi pada Google Sheets.
Jika Sel Realisasi kosong atau menunjuk ke sel yang salah, kolom tetap tampil
namun nilainya bisa kosong/0.
