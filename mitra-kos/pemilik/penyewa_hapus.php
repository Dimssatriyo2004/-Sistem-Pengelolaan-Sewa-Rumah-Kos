<?php
require __DIR__ . '/../includes/bootstrap.php';
require_role('pemilik');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('pemilik/penyewa.php');
csrf_check();

$id = (int)($_POST['id'] ?? 0);
$keluar = (string)($_POST['tanggal_keluar'] ?? '');
$p = one("SELECT * FROM penyewa WHERE id = ? AND status = 'Aktif'", [$id]);
if (!$p) { flash('error', 'Penyewa tidak ditemukan.'); redirect('pemilik/penyewa.php'); }
if (!valid_date($keluar)) { flash('error', 'Tanggal keluar tidak valid.'); redirect('pemilik/penyewa.php'); }

$db = db();
$db->beginTransaction();
try {
    $db->prepare("UPDATE penyewa SET status = 'Dihapus', tanggal_keluar = ? WHERE id = ?")->execute([$keluar, $id]);
    if ($p['id_kamar']) $db->prepare("UPDATE kamar SET status = 'Kosong' WHERE id = ?")->execute([$p['id_kamar']]);
    $db->prepare('UPDATE users SET is_active = 0 WHERE id = ?')->execute([$p['user_id']]);
    $db->commit();
    flash('success', 'Penyewa ' . $p['nama_lengkap'] . ' berhasil dihapus. Riwayat tagihan tetap tersimpan.');
} catch (Throwable $ex) {
    if ($db->inTransaction()) $db->rollBack();
    flash('error', 'Gagal menghapus penyewa.');
}
redirect('pemilik/penyewa.php');
