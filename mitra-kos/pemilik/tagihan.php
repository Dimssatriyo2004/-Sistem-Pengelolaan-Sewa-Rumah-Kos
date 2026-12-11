<?php
require __DIR__ . '/../includes/bootstrap.php';
require_role('pemilik');
buat_tagihan_otomatis(db());

$qs = trim($_GET['q'] ?? '');
$status = $_GET['status'] ?? '';
$bulan = $_GET['bulan'] ?? date('Y-m');

$where = ["p.status = 'Aktif'"];
$par = [];
if ($qs !== '') { $where[] = '(p.nama_lengkap LIKE ? OR k.nomor_kamar LIKE ?)'; $par[] = '%' . $qs . '%'; $par[] = '%' . $qs . '%'; }
if ($status === 'Lunas' || $status === 'Belum Lunas') { $where[] = 't.status = ?'; $par[] = $status; }
if ($bulan !== 'semua' && preg_match('/^\d{4}-\d{2}$/', $bulan)) { $where[] = "DATE_FORMAT(t.tanggal_tagihan, '%Y-%m') = ?"; $par[] = $bulan; }
else $bulan = 'semua';
$rows = all("SELECT t.*, p.nama_lengkap, k.nomor_kamar FROM tagihan t JOIN penyewa p ON p.id = t.id_penyewa JOIN kamar k ON k.id = t.id_kamar WHERE " . implode(' AND ', $where) . " ORDER BY t.tanggal_tagihan DESC, p.nama_lengkap", $par);

$opsiBulan = ['semua' => 'Semua periode'];
$yms = array_column(all("SELECT DISTINCT DATE_FORMAT(tanggal_tagihan, '%Y-%m') ym FROM tagihan"), 'ym');
$yms[] = date('Y-m');
$yms = array_unique($yms);
rsort($yms);
foreach ($yms as $ym) $opsiBulan[$ym] = 'Periode ' . BULAN_PANJANG[(int)substr($ym, 5, 2) - 1] . ' ' . substr($ym, 0, 4);

render_header(['role' => 'pemilik', 'active' => 'tagihan', 'title' => 'Kelola Tagihan',
    'sub' => 'Tagihan bulanan setiap penyewa sesuai kamar masing-masing']);
?>
<div class="card">
  <div class="note">tagihan akan dibuat otomatis pada tanggal masuk untuk setiap penyewa, lalu setiap 1 bulan akan ditagih ulang di tanggal yang sama.</div>
  <form class="toolbar" method="get">
    <div class="search"><?= icon('srch', 18) ?><input name="q" value="<?= e($qs) ?>" placeholder="Cari nama penyewa atau kamar…"></div>
    <select class="input" name="bulan" style="width:auto" onchange="this.form.submit()">
      <?php foreach ($opsiBulan as $k => $v): ?><option value="<?= e($k) ?>"<?= $k === $bulan ? ' selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?>
    </select>
    <select class="input" name="status" style="width:auto" onchange="this.form.submit()">
      <?php foreach (['' => 'Semua status', 'Belum Lunas' => 'Belum Lunas', 'Lunas' => 'Lunas'] as $k => $v): ?><option value="<?= e($k) ?>"<?= $k === $status ? ' selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?>
    </select>
  </form>
  <div class="table-wrap"><table>
    <tr><th>Penyewa</th><th>Kamar</th><th>Periode sewa</th><th>Total tagihan</th><th>Terbayar</th><th>Sisa</th><th>Status</th><th>Aksi</th></tr>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><?= e($r['nama_lengkap']) ?></td><td><?= e($r['nomor_kamar']) ?></td>
        <td><?= e(periode_teks($r['periode_mulai'], $r['periode_selesai'])) ?></td>
        <td><?= rupiah($r['total_tagihan']) ?></td><td><?= rupiah($r['total_bayar']) ?></td><td><?= rupiah($r['sisa_tagihan']) ?></td>
        <td><?= badge($r['status']) ?></td>
        <td class="act"><a class="btn btn-secondary btn-sm" href="<?= e(url('pemilik/tagihan_detail.php?id=' . (int)$r['id'])) ?>">Detail</a></td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="8" class="empty">Tidak ada tagihan yang cocok.</td></tr><?php endif; ?>
  </table></div>
  <div class="muted small">Menampilkan <?= count($rows) ?> tagihan</div>
</div>
<?php render_footer();
