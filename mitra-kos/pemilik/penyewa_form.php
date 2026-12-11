<?php
require __DIR__ . '/../includes/bootstrap.php';
require_role('pemilik');

$id = (int)($_GET['id'] ?? 0);
$p = null;
if ($id) {
    $p = one("SELECT p.*, u.username FROM penyewa p JOIN users u ON u.id = p.user_id WHERE p.id = ? AND p.status = 'Aktif'", [$id]);
    if (!$p) { flash('error', 'Penyewa tidak ditemukan.'); redirect('pemilik/penyewa.php'); }
}
$f = [
    'nama_lengkap' => $p['nama_lengkap'] ?? '', 'no_hp' => $p['no_hp'] ?? '', 'email' => $p['email'] ?? '',
    'alamat_asal' => $p['alamat_asal'] ?? '', 'id_kamar' => $p['id_kamar'] ?? '',
    'tanggal_masuk' => $p ? tgl_input($p['tanggal_masuk']) : date('Y-m-d'), 'username' => $p['username'] ?? '',
];
$err = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $aksi = $_POST['aksi'] ?? 'simpan';

    if ($p && $aksi === 'reset') {
        $pw = (string)($_POST['password_baru'] ?? '');
        if (strlen($pw) < PASSWORD_MIN) {
            $err['password_baru'] = 'Password minimal ' . PASSWORD_MIN . ' karakter.';
        } else {
            q('UPDATE users SET password = ? WHERE id = ?', [$pw, $p['user_id']]);
            flash('success', 'Password ' . $p['nama_lengkap'] . ' berhasil diatur ulang. Sampaikan password baru kepada penyewa.');
            redirect('pemilik/penyewa_form.php?id=' . $id);
        }
    } else {
        $f['nama_lengkap'] = trim($_POST['nama_lengkap'] ?? '');
        $f['no_hp'] = trim($_POST['no_hp'] ?? '');
        $f['email'] = trim($_POST['email'] ?? '');
        $f['alamat_asal'] = trim($_POST['alamat_asal'] ?? '');
        $f['id_kamar'] = (int)($_POST['id_kamar'] ?? 0);
        if (!$p) {
            $f['tanggal_masuk'] = (string)($_POST['tanggal_masuk'] ?? '');
            $f['username'] = trim($_POST['username'] ?? '');
            $pass = (string)($_POST['password'] ?? '');
        }
        if ($f['nama_lengkap'] === '') $err['nama_lengkap'] = 'Nama lengkap wajib diisi.';
        if ($f['no_hp'] === '' || !preg_match('/^[0-9+\-\s]{8,20}$/', $f['no_hp'])) $err['no_hp'] = 'Isi nomor HP yang valid.';
        if ($f['email'] !== '' && !filter_var($f['email'], FILTER_VALIDATE_EMAIL)) $err['email'] = 'Format email tidak valid.';
        if ($f['alamat_asal'] === '') $err['alamat_asal'] = 'Alamat asal wajib diisi.';
        if (!$f['id_kamar']) $err['id_kamar'] = 'Pilih kamar.';
        if (!$p) {
            if (!valid_date($f['tanggal_masuk'])) $err['tanggal_masuk'] = 'Tanggal masuk tidak valid.';
            if (!preg_match('/^[A-Za-z0-9._]{4,30}$/', $f['username'])) $err['username'] = 'Username 4-30 karakter: huruf, angka, titik, atau garis bawah.';
            elseif (one('SELECT id FROM users WHERE username = ?', [$f['username']])) $err['username'] = 'Username sudah dipakai.';
            if (strlen($pass) < PASSWORD_MIN) $err['password'] = 'Password minimal ' . PASSWORD_MIN . ' karakter.';
        }

        if (!$err) {
            $db = db();
            $db->beginTransaction();
            try {
                $km = $db->prepare('SELECT id, status FROM kamar WHERE id = ? FOR UPDATE');
                $km->execute([$f['id_kamar']]);
                $kr = $km->fetch();
                if (!$kr) throw new RuntimeException('Kamar tidak ditemukan.');
                $kamarBerubah = !$p || (int)$p['id_kamar'] !== (int)$f['id_kamar'];
                if ($kamarBerubah && $kr['status'] !== 'Kosong') throw new RuntimeException('Kamar tersebut sudah terisi. Pilih kamar lain.');

                if ($p) {
                    $db->prepare('UPDATE penyewa SET nama_lengkap = ?, no_hp = ?, email = ?, alamat_asal = ?, id_kamar = ? WHERE id = ?')
                       ->execute([$f['nama_lengkap'], $f['no_hp'], $f['email'] ?: null, $f['alamat_asal'], $f['id_kamar'], $id]);
                    if ($kamarBerubah) {
                        if ($p['id_kamar']) $db->prepare("UPDATE kamar SET status = 'Kosong' WHERE id = ?")->execute([$p['id_kamar']]);
                        $db->prepare("UPDATE kamar SET status = 'Terisi' WHERE id = ?")->execute([$f['id_kamar']]);
                    }
                    $idBaru = $id;
                } else {
                    $db->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'penyewa')")
                       ->execute([$f['username'], $pass]);
                    $uid = (int)$db->lastInsertId();
                    $db->prepare('INSERT INTO penyewa (user_id, id_kamar, nama_lengkap, no_hp, email, alamat_asal, tanggal_masuk) VALUES (?, ?, ?, ?, ?, ?, ?)')
                       ->execute([$uid, $f['id_kamar'], $f['nama_lengkap'], $f['no_hp'], $f['email'] ?: null, $f['alamat_asal'], $f['tanggal_masuk']]);
                    $idBaru = (int)$db->lastInsertId();
                    $db->prepare("UPDATE kamar SET status = 'Terisi' WHERE id = ?")->execute([$f['id_kamar']]);
                }
                $db->commit();
                if (!$p) buat_tagihan_otomatis($db, $idBaru);
                flash('success', $p ? 'Data penyewa berhasil diperbarui.' : 'Penyewa berhasil ditambahkan. Tagihan pertama dibuat sesuai tanggal masuk.');
                redirect('pemilik/penyewa.php');
            } catch (RuntimeException $ex) {
                if ($db->inTransaction()) $db->rollBack();
                $err['umum'] = $ex->getMessage();
            } catch (PDOException $ex) {
                if ($db->inTransaction()) $db->rollBack();
                $err['umum'] = 'Terjadi kesalahan saat menyimpan data.';
            }
        }
    }
}

