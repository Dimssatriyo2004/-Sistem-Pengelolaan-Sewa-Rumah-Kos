<?php
require __DIR__ . '/../includes/bootstrap.php';
$u = require_role('penyewa');
$me = penyewa_saya($u['id']);
buat_tagihan_otomatis(db(), $me['id']);

$rows = all('SELECT * FROM tagihan WHERE id_penyewa = ? ORDER BY tanggal_tagihan DESC, id DESC', [$me['id']]);
$t = $rows[0] ?? null;

render_header(['role' => 'penyewa', 'active' => 'tagihan', 'title' => 'Cek Tagihan',
    'sub' => 'Riwayat tagihan dan pembayaran sewa kamar Anda setiap bulan']);
?>
<div class="stats c3">
  <?= stat_card('Total tagihan periode ini', $t ? rupiah($t['total_tagihan']) : '-', $t ? periode_teks($t['periode_mulai'], $t['periode_selesai']) : 'Belum ada tagihan', 'info', 'rcpt') ?>
  <?= stat_card('Sudah dibayar', $t ? rupiah($t['total_bayar']) : '-', 'Periode ini', 'ok', 'chk') ?>
  <?= stat_card('Sisa tagihan', $t ? rupiah($t['sisa_tagihan']) : '-', $t ? 'Status: ' . $t['status'] : '', 'warn', 'rcpt') ?>
</div>
<div class="card" style="padding:28px">
  <h2>Riwayat tagihan</h2>
  <div class="table-wrap"><table>
    <tr><th>Periode sewa</th><th>Total tagihan</th><th>Terbayar</th><th>Sisa</th><th>Status</th><th>Aksi</th></tr>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><?= e(periode_teks($r['periode_mulai'], $r['periode_selesai'])) ?></td>
        <td><?= rupiah($r['total_tagihan']) ?></td><td><?= rupiah($r['total_bayar']) ?></td><td><?= rupiah($r['sisa_tagihan']) ?></td>
        <td><?= badge($r['status']) ?></td>
        <td class="act"><a class="btn btn-secondary btn-sm" href="<?= e(url('penyewa/tagihan_detail.php?id=' . (int)$r['id'])) ?>">Detail</a></td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="6" class="empty">Belum ada tagihan.</td></tr><?php endif; ?>
  </table></div>
</div>
<?php render_footer();
