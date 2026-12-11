<?php
require __DIR__ . '/../includes/bootstrap.php';
require_role('pemilik');
buat_tagihan_otomatis(db());

$k = one("SELECT COUNT(*) total, COALESCE(SUM(status = 'Terisi'), 0) terisi, COALESCE(SUM(status = 'Kosong'), 0) kosong FROM kamar");
$pen = (int)val("SELECT COUNT(*) FROM penyewa WHERE status = 'Aktif'");
$baru = (int)val("SELECT COUNT(*) FROM penyewa WHERE status = 'Aktif' AND tanggal_masuk >= DATE_FORMAT(CURDATE(), '%Y-%m-01')");
$tb = one("SELECT COUNT(*) n, COALESCE(SUM(t.sisa_tagihan), 0) s FROM tagihan t JOIN penyewa p ON p.id = t.id_penyewa WHERE p.status = 'Aktif' AND t.status = 'Belum Lunas'");
$kb = (int)val("SELECT COUNT(*) FROM keluhan WHERE status <> 'Dibalas'");
$tagihan = all("SELECT t.id, t.sisa_tagihan, t.status, p.nama_lengkap, k.nomor_kamar FROM tagihan t JOIN penyewa p ON p.id = t.id_penyewa JOIN kamar k ON k.id = t.id_kamar WHERE p.status = 'Aktif' AND t.status = 'Belum Lunas' ORDER BY t.tanggal_tagihan, t.id LIMIT 5");
$keluhan = all("SELECT kl.id, kl.judul, kl.status, p.nama_lengkap, k.nomor_kamar FROM keluhan kl JOIN penyewa p ON p.id = kl.id_penyewa LEFT JOIN kamar k ON k.id = p.id_kamar ORDER BY kl.tanggal_keluhan DESC, kl.id DESC LIMIT 5");

render_header(['role' => 'pemilik', 'active' => 'dashboard', 'title' => 'Dashboard',
    'sub' => 'Ringkasan kost Anda · ' . BULAN_PANJANG[(int)date('n') - 1] . ' ' . date('Y')]);
?>
<div class="stats">
  <?= stat_card('Total Kamar', (int)$k['total'], (int)$k['terisi'] . ' terisi · ' . (int)$k['kosong'] . ' kosong', 'info', 'bed') ?>
  <?= stat_card('Penyewa Aktif', $pen, $baru . ' penyewa baru bulan ini', 'ok', 'users') ?>
  <?= stat_card('Tagihan Belum Lunas', (int)$tb['n'], 'Sisa ' . rupiah($tb['s']), 'warn', 'rcpt') ?>
  <?= stat_card('Keluhan Baru', $kb, $kb . ' belum dibalas', 'bad', 'msg') ?>
</div>
<div class="grid32">
  <div class="card">
    <div class="card-head"><h2>Tagihan belum lunas</h2><a class="btn btn-ghost btn-sm" href="<?= e(url('pemilik/tagihan.php?bulan=semua&status=Belum+Lunas')) ?>">Lihat semua</a></div>
    <div class="table-wrap"><table>
      <tr><th>Penyewa</th><th>Kamar</th><th>Sisa tagihan</th><th>Status</th></tr>
      <?php foreach ($tagihan as $t): ?>
        <tr><td><?= e($t['nama_lengkap']) ?></td><td><?= e($t['nomor_kamar']) ?></td><td><?= rupiah($t['sisa_tagihan']) ?></td><td><?= badge($t['status']) ?></td></tr>
      <?php endforeach; ?>
      <?php if (!$tagihan): ?><tr><td colspan="4" class="empty">Semua tagihan sudah lunas.</td></tr><?php endif; ?>
    </table></div>
  </div>
  <div class="card">
    <div class="card-head"><h2>Keluhan terbaru</h2><a class="btn btn-ghost btn-sm" href="<?= e(url('pemilik/keluhan.php')) ?>">Lihat semua</a></div>
    <div>
      <?php foreach ($keluhan as $kl): ?>
        <div class="list-item"><div><div class="t"><?= e($kl['judul']) ?></div><div class="s"><?= e($kl['nama_lengkap']) ?> · Kamar <?= e($kl['nomor_kamar']) ?></div></div><?= badge($kl['status']) ?></div>
      <?php endforeach; ?>
      <?php if (!$keluhan): ?><div class="empty">Belum ada keluhan.</div><?php endif; ?>
    </div>
  </div>
</div>
<?php render_footer();
