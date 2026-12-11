<?php
require __DIR__ . '/../includes/bootstrap.php';
$u = require_role('penyewa');
$me = penyewa_saya($u['id']);
buat_tagihan_otomatis(db(), $me['id']);

$t = one('SELECT * FROM tagihan WHERE id_penyewa = ? ORDER BY tanggal_tagihan DESC, id DESC LIMIT 1', [$me['id']]);
$bayar = all('SELECT b.* FROM pembayaran b JOIN tagihan t ON t.id = b.id_tagihan WHERE t.id_penyewa = ? ORDER BY b.tanggal_bayar DESC, b.id DESC LIMIT 3', [$me['id']]);
$aktif = (int)val("SELECT COUNT(*) FROM keluhan WHERE id_penyewa = ? AND status <> 'Dibalas'", [$me['id']]);
$kl = one("SELECT judul, status FROM keluhan WHERE id_penyewa = ? AND status <> 'Dibalas' ORDER BY tanggal_keluhan DESC LIMIT 1", [$me['id']]);
$pct = $t && $t['total_tagihan'] > 0 ? (int)round($t['total_bayar'] / $t['total_tagihan'] * 100) : 0;
$nama = explode(' ', trim($me['nama_lengkap']))[0];

render_header(['role' => 'penyewa', 'active' => 'dashboard', 'title' => 'Halo, ' . $nama,
    'sub' => 'Ringkasan kamar dan tagihan Anda · ' . BULAN_PANJANG[(int)date('n') - 1] . ' ' . date('Y')]);
?>
<div class="stats c3">
  <?= stat_card('Kamar saya', 'Kamar ' . $me['nomor_kamar'], 'Masuk sejak ' . tgl($me['tanggal_masuk']), 'info', 'bed') ?>
  <?= stat_card('Sisa tagihan saat ini', $t ? rupiah($t['sisa_tagihan']) : '-', $t ? 'Status: ' . $t['status'] : 'Belum ada tagihan', 'warn', 'rcpt') ?>
  <?= stat_card('Keluhan aktif', $aktif, $kl ? $kl['judul'] . ' · ' . $kl['status'] : 'Tidak ada keluhan aktif', 'bad', 'msg') ?>
</div>
<div class="grid32">
  <div class="card" style="padding:28px;gap:18px">
    <div class="card-head"><h2>Tagihan periode ini</h2><?= $t ? badge($t['status']) : '' ?></div>
    <?php if ($t): ?>
      <div><span style="font-size:28px;font-weight:700"><?= rupiah($t['total_bayar']) ?></span> <span class="muted">terbayar dari <?= rupiah($t['total_tagihan']) ?></span></div>
      <div class="progress"><i style="width:<?= $pct ?>%"></i></div>
      <div class="muted small">Periode <?= e(periode_teks($t['periode_mulai'], $t['periode_selesai'])) ?> · ditagih ulang setiap tanggal <?= (int)date('j', strtotime($me['tanggal_masuk'])) ?></div>
      <div class="form-actions">
        <a class="btn btn-primary" href="<?= e(url('penyewa/tagihan_detail.php?id=' . (int)$t['id'])) ?>">Lihat Detail Tagihan</a>
        <a class="btn btn-secondary" href="<?= e(url('penyewa/keluhan.php')) ?>">Ajukan Keluhan</a>
      </div>
    <?php else: ?><div class="empty">Belum ada tagihan.</div><?php endif; ?>
  </div>
  <div class="card" style="padding:28px;gap:6px">
    <h2 style="margin-bottom:8px">Pembayaran terakhir</h2>
    <?php foreach ($bayar as $b): ?>
      <div class="list-item"><div><div class="t"><?= rupiah($b['jumlah_bayar']) ?></div><div class="s"><?= tgl($b['tanggal_bayar']) ?> · <?= e($b['metode']) ?></div></div><?= badge('Diterima') ?></div>
    <?php endforeach; ?>
    <?php if (!$bayar): ?><div class="empty">Belum ada pembayaran.</div><?php endif; ?>
  </div>
</div>
<?php render_footer();
