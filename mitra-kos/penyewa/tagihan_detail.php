<?php
require __DIR__ . '/../includes/bootstrap.php';
$u = require_role('penyewa');
$me = penyewa_saya($u['id']);

$id = (int)($_GET['id'] ?? 0);
$t = one('SELECT * FROM tagihan WHERE id = ? AND id_penyewa = ?', [$id, $me['id']]); // hanya tagihan milik sendiri
if (!$t) { flash('error', 'Tagihan tidak ditemukan.'); redirect('penyewa/tagihan.php'); }
$bayar = all('SELECT * FROM pembayaran WHERE id_tagihan = ? ORDER BY tanggal_bayar, id', [$id]);

render_header(['role' => 'penyewa', 'active' => 'tagihan', 'title' => 'Detail Tagihan',
    'sub' => 'Rekap tagihan dan riwayat pembayaran · Periode ' . periode_teks($t['periode_mulai'], $t['periode_selesai']),
    'crumb' => 'Cek Tagihan  /  Detail Tagihan',
    'actions' => '<a class="btn btn-secondary" href="' . e(url('penyewa/tagihan.php')) . '">Kembali</a>']);
?>
<div class="stats">
  <?= stat_card('Tagihan awal', rupiah($t['total_tagihan']), 'Harga kamar saat tagihan terbit', 'info', 'rcpt') ?>
  <?= stat_card('Total dibayar', rupiah($t['total_bayar']), count($bayar) . ' kali pembayaran', 'ok', 'chk') ?>
  <?= stat_card('Sisa tagihan', rupiah($t['sisa_tagihan']), '', $t['sisa_tagihan'] > 0 ? 'warn' : 'gray', 'rcpt') ?>
  <div class="card stat"><div class="stat-top"><span class="muted">Status tagihan</span></div><div><?= badge($t['status']) ?></div></div>
</div>
<div class="card" style="padding:28px">
  <h2>Riwayat pembayaran</h2>
  <div class="table-wrap"><table>
    <tr><th>Pembayaran ke</th><th>Tanggal</th><th>Jumlah dibayar</th><th>Sisa tagihan</th><th>Status</th></tr>
    <?php foreach ($bayar as $i => $b): ?>
      <tr><td><?= $i + 1 ?></td><td><?= tgl($b['tanggal_bayar']) ?></td><td><?= rupiah($b['jumlah_bayar']) ?></td><td><?= rupiah($b['sisa_setelah_bayar']) ?></td><td><?= badge((int)$b['sisa_setelah_bayar'] === 0 ? 'Lunas' : 'Belum Lunas') ?></td></tr>
    <?php endforeach; ?>
    <?php if (!$bayar): ?><tr><td colspan="5" class="empty">Belum ada pembayaran untuk tagihan ini.</td></tr><?php endif; ?>
  </table></div>
</div>
<?php render_footer();
