<?php
// ====== KONFIGURASI MITRA KOS ======
define('DB_HOST', 'localhost');
define('DB_NAME', 'mitra_kos');
define('DB_USER', 'root');
define('DB_PASS', '');          // XAMPP default: kosong
define('APP_NAME', 'Mitra Kos');
// Panjang minimal password. Mode demo: 4. Naikkan (mis. 8) saat masuk fase beta/produksi.
define('PASSWORD_MIN', 4);
// Kosongkan agar otomatis terdeteksi. Isi manual bila perlu, contoh: '/mitra-kos'
define('BASE_URL', '');
date_default_timezone_set('Asia/Jakarta');
