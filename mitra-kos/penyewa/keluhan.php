<?php
require __DIR__ . '/../includes/bootstrap.php';
$u = require_role('penyewa');
$me = penyewa_saya($u['id']);

$KAT = ['Fasilitas kamar' => 'Fasilitas kamar', 'Kebersihan' => 'Kebersihan', 'Listrik / air' => 'Listrik / air', 'Keamanan' => 'Keamanan', 'Lainnya' => 'Lainnya'];
$f = ['judul' => '', 'kategori' => 'Fasilitas kamar', 'deskripsi' => ''];
$err = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $f['judul'] = trim($_POST['judul'] ?? '');
    $f['kategori'] = (string)($_POST['kategori'] ?? '');
    $f['deskripsi'] = trim($_POST['deskripsi'] ?? '');
    if ($f['judul'] === '' || mb_strlen($f['judul']) > 150) $err['judul'] = 'Isi judul keluhan (maks. 150 karakter).';
    if (!isset($KAT[$f['kategori']])) $err['kategori'] = 'Pilih kategori.';
    if ($f['deskripsi'] === '') $err['deskripsi'] = 'Jelaskan kendala yang Anda alami.';
    if (!$err) {
        q("INSERT INTO keluhan (id_penyewa, judul, kategori, deskripsi, status) VALUES (?, ?, ?, ?, 'Terkirim')", [$me['id'], $f['judul'], $f['kategori'], $f['deskripsi']]);
        flash('success', 'Keluhan berhasil dikirim. Pemilik akan membalasnya.');
        redirect('penyewa/keluhan.php');
    }
}
$riwayat = all('SELECT kl.*, b.isi_balasan, b.tanggal_balas FROM keluhan kl LEFT JOIN balasan_keluhan b ON b.id_keluhan = kl.id WHERE kl.id_penyewa = ? ORDER BY kl.tanggal_keluhan DESC, kl.id DESC', [$me['id']]);

render_header(['role' => 'penyewa', 'active' => 'keluhan', 'title' => 'Ajukan Keluhan',
    'sub' => 'Sampaikan kendala di kamar Anda dan pantau balasan dari pemilik']);
?>
<div class="grid23">
  <form class="card" method="post" style="padding:28px;gap:18px">
    <?= csrf_field() ?>
    <h2>Keluhan baru</h2>
    <?= field('Judul keluhan', 'judul', $f['judul'], ['ph' => 'Contoh: AC tidak dingin', 'err' => $err['judul'] ?? '']) ?>
    <?= field('Kategori', 'kategori', $f['kategori'], ['type' => 'select', 'options' => $KAT, 'err' => $err['kategori'] ?? '']) ?>
    <?= field('Deskripsi', 'deskripsi', $f['deskripsi'], ['type' => 'textarea', 'rows' => 6, 'ph' => 'Jelaskan kendala yang Anda alami…', 'err' => $err['deskripsi'] ?? '']) ?>
    <div class="form-actions"><button class="btn btn-primary" type="submit">Kirim Keluhan</button><a class="btn btn-secondary" href="<?= e(url('penyewa/dashboard.php')) ?>">Batal</a></div>
  </form>
  <div class="card" style="padding:28px;gap:4px">
    <h2 style="margin-bottom:8px">Riwayat keluhan Anda</h2>
    <?php foreach ($riwayat as $r): ?>
      <div class="list-item" style="flex-direction:column;align-items:stretch;gap:12px;padding:16px 0">
        <div class="card-head"><div><div class="t"><?= e($r['judul']) ?></div><div class="s">Diajukan <?= tgl($r['tanggal_keluhan']) ?> · <?= e($r['kategori']) ?></div></div><?= badge($r['status']) ?></div>
        <?= steps($r['status']) ?>
        <?php if ($r['isi_balasan']): ?><div class="reply"><b>Balasan pemilik · <?= tgl($r['tanggal_balas']) ?></b><?= nl2br(e($r['isi_balasan'])) ?></div><?php endif; ?>
      </div>
    <?php endforeach; ?>
    <?php if (!$riwayat): ?><div class="empty">Anda belum pernah mengajukan keluhan.</div><?php endif; ?>
  </div>
</div>
<?php render_footer();
