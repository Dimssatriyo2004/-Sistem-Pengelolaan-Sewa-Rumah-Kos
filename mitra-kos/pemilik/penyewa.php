<?php
require __DIR__ . '/../includes/bootstrap.php';
require_role('pemilik');

$qs = trim($_GET['q'] ?? '');
$sql = "SELECT p.*, k.nomor_kamar FROM penyewa p LEFT JOIN kamar k ON k.id = p.id_kamar WHERE p.status = 'Aktif'";
$par = [];
if ($qs !== '') { $sql .= ' AND (p.nama_lengkap LIKE ? OR k.nomor_kamar LIKE ?)'; $par = ['%' . $qs . '%', '%' . $qs . '%']; }
$sql .= ' ORDER BY p.nama_lengkap';
$rows = all($sql, $par);

render_header(['role' => 'pemilik', 'active' => 'penyewa', 'title' => 'Kelola Penyewa',
    'sub' => 'Daftar penyewa aktif beserta kamar yang ditempati',
    'actions' => '<a class="btn btn-primary" href="' . e(url('pemilik/penyewa_form.php')) . '">' . icon('plus', 16) . ' Tambah Penyewa</a>']);
?>
<div class="card">
  <form class="toolbar" method="get"><div class="search"><?= icon('srch', 18) ?><input name="q" value="<?= e($qs) ?>" placeholder="Cari nama penyewa atau nomor kamar…"></div></form>
  <div class="table-wrap"><table>
    <tr><th>Penyewa</th><th>Kamar</th><th>Tanggal masuk</th><th>Alamat asal</th><th>Aksi</th></tr>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><b><?= e($r['nama_lengkap']) ?></b><div class="sub"><?= e($r['no_hp']) ?></div></td>
        <td><?= e($r['nomor_kamar']) ?></td>
        <td><?= tgl($r['tanggal_masuk']) ?></td>
        <td><?= e(mb_strimwidth($r['alamat_asal'], 0, 40, '…')) ?></td>
        <td class="act">
          <a class="btn btn-secondary btn-sm" href="<?= e(url('pemilik/penyewa_form.php?id=' . (int)$r['id'])) ?>">Ubah</a>
          <button type="button" class="btn btn-danger btn-sm" data-hapus data-id="<?= (int)$r['id'] ?>" data-nama="<?= e($r['nama_lengkap']) ?>" data-kamar="<?= e($r['nomor_kamar']) ?>">Hapus</button>
        </td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="5" class="empty">Belum ada penyewa.</td></tr><?php endif; ?>
  </table></div>
  <div class="muted small">Menampilkan <?= count($rows) ?> penyewa</div>
</div>

<dialog id="dlg-hapus">
  <form method="post" action="<?= e(url('pemilik/penyewa_hapus.php')) ?>" style="display:flex;flex-direction:column;gap:18px">
    <?= csrf_field() ?><input type="hidden" name="id" value="">
    <div><h3>Hapus penyewa?</h3><div class="muted" data-nama></div></div>
    <div class="box"><ul>
      <li>Kamar kembali berstatus Kosong</li>
      <li>Akun tidak bisa login lagi</li>
      <li>Tagihan baru tidak dibuat lagi</li>
      <li>Riwayat tagihan dan pembayaran tetap tersimpan</li>
    </ul></div>
    <?= field('Tanggal keluar', 'tanggal_keluar', date('Y-m-d'), ['type' => 'date']) ?>
    <div class="form-actions" style="justify-content:flex-end">
      <button type="button" class="btn btn-secondary" data-close>Batal</button>
      <button type="submit" class="btn btn-danger-solid">Hapus</button>
    </div>
  </form>
</dialog>
<?php render_footer();
