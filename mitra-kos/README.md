# Mitra Kos — Sistem Manajemen Kost (PHP native + MySQL)

Website untuk pemilik dan penyewa kost, dibuat sesuai desain Figma dan diagram (use case, activity, class).

## Kebutuhan
- PHP 7.4+ (disarankan 8.x) dengan ekstensi PDO MySQL
- MySQL / MariaDB
- Paling mudah: **XAMPP** (Apache + MySQL)

## Cara memasang (XAMPP)
1. Salin folder `mitra-kos` ke `C:\xampp\htdocs\` (Linux/Mac: `/opt/lampp/htdocs/`).
2. Jalankan Apache dan MySQL, buka **phpMyAdmin** → tab *Import* → pilih `database.sql` → Go.
3. Periksa `config.php` (host, user, password database). Default XAMPP: user `root`, password kosong.
4. Buka `http://localhost/mitra-kos/install.php`:
   - isi nama, username, dan password pemilik,
   - centang "data contoh" bila ingin mencoba dengan 8 kamar + 6 penyewa (password penyewa contoh: `penyewa123`; tanggal masuk bervariasi: 2, 10, 8, 25, 30, dan 17).
5. **Hapus file `install.php`**, lalu masuk di `http://localhost/mitra-kos/`.

## Aturan bisnis yang diterapkan
| Aturan | Implementasi |
|---|---|
| Tagihan otomatis sesuai tanggal masuk, ditagih ulang tiap 1 bulan | `includes/tagihan_service.php` — dijalankan saat login & membuka halaman tagihan/dashboard. Opsional lewat cron: `php cron/buat_tagihan.php` |
| Tanggal masuk 29–31 pada bulan pendek | Dipakai hari terakhir bulan tersebut |
| Harga tagihan tidak berubah bila harga kamar diubah | Harga disalin ke `tagihan.total_tagihan` saat tagihan dibuat |
| Jumlah bayar tidak boleh melebihi sisa tagihan | Divalidasi di server (dengan `SELECT … FOR UPDATE` agar aman dari klik ganda) |
| Kamar tidak bisa dihapus | Hanya tambah & ubah |
| Hapus penyewa | Status `Dihapus`, kamar jadi Kosong, akun nonaktif, riwayat tagihan tetap tersimpan |
| Penyewa ganti password sendiri | Wajib password lama, minimal `PASSWORD_MIN` karakter (default 4 untuk demo; naikkan di `config.php`), beda dari lama, konfirmasi cocok |
| Pemilik dapat mengatur ulang password penyewa | Halaman Ubah Penyewa |
| Login | Hanya benar / salah (tanpa penguncian akun) |
| Status keluhan | Terkirim → Dibaca (otomatis saat pemilik membuka) → Dibalas |
| Badge notifikasi di sidebar | Tagihan belum lunas, keluhan belum dibalas |

## Keamanan
Password disimpan sebagai teks biasa (tanpa hash) di kolom `users.password` sesuai permintaan. Cocok untuk demo/tugas; untuk produksi sebaiknya kembali memakai `password_hash`.

Query memakai prepared statement (PDO), token CSRF di semua form POST, output di-escape, session diregenerasi saat login, dan setiap halaman memeriksa peran di sisi server. Penyewa hanya bisa membuka tagihan & keluhan miliknya sendiri.

## Struktur
```
config.php            pengaturan database
database.sql          skema tabel
install.php           pemasangan awal (hapus setelah dipakai)
login.php logout.php index.php
includes/             bootstrap, layout & komponen UI, layanan tagihan otomatis
assets/               style.css, app.js
pemilik/              dashboard, kamar, penyewa, tagihan, keluhan
penyewa/              dashboard, profil, ubah_data, tagihan, keluhan
cron/                 buat_tagihan.php
```

## Daftar uji cepat
1. Login pemilik → Dashboard tampil. Login dengan password salah → "Username atau password salah."
2. Tambah kamar → muncul di daftar dengan status Kosong. Tidak ada tombol Hapus.
3. Tambah penyewa (tanggal masuk hari ini) → kamar jadi Terisi, tagihan pertama langsung muncul di Kelola Tagihan.
4. Detail tagihan → terima pembayaran sebagian, lalu lebihi sisa (harus ditolak), lalu lunasi (status jadi Lunas).
5. Login penyewa → cek tagihan, ubah password, ajukan keluhan. Pemilik membalas → status penyewa berubah Dibalas.
6. Hapus penyewa → kamar Kosong, penyewa tidak bisa login lagi.
