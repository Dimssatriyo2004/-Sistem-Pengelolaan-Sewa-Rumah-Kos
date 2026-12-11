<?php
require __DIR__ . '/../includes/bootstrap.php';
$u = require_role('pemilik');

$id = (int)($_GET['id'] ?? 0);
$sqlK = "SELECT kl.*, p.nama_lengkap, k.nomor_kamar FROM keluhan kl JOIN penyewa p ON p.id = kl.id_penyewa LEFT JOIN kamar k ON k.id = p.id_kamar WHERE kl.id = ?";
$kl = one($sqlK, [$id]);
if (!$kl) { flash('error', 'Keluhan tidak ditemukan.'); redirect('pemilik/keluhan.php'); }
$pm = one('SELECT id FROM pemilik WHERE user_id = ?', [$u['id']]);
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $isi = trim($_POST['isi_balasan'] ?? '');
    if ($kl['status'] === 'Dibalas') $err = 'Keluhan ini sudah dibalas.';
    elseif ($isi === '') $err = 'Isi balasan tidak boleh kosong.';
    else {
        $db = db();
        $db->beginTransaction();
        try {
            $db->prepare('INSERT INTO balasan_keluhan (id_keluhan, id_pemilik, isi_balasan) VALUES (?, ?, ?)')->execute([$id, $pm['id'], $isi]);
            $db->prepare("UPDATE keluhan SET status = 'Dibalas' WHERE id = ?")->execute([$id]);
            $db->commit();
            flash('success', 'Balasan berhasil dikirim.');
            redirect('pemilik/keluhan.php');
        } catch (PDOException $ex) {
            if ($db->inTransaction()) $db->rollBack();
            $err = 'Terjadi kesalahan saat mengirim balasan.';
        }
    }
} elseif ($kl['status'] === 'Terkirim') {
    q("UPDATE keluhan SET status = 'Dibaca' WHERE id = ? AND status = 'Terkirim'", [$id]);
    $kl = one($sqlK, [$id]);
}
$bal = one('SELECT * FROM balasan_keluhan WHERE id_keluhan = ?', [$id]);
$ini = '';
foreach (array_slice(preg_split('/\s+/', trim($kl['nama_lengkap'])), 0, 2) as $w) $ini .= mb_strtoupper(mb_substr($w, 0, 1));

render_header(['role' => 'pemilik', 'active' => 'keluhan', 'title' => 'Balas Keluhan',
    'sub' => 'Tinjau keluhan penyewa lalu kirim balasan', 'crumb' => 'Kelola Keluhan  /  Balas Keluhan',
    'actions' => '<a class="btn btn-secondary" href="' . e(url('pemilik/keluhan.php')) . '">Kembali</a>']);
?>
<div class="grid2">
  <div class="card" style="padding:28px;gap:20px">
    <h2>Detail keluhan</h2>
    <?= steps($kl['status']) ?>
    <div class="person"><span class="avatar-lg"><?= e($ini) ?></span><div><b><?= e($kl['nama_lengkap']) ?></b><div class="muted small">Kamar <?= e($kl['nomor_kamar']) ?> · <?= tgl($kl['tanggal_keluhan']) ?> · <?= e($kl['kategori']) ?></div></div></div>
    <div class="box"><b style="font-size:16px"><?= e($kl['judul']) ?></b><p class="muted" style="line-height:1.6;margin:8px 0 0"><?= nl2br(e($kl['deskripsi'])) ?></p></div>
  </div>
  <div class="card" style="padding:28px">
    <h2>Balasan untuk penyewa</h2>
    <?php if ($bal): ?>
      <div class="reply"><b>Dibalas pada <?= tgl($bal['tanggal_balas']) ?></b><?= nl2br(e($bal['isi_balasan'])) ?></div>
    <?php else: ?>
      <?php if ($err): ?><div class="alert a-error"><?= e($err) ?></div><?php endif; ?>
      <form method="post" style="display:flex;flex-direction:column;gap:16px"><?= csrf_field() ?>
        <?= field('Isi balasan', 'isi_balasan', $_POST['isi_balasan'] ?? '', ['type' => 'textarea', 'rows' => 8, 'ph' => 'Tulis balasan atau tindak lanjut untuk penyewa…', 'hint' => 'Status keluhan otomatis menjadi Dibalas setelah balasan dikirim.']) ?>
        <div class="form-actions"><button class="btn btn-primary" type="submit">Kirim Balasan</button><a class="btn btn-secondary" href="<?= e(url('pemilik/keluhan.php')) ?>">Batal</a></div>
      </form>
    <?php endif; ?>
  </div>
</div>
<?php render_footer();
