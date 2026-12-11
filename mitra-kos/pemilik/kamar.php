<?php
require __DIR__ . '/../includes/bootstrap.php';
require_role('pemilik');

$qs = trim($_GET['q'] ?? '');
$sql = 'SELECT * FROM kamar';
$p = [];
if ($qs !== '') { $sql .= ' WHERE nomor_kamar LIKE ? OR fasilitas LIKE ?'; $p = ['%' . $qs . '%', '%' . $qs . '%']; }
$sql .= ' ORDER BY nomor_kamar';
$rows = all($sql, $p);

render_header(['role' => 'pemilik', 'active' => 'kamar', 'title' => 'Kelola Kamar',
    'sub' => 'Daftar seluruh kamar beserta fasilitas, harga, dan status huniannya',
    'actions' => '<a class="btn btn-primary" href="' . e(url('pemilik/kamar_form.php')) . '">' . icon('plus', 16) . ' Tambah Kamar</a>']);
?>
<div class="card">
  <form class="toolbar" method="get"><div class="search"><?= icon('srch', 18) ?><input name="q" value="<?= e($qs) ?>" placeholder="Cari nomor kamar atau fasilitas…"></div></form>
  <div class="table-wrap"><table>
    <tr><th>Kamar</th><th>Fasilitas</th><th>Harga / bulan</th><th>Status</th><th>Aksi</th></tr>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><b><?= e($r['nomor_kamar']) ?></b></td>
        <td><?= e($r['fasilitas']) ?></td>
        <td><?= rupiah($r['harga']) ?></td>
        <td><?= badge($r['status']) ?></td>
        <td class="act"><a class="btn btn-secondary btn-sm" href="<?= e(url('pemilik/kamar_form.php?id=' . (int)$r['id'])) ?>">Ubah</a></td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="5" class="empty">Belum ada kamar.</td></tr><?php endif; ?>
  </table></div>
  <div class="muted small">Menampilkan <?= count($rows) ?> kamar</div>
</div>
<?php render_footer();
