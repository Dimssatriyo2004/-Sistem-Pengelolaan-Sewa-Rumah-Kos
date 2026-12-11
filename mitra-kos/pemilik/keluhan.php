<?php
require __DIR__ . '/../includes/bootstrap.php';
require_role('pemilik');

$qs = trim($_GET['q'] ?? '');
$status = $_GET['status'] ?? '';
$where = ['1 = 1'];
$par = [];
if ($qs !== '') { $where[] = '(p.nama_lengkap LIKE ? OR kl.judul LIKE ?)'; $par[] = '%' . $qs . '%'; $par[] = '%' . $qs . '%'; }
if (in_array($status, ['Terkirim', 'Dibaca', 'Dibalas'], true)) { $where[] = 'kl.status = ?'; $par[] = $status; }
$rows = all("SELECT kl.*, p.nama_lengkap, k.nomor_kamar FROM keluhan kl JOIN penyewa p ON p.id = kl.id_penyewa LEFT JOIN kamar k ON k.id = p.id_kamar WHERE " . implode(' AND ', $where) . " ORDER BY kl.tanggal_keluhan DESC, kl.id DESC", $par);

render_header(['role' => 'pemilik', 'active' => 'keluhan', 'title' => 'Kelola Keluhan',
    'sub' => 'Keluhan dari setiap penyewa sesuai kamar masing-masing']);
?>
<div class="card">
  <form class="toolbar" method="get">
    <div class="search"><?= icon('srch', 18) ?><input name="q" value="<?= e($qs) ?>" placeholder="Cari penyewa atau judul keluhan…"></div>
    <select class="input" name="status" style="width:auto" onchange="this.form.submit()">
      <?php foreach (['' => 'Semua status', 'Terkirim' => 'Terkirim', 'Dibaca' => 'Dibaca', 'Dibalas' => 'Dibalas'] as $k => $v): ?><option value="<?= e($k) ?>"<?= $k === $status ? ' selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?>
    </select>
  </form>
  <div class="table-wrap"><table>
    <tr><th>Tanggal</th><th>Penyewa</th><th>Kamar</th><th>Keluhan</th><th>Status</th><th>Aksi</th></tr>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><?= tgl($r['tanggal_keluhan']) ?></td><td><?= e($r['nama_lengkap']) ?></td><td><?= e($r['nomor_kamar']) ?></td>
        <td><?= e($r['judul']) ?></td><td><?= badge($r['status']) ?></td>
        <td class="act"><a class="btn <?= $r['status'] === 'Dibalas' ? 'btn-secondary' : 'btn-primary' ?> btn-sm" href="<?= e(url('pemilik/keluhan_balas.php?id=' . (int)$r['id'])) ?>"><?= $r['status'] === 'Dibalas' ? 'Lihat' : 'Balas' ?></a></td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="6" class="empty">Belum ada keluhan.</td></tr><?php endif; ?>
  </table></div>
  <div class="muted small">Menampilkan <?= count($rows) ?> keluhan</div>
</div>
<?php render_footer();
