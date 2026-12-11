<?php
require __DIR__ . '/../includes/bootstrap.php';
$u = require_role('penyewa');
$me = penyewa_saya($u['id']);
$d = (new DateTime($me['tanggal_masuk']))->diff(new DateTime('today'));
$lama = $d->y * 12 + $d->m;
$ini = '';
foreach (array_slice(preg_split('/\s+/', trim($me['nama_lengkap'])), 0, 2) as $w) $ini .= mb_strtoupper(mb_substr($w, 0, 1));

render_header(['role' => 'penyewa', 'active' => 'profil', 'title' => 'Profil Saya',
    'sub' => 'Data diri dan informasi kamar yang Anda tempati',
    'actions' => '<a class="btn btn-primary" href="' . e(url('penyewa/ubah_data.php')) . '">Ubah Data Diri</a>']);
?>
<div class="grid2">
  <div class="card" style="padding:28px;gap:4px">
    <div class="person" style="gap:16px;margin-bottom:12px"><span class="avatar-lg" style="width:64px;height:64px;font-size:22px"><?= e($ini) ?></span><div><div style="font-size:20px;font-weight:700"><?= e($me['nama_lengkap']) ?></div><div class="muted">@<?= e($me['username']) ?></div></div></div>
    <div class="kv"><span>Nama lengkap</span><span class="strong"><?= e($me['nama_lengkap']) ?></span></div>
    <div class="kv"><span>Username</span><span><?= e($me['username']) ?></span></div>
    <div class="kv"><span>Nomor HP</span><span><?= e($me['no_hp']) ?></span></div>
    <div class="kv"><span>Email</span><span><?= e($me['email'] ?: '-') ?></span></div>
    <div class="kv"><span>Alamat asal</span><span><?= e($me['alamat_asal']) ?></span></div>
  </div>
  <div class="card" style="padding:28px;gap:4px">
    <div class="card-head"><h2>Kamar yang ditempati</h2><?= badge('Terisi') ?></div>
    <div class="kv" style="margin-top:8px"><span>Nomor kamar</span><span class="strong" style="font-size:16px">Kamar <?= e($me['nomor_kamar']) ?></span></div>
    <div class="kv"><span>Fasilitas</span><span><?= e($me['fasilitas']) ?></span></div>
    <div class="kv"><span>Harga sewa</span><span><?= rupiah($me['harga']) ?> / bulan</span></div>
    <div class="kv"><span>Tanggal masuk</span><span><?= tgl($me['tanggal_masuk']) ?></span></div>
    <div class="kv"><span>Lama menghuni</span><span><?= $lama ?> bulan</span></div>
    <div class="kv"><span>Tanggal tagihan</span><span>Setiap tanggal <?= (int)date('j', strtotime($me['tanggal_masuk'])) ?></span></div>
  </div>
</div>
<?php render_footer();
