<?php
return [
    // Simpan JSON akun layanan di luar folder public dan git.
    'credentials' => env('SAKIRA_GOOGLE_CREDENTIALS'),
    // Sesuaikan dengan atribut admin proyek. Tidak dapat diubah lewat formulir.
    'admin_column' => 'role',
    'admin_value' => 'admin',
];