$kamarOpt = ['' => 'Pilih kamar kosong'];
foreach (all("SELECT id, nomor_kamar, harga FROM kamar WHERE status = 'Kosong' OR id = ? ORDER BY nomor_kamar", [$p['id_kamar'] ?? 0]) as $k) {
    $kamarOpt[$k['id']] = 'Kamar ' . $k['nomor_kamar'] . ' · ' . rupiah($k['harga']);
}

render_header(['role' => 'pemilik', 'active' => 'penyewa',
    'title' => $p ? 'Ubah Data Penyewa' : 'Tambah Penyewa',
    'sub' => $p ? 'Perbarui data ' . $p['nama_lengkap'] . ' dan atur ulang password bila diperlukan' : 'Daftarkan penyewa baru sekaligus buat akun loginnya',
    'crumb' => 'Kelola Penyewa  /  ' . ($p ? 'Ubah Penyewa' : 'Tambah Penyewa')]);
if (!empty($err['umum'])) echo '<div class="alert a-error">' . e($err['umum']) . '</div>';
?>
<form method="post" class="stack">
  <?= csrf_field() ?><input type="hidden" name="aksi" value="simpan">
  <div class="grid2">
    <div class="card" style="padding:32px;gap:20px">
      <h2>Data diri</h2>
      <?= field('Nama lengkap', 'nama_lengkap', $f['nama_lengkap'], ['ph' => 'Masukkan nama lengkap', 'err' => $err['nama_lengkap'] ?? '']) ?>
      <?= field('Nomor HP', 'no_hp', $f['no_hp'], ['ph' => 'Contoh: 0812-3456-7890', 'err' => $err['no_hp'] ?? '']) ?>
      <?= field('Email (opsional)', 'email', $f['email'], ['ph' => 'nama@email.com', 'err' => $err['email'] ?? '']) ?>
      <?= field('Alamat asal', 'alamat_asal', $f['alamat_asal'], ['type' => 'textarea', 'rows' => 4, 'ph' => 'Tulis alamat lengkap sesuai KTP', 'err' => $err['alamat_asal'] ?? '']) ?>
    </div>
    <div class="stack">
      <div class="card" style="padding:32px;gap:20px">
        <h2>Kamar yang ditempati</h2>
        <div class="row">
          <?= field('Pilih kamar', 'id_kamar', $f['id_kamar'], ['type' => 'select', 'options' => $kamarOpt, 'err' => $err['id_kamar'] ?? '']) ?>
          <?= field('Tanggal masuk', 'tanggal_masuk', $f['tanggal_masuk'], ['type' => 'date', 'disabled' => (bool)$p, 'err' => $err['tanggal_masuk'] ?? '']) ?>
        </div>
        <div class="note"><?= $p ? 'Tanggal masuk tidak dapat diubah karena menentukan tanggal tagihan.' : 'Tagihan pertama dibuat otomatis pada tanggal masuk, lalu ditagih ulang setiap bulan di tanggal yang sama.' ?></div>
      </div>
      <div class="card" style="padding:32px;gap:20px">
        <h2><?= $p ? 'Akun penyewa' : 'Buat akun penyewa' ?></h2>
        <?php if ($p): ?>
          <?= field('Username', 'username_tampil', $f['username'], ['disabled' => true, 'hint' => 'Username bersifat tetap dan tidak dapat diubah.']) ?>
        <?php else: ?>
          <?= field('Username', 'username', $f['username'], ['ph' => 'Contoh: siti.aulia', 'hint' => 'Username tidak dapat diubah setelah akun dibuat.', 'err' => $err['username'] ?? '']) ?>
          <?= field('Password', 'password', '', ['type' => 'password', 'ph' => 'Minimal ' . PASSWORD_MIN . ' karakter', 'hint' => 'Berikan username dan password ini ke penyewa. Penyewa dapat menggantinya sendiri di menu Profil.', 'err' => $err['password'] ?? '']) ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
  <div class="form-actions">
    <button class="btn btn-primary" type="submit"><?= $p ? 'Simpan Perubahan' : 'Simpan Penyewa' ?></button>
    <a class="btn btn-secondary" href="<?= e(url('pemilik/penyewa.php')) ?>">Batal</a>
  </div>
</form>
<?php if ($p): ?>
<form method="post" class="card" style="max-width:880px;padding:32px;gap:16px;margin-top:20px">
  <?= csrf_field() ?><input type="hidden" name="aksi" value="reset">
  <h2>Atur ulang password</h2>
  <div class="row" style="align-items:flex-end">
    <?= field('Password baru', 'password_baru', '', ['type' => 'password', 'ph' => 'Masukkan password baru', 'hint' => 'Gunakan jika penyewa lupa password. Penyewa dapat menggantinya sendiri di menu Profil.', 'err' => $err['password_baru'] ?? '']) ?>
    <div><button class="btn btn-secondary" type="submit">Ubah Password</button></div>
  </div>
</form>
<?php endif; ?>
<?php render_footer();
