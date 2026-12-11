<?php
require __DIR__ . '/../includes/bootstrap.php';
$u = require_role('pemilik');

$id = (int)($_GET['id'] ?? 0);
$t = one("SELECT t.*, p.nama_lengkap, k.nomor_kamar FROM tagihan t JOIN penyewa p ON p.id = t.id_penyewa JOIN kamar k ON k.id = t.id_kamar WHERE t.id = ?", [$id]);
if (!$t) { flash('error', 'Tagihan tidak ditemukan.'); redirect('pemilik/tagihan.php'); }
$pm = one('SELECT id FROM pemilik WHERE user_id = ?', [$u['id']]);

$err = [];
$f = ['tanggal' => date('Y-m-d'), 'jumlah' => '', 'metode' => 'Tunai', 'catatan' => ''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $f['tanggal'] = (string)($_POST['tanggal'] ?? '');
    $f['jumlah'] = preg_replace('/\D/', '', (string)($_POST['jumlah'] ?? ''));
    $f['metode'] = (string)($_POST['metode'] ?? '');
    $f['catatan'] = trim($_POST['catatan'] ?? '');
    if (!valid_date($f['tanggal']) || $f['tanggal'] > date('Y-m-d')) $err['tanggal'] = 'Tanggal tidak valid atau melebihi hari ini.';
    if ($f['jumlah'] === '' || (int)$f['jumlah'] <= 0) $err['jumlah'] = 'Isi jumlah pembayaran lebih dari 0.';
    if (!in_array($f['metode'], ['Tunai', 'Transfer'], true)) $err['metode'] = 'Pilih metode pembayaran.';
    if (!$err) {
        $db = db();
        $db->beginTransaction();
        try {
            $lock = $db->prepare('SELECT sisa_tagihan, total_bayar FROM tagihan WHERE id = ? FOR UPDATE');
            $lock->execute([$id]);
            $cur = $lock->fetch();
            $jml = (int)$f['jumlah'];
            if ($jml > (int)$cur['sisa_tagihan']) throw new RuntimeException('Jumlah melebihi sisa tagihan (' . rupiah($cur['sisa_tagihan']) . ').');
            $sisa = (int)$cur['sisa_tagihan'] - $jml;
            $db->prepare('INSERT INTO pembayaran (id_tagihan, id_pemilik, tanggal_bayar, jumlah_bayar, metode, catatan, sisa_setelah_bayar) VALUES (?, ?, ?, ?, ?, ?, ?)')
               ->execute([$id, $pm['id'] ?? null, $f['tanggal'], $jml, $f['metode'], $f['catatan'] ?: null, $sisa]);
            $db->prepare('UPDATE tagihan SET total_bayar = total_bayar + ?, sisa_tagihan = ?, status = ? WHERE id = ?')
               ->execute([$jml, $sisa, $sisa === 0 ? 'Lunas' : 'Belum Lunas', $id]);
            $db->commit();
            flash('success', 'Pembayaran ' . rupiah($jml) . ' berhasil disimpan.' . ($sisa === 0 ? ' Tagihan kini Lunas.' : ''));
            redirect('pemilik/tagihan_detail.php?id=' . $id);
        } catch (RuntimeException $ex) {
            if ($db->inTransaction()) $db->rollBack();
            $err['jumlah'] = $ex->getMessage();
        } catch (PDOException $ex) {
            if ($db->inTransaction()) $db->rollBack();
            $err['jumlah'] = 'Terjadi kesalahan saat menyimpan pembayaran.';
        }
    }
}
$bayar = all('SELECT * FROM pembayaran WHERE id_tagihan = ? ORDER BY tanggal_bayar, id', [$id]);

render_header(['role' => 'pemilik', 'active' => 'tagihan', 'title' => 'Detail Tagihan',
    'sub' => $t['nama_lengkap'] . ' · Kamar ' . $t['nomor_kamar'] . ' · Periode ' . periode_teks($t['periode_mulai'], $t['periode_selesai']),
    'crumb' => 'Kelola Tagihan  /  Detail Tagihan',
    'actions' => '<a class="btn btn-secondary" href="' . e(url('pemilik/tagihan.php')) . '">Kembali</a>']);
?>
<div class="grid2">
  <div class="card" style="padding:28px;gap:4px">
    <h2 style="margin-bottom:8px">Rincian tagihan</h2>
    <div class="kv"><span>Penyewa</span><span class="strong"><?= e($t['nama_lengkap']) ?></span></div>
    <div class="kv"><span>Kamar</span><span><?= e($t['nomor_kamar']) ?></span></div>
    <div class="kv"><span>Periode sewa</span><span><?= e(periode_teks($t['periode_mulai'], $t['periode_selesai'])) ?></span></div>
    <div class="kv"><span>Total tagihan</span><span class="strong"><?= rupiah($t['total_tagihan']) ?></span></div>
    <div class="kv"><span>Total terbayar</span><span><?= rupiah($t['total_bayar']) ?></span></div>
    <div class="kv"><span>Sisa tagihan</span><span class="big"><?= rupiah($t['sisa_tagihan']) ?></span></div>
    <div class="kv"><span>Status</span><span><?= badge($t['status']) ?></span></div>
  </div>
  <form class="card" method="post" style="padding:28px">
    <?= csrf_field() ?>
    <h2>Terima pembayaran</h2>
    <?php if ($t['sisa_tagihan'] > 0): ?>
      <div class="row">
        <?= field('Tanggal pembayaran', 'tanggal', $f['tanggal'], ['type' => 'date', 'max' => date('Y-m-d'), 'err' => $err['tanggal'] ?? '']) ?>
        <?= field('Metode pembayaran', 'metode', $f['metode'], ['type' => 'select', 'options' => ['Tunai' => 'Tunai', 'Transfer' => 'Transfer'], 'err' => $err['metode'] ?? '']) ?>
      </div>
      <?= field('Jumlah dibayar (Rp)', 'jumlah', $f['jumlah'], ['type' => 'number', 'min' => 1, 'max' => $t['sisa_tagihan'], 'ph' => 'Masukkan jumlah pembayaran', 'hint' => 'Pembayaran akan mengurangi sisa tagihan. Maksimal ' . rupiah($t['sisa_tagihan']) . '.', 'err' => $err['jumlah'] ?? '']) ?>
      <?= field('Catatan (opsional)', 'catatan', $f['catatan'], ['ph' => 'Contoh: dibayar langsung ke pemilik']) ?>
      <button class="btn btn-primary btn-block" type="submit">Simpan Pembayaran</button>
    <?php else: ?>
      <div class="note">Tagihan ini sudah lunas. Tidak ada pembayaran yang perlu diterima.</div>
    <?php endif; ?>
  </form>
</div>
<div class="card" style="padding:28px">
  <h2>Riwayat pembayaran</h2>
  <div class="table-wrap"><table>
    <tr><th>No</th><th>Tanggal</th><th>Jumlah dibayar</th><th>Metode</th><th>Sisa tagihan</th></tr>
    <?php foreach ($bayar as $i => $b): ?>
      <tr><td><?= $i + 1 ?></td><td><?= tgl($b['tanggal_bayar']) ?></td><td><?= rupiah($b['jumlah_bayar']) ?></td><td><?= e($b['metode']) ?></td><td><?= rupiah($b['sisa_setelah_bayar']) ?></td></tr>
    <?php endforeach; ?>
    <?php if (!$bayar): ?><tr><td colspan="5" class="empty">Belum ada pembayaran.</td></tr><?php endif; ?>
  </table></div>
</div>
<?php render_footer();
