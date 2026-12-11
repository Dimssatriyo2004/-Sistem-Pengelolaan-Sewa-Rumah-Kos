<?php
require __DIR__ . '/../includes/bootstrap.php';
require_role('pemilik');

$id = (int)($_GET['id'] ?? 0);
$kamar = $id ? one('SELECT * FROM kamar WHERE id = ?', [$id]) : null;
if ($id && !$kamar) { flash('error', 'Kamar tidak ditemukan.'); redirect('pemilik/kamar.php'); }

$FAS = ['Kasur', 'Lemari', 'Meja belajar', 'AC', 'Kipas angin', 'Kamar mandi dalam', 'WiFi'];
$f = [
    'nomor_kamar' => $kamar['nomor_kamar'] ?? '',
    'harga' => $kamar['harga'] ?? '',
    'ukuran' => $kamar['ukuran'] ?? '',
    'fasilitas' => $kamar ? array_filter(array_map('trim', explode(',', (string)$kamar['fasilitas']))) : [],
    'keterangan' => $kamar['keterangan'] ?? '',
];
$err = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $f['nomor_kamar'] = trim($_POST['nomor_kamar'] ?? '');
    $f['harga'] = preg_replace('/\D/', '', (string)($_POST['harga'] ?? ''));
    $f['ukuran'] = trim($_POST['ukuran'] ?? '');
    $f['fasilitas'] = array_values(array_intersect($FAS, (array)($_POST['fasilitas'] ?? [])));
    $f['keterangan'] = trim($_POST['keterangan'] ?? '');

    if ($f['nomor_kamar'] === '' || mb_strlen($f['nomor_kamar']) > 20) $err['nomor_kamar'] = 'Isi nomor / nama kamar (maks. 20 karakter).';
    elseif (one('SELECT id FROM kamar WHERE nomor_kamar = ? AND id <> ?', [$f['nomor_kamar'], $id])) $err['nomor_kamar'] = 'Nomor kamar sudah dipakai.';
    if ($f['harga'] === '' || (int)$f['harga'] <= 0) $err['harga'] = 'Isi harga per bulan dengan angka lebih dari 0.';

    if (!$err) {
        $fas = implode(', ', $f['fasilitas']);
        if ($kamar) {
            q('UPDATE kamar SET nomor_kamar = ?, harga = ?, ukuran = ?, fasilitas = ?, keterangan = ? WHERE id = ?',
                [$f['nomor_kamar'], (int)$f['harga'], $f['ukuran'], $fas, $f['keterangan'], $id]);
            flash('success', 'Data kamar berhasil diperbarui. Perubahan harga berlaku untuk tagihan berikutnya.');
        } else {
            q("INSERT INTO kamar (nomor_kamar, harga, ukuran, fasilitas, keterangan, status) VALUES (?, ?, ?, ?, ?, 'Kosong')",
                [$f['nomor_kamar'], (int)$f['harga'], $f['ukuran'], $fas, $f['keterangan']]);
            flash('success', 'Kamar baru berhasil ditambahkan.');
        }
        redirect('pemilik/kamar.php');
    }
}

render_header(['role' => 'pemilik', 'active' => 'kamar',
    'title' => $kamar ? 'Ubah Data Kamar' : 'Tambah Kamar',
    'sub' => $kamar ? 'Perbarui informasi Kamar ' . $kamar['nomor_kamar'] : 'Isi data kamar baru yang akan disewakan',
    'crumb' => 'Kelola Kamar  /  ' . ($kamar ? 'Ubah Kamar' : 'Tambah Kamar')]);
?>
<form class="card" method="post" style="max-width:880px;padding:32px;gap:24px">
  <?= csrf_field() ?>
  <div class="row">
    <?= field('Nomor / nama kamar', 'nomor_kamar', $f['nomor_kamar'], ['ph' => 'Contoh: 105', 'err' => $err['nomor_kamar'] ?? '']) ?>
    <?= field('Harga per bulan (Rp)', 'harga', $f['harga'], ['ph' => 'Contoh: 750000', 'type' => 'number', 'min' => 1, 'err' => $err['harga'] ?? '']) ?>
  </div>
  <div class="field">
    <label>Fasilitas kamar</label>
    <div class="chips">
      <?php foreach ($FAS as $x): ?>
        <label class="chip"><input type="checkbox" name="fasilitas[]" value="<?= e($x) ?>"<?= in_array($x, $f['fasilitas'], true) ? ' checked' : '' ?>><span><?= e($x) ?></span></label>
      <?php endforeach; ?>
    </div>
  </div>
  <div class="row">
    <?= field('Status kamar', 'status_tampil', $kamar['status'] ?? 'Kosong', ['disabled' => true, 'hint' => 'Status berubah otomatis: Terisi saat ada penyewa, Kosong saat penyewa dihapus.']) ?>
    <?= field('Ukuran kamar (opsional)', 'ukuran', $f['ukuran'], ['ph' => 'Contoh: 3 × 4 m']) ?>
  </div>
  <?= field('Keterangan tambahan (opsional)', 'keterangan', $f['keterangan'], ['type' => 'textarea', 'rows' => 3, 'ph' => 'Tulis catatan lain tentang kamar ini…']) ?>
  <div class="form-actions">
    <button class="btn btn-primary" type="submit"><?= $kamar ? 'Simpan Perubahan' : 'Simpan Kamar' ?></button>
    <a class="btn btn-secondary" href="<?= e(url('pemilik/kamar.php')) ?>">Batal</a>
  </div>
</form>
<?php render_footer();
