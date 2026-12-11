<?php
require __DIR__ . '/../includes/bootstrap.php';
$u = require_role('penyewa');
$me = penyewa_saya($u['id']);

$f = ['nama_lengkap' => $me['nama_lengkap'], 'no_hp' => $me['no_hp'], 'email' => $me['email'], 'alamat_asal' => $me['alamat_asal']];
$err = []; $errPw = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $aksi = $_POST['aksi'] ?? '';
    if ($aksi === 'password') {
        $lama = (string)($_POST['password_lama'] ?? '');
        $baru = (string)($_POST['password_baru'] ?? '');
        $konf = (string)($_POST['konfirmasi'] ?? '');
        if (!hash_equals((string)$u['password'], $lama)) $errPw['password_lama'] = 'Password lama salah.';
        if (strlen($baru) < PASSWORD_MIN) $errPw['password_baru'] = 'Password baru minimal ' . PASSWORD_MIN . ' karakter.';
        elseif ($baru === $lama) $errPw['password_baru'] = 'Password baru harus berbeda dari password lama.';
        if ($konf !== $baru) $errPw['konfirmasi'] = 'Konfirmasi tidak cocok dengan password baru.';
        if (!$errPw) {
            q('UPDATE users SET password = ? WHERE id = ?', [$baru, $u['id']]);
            session_regenerate_id(true);
            flash('success', 'Password berhasil diubah.');
            redirect('penyewa/ubah_data.php');
        }
    } else {
        $f['nama_lengkap'] = trim($_POST['nama_lengkap'] ?? '');
        $f['no_hp'] = trim($_POST['no_hp'] ?? '');
        $f['email'] = trim($_POST['email'] ?? '');
        $f['alamat_asal'] = trim($_POST['alamat_asal'] ?? '');
        if ($f['nama_lengkap'] === '') $err['nama_lengkap'] = 'Nama lengkap wajib diisi.';
        if (!preg_match('/^[0-9+\-\s]{8,20}$/', $f['no_hp'])) $err['no_hp'] = 'Isi nomor HP yang valid.';
        if ($f['email'] !== '' && !filter_var($f['email'], FILTER_VALIDATE_EMAIL)) $err['email'] = 'Format email tidak valid.';
        if ($f['alamat_asal'] === '') $err['alamat_asal'] = 'Alamat asal wajib diisi.';
        if (!$err) {
            q('UPDATE penyewa SET nama_lengkap = ?, no_hp = ?, email = ?, alamat_asal = ? WHERE id = ?',
                [$f['nama_lengkap'], $f['no_hp'], $f['email'] ?: null, $f['alamat_asal'], $me['id']]);
            flash('success', 'Data diri berhasil diperbarui.');
            redirect('penyewa/profil.php');
        }
    }
}

render_header(['role' => 'penyewa', 'active' => 'profil', 'title' => 'Ubah Data Diri',
    'sub' => 'Perbarui data diri Anda. Username bersifat tetap.', 'crumb' => 'Profil Saya  /  Ubah Data Diri']);
?>
<div class="grid32">
  <form class="card" method="post" style="padding:32px;gap:20px">
    <?= csrf_field() ?><input type="hidden" name="aksi" value="data">
    <h2>Data diri</h2>
    <?= field('Nama lengkap', 'nama_lengkap', $f['nama_lengkap'], ['err' => $err['nama_lengkap'] ?? '']) ?>
    <?= field('Username', 'username_tampil', $me['username'], ['disabled' => true, 'hint' => 'Username bersifat tetap dan tidak dapat diubah.']) ?>
    <div class="row">
      <?= field('Nomor HP', 'no_hp', $f['no_hp'], ['err' => $err['no_hp'] ?? '']) ?>
      <?= field('Email', 'email', $f['email'], ['err' => $err['email'] ?? '']) ?>
    </div>
    <?= field('Alamat asal', 'alamat_asal', $f['alamat_asal'], ['type' => 'textarea', 'rows' => 3, 'err' => $err['alamat_asal'] ?? '']) ?>
    <div class="form-actions"><button class="btn btn-primary" type="submit">Simpan Perubahan</button><a class="btn btn-secondary" href="<?= e(url('penyewa/profil.php')) ?>">Batal</a></div>
  </form>
  <form class="card" method="post" style="padding:32px;gap:16px">
    <?= csrf_field() ?><input type="hidden" name="aksi" value="password">
    <h2>Ubah password</h2>
    <?= field('Password lama', 'password_lama', '', ['type' => 'password', 'ph' => 'Masukkan password saat ini', 'err' => $errPw['password_lama'] ?? '']) ?>
    <?= field('Password baru', 'password_baru', '', ['type' => 'password', 'ph' => 'Minimal ' . PASSWORD_MIN . ' karakter', 'hint' => 'Minimal ' . PASSWORD_MIN . ' karakter dan berbeda dari password lama.', 'err' => $errPw['password_baru'] ?? '']) ?>
    <?= field('Konfirmasi password baru', 'konfirmasi', '', ['type' => 'password', 'ph' => 'Ketik ulang password baru', 'err' => $errPw['konfirmasi'] ?? '']) ?>
    <button class="btn btn-primary btn-block" type="submit">Simpan Password</button>
    <div class="note">Lupa password lama? Hubungi pemilik kost untuk mengatur ulang password Anda.</div>
  </form>
</div>
<?php render_footer();
