<?php
// ---------- Ikon (lucide) ----------
function icon($name, $size = 20) {
    $p = [
        'dash' => '<rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/>',
        'bed' => '<path d="M2 20v-8a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v8"/><path d="M4 10V6a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v4"/><path d="M12 4v6"/><path d="M2 18h20"/>',
        'users' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
        'rcpt' => '<path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"/><path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8"/><path d="M12 17.5v-11"/>',
        'msg' => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>',
        'user' => '<path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
        'out' => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/>',
        'plus' => '<path d="M5 12h14"/><path d="M12 5v14"/>',
        'srch' => '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>',
        'chk' => '<polyline points="20 6 9 17 4 12"/>',
        'lock' => '<rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
        'home' => '<path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>',
        'eye' => '<path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/>',
    ];
    return '<svg class="ico" width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ($p[$name] ?? '') . '</svg>';
}

// ---------- Komponen kecil ----------
function badge($label) {
    $map = ['Lunas' => 'ok', 'Belum Lunas' => 'warn', 'Terisi' => 'ok', 'Kosong' => 'gray', 'Terkirim' => 'info', 'Dibaca' => 'warn', 'Dibalas' => 'ok', 'Diterima' => 'ok'];
    return '<span class="badge b-' . ($map[$label] ?? 'gray') . '">' . e($label) . '</span>';
}
function stat_card($label, $value, $sub, $tone, $ic) {
    return '<div class="card stat"><div class="stat-top"><span class="muted">' . e($label) . '</span><span class="stat-ico t-' . $tone . '">' . icon($ic, 18) . '</span></div><div class="stat-val">' . e($value) . '</div><div class="muted small">' . e($sub) . '</div></div>';
}
function steps($status) {
    $cur = ['Terkirim' => 0, 'Dibaca' => 1, 'Dibalas' => 3][$status] ?? 0;
    $h = '<div class="steps">';
    foreach (['Terkirim', 'Dibaca', 'Dibalas'] as $i => $l) {
        $done = $i < $cur; $on = $i === $cur;
        $h .= '<div class="step' . ($done ? ' done' : '') . ($on ? ' on' : '') . '"><span class="dot">' . ($done ? icon('chk', 12) : ($i + 1)) . '</span><span>' . $l . '</span></div>';
        if ($i < 2) $h .= '<span class="bar' . ($i < $cur ? ' fill' : '') . '"></span>';
    }
    return $h . '</div>';
}
/** Field form. $o: type(text|textarea|select|date|password|number), options, disabled, ph, hint, err, rows */
function field($label, $name, $value = '', $o = []) {
    $type = $o['type'] ?? 'text';
    $dis = !empty($o['disabled']) ? ' disabled' : '';
    $ph = isset($o['ph']) ? ' placeholder="' . e($o['ph']) . '"' : '';
    $cls = 'input' . (!empty($o['err']) ? ' has-err' : '');
    $id = 'f_' . preg_replace('/[^a-z0-9_]/i', '_', $name);
    $h = '<div class="field"><label for="' . $id . '">' . e($label) . '</label>';
    if ($type === 'textarea') {
        $h .= '<textarea class="' . $cls . '" id="' . $id . '" name="' . e($name) . '" rows="' . ($o['rows'] ?? 4) . '"' . $ph . $dis . '>' . e($value) . '</textarea>';
    } elseif ($type === 'select') {
        $h .= '<select class="' . $cls . '" id="' . $id . '" name="' . e($name) . '"' . $dis . '>';
        foreach (($o['options'] ?? []) as $k => $v) {
            $h .= '<option value="' . e($k) . '"' . ((string)$k === (string)$value ? ' selected' : '') . '>' . e($v) . '</option>';
        }
        $h .= '</select>';
    } else {
        $h .= '<input class="' . $cls . '" id="' . $id . '" type="' . e($type) . '" name="' . e($name) . '" value="' . e($type === 'password' ? '' : $value) . '"' . $ph . $dis . (isset($o['min']) ? ' min="' . e($o['min']) . '"' : '') . (isset($o['max']) ? ' max="' . e($o['max']) . '"' : '') . '>';
    }
    if (!empty($o['err'])) $h .= '<div class="err">' . e($o['err']) . '</div>';
    elseif (!empty($o['hint'])) $h .= '<div class="hint">' . e($o['hint']) . '</div>';
    return $h . '</div>';
}

// ---------- Layout halaman ----------
function render_header($o) {
    $role = $o['role']; $u = current_user();
    $active = $o['active'] ?? ''; $title = $o['title']; $sub = $o['sub'] ?? ''; $crumb = $o['crumb'] ?? ''; $actions = $o['actions'] ?? '';
    if ($role === 'pemilik') {
        $p = one('SELECT nama FROM pemilik WHERE user_id = ?', [$u['id']]);
        $name = $p ? $p['nama'] : 'Pemilik'; $subname = 'Pemilik kost';
        $nav = [['dashboard', 'Dashboard', 'dash', ''], ['kamar', 'Kelola Kamar', 'bed', ''], ['penyewa', 'Kelola Penyewa', 'users', ''], ['tagihan', 'Kelola Tagihan', 'rcpt', 'tagihan'], ['keluhan', 'Kelola Keluhan', 'msg', 'keluhan']];
        $badge = [
            'tagihan' => (int)val("SELECT COUNT(*) FROM tagihan t JOIN penyewa p ON p.id = t.id_penyewa WHERE p.status = 'Aktif' AND t.status = 'Belum Lunas'"),
            'keluhan' => (int)val("SELECT COUNT(*) FROM keluhan WHERE status <> 'Dibalas'"),
        ];
        $folder = 'pemilik';
    } else {
        $p = one('SELECT p.id, p.nama_lengkap, k.nomor_kamar FROM penyewa p LEFT JOIN kamar k ON k.id = p.id_kamar WHERE p.user_id = ?', [$u['id']]);
        $name = $p ? $p['nama_lengkap'] : 'Penyewa'; $subname = $p && $p['nomor_kamar'] ? 'Kamar ' . $p['nomor_kamar'] : '';
        $nav = [['dashboard', 'Dashboard', 'dash', ''], ['profil', 'Profil', 'user', ''], ['tagihan', 'Cek Tagihan', 'rcpt', 'tagihan'], ['keluhan', 'Ajukan Keluhan', 'msg', '']];
        $badge = ['tagihan' => $p ? (int)val("SELECT COUNT(*) FROM tagihan WHERE id_penyewa = ? AND status = 'Belum Lunas'", [$p['id']]) : 0];
        $folder = 'penyewa';
    }
    $initial = '';
    foreach (array_slice(preg_split('/\s+/', trim($name)), 0, 2) as $w) $initial .= mb_strtoupper(mb_substr($w, 0, 1));
    ?><!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?> · <?= e(APP_NAME) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(url('assets/style.css')) ?>">
</head>
<body>
<div class="app">
  <aside class="sidebar">
    <div class="brand"><span class="logo"><?= icon('home', 20) ?></span><span><?= e(APP_NAME) ?></span></div>
    <div class="role-label"><?= $role === 'pemilik' ? 'PANEL PEMILIK' : 'PANEL PENYEWA' ?></div>
    <nav>
      <?php foreach ($nav as $n): ?>
        <a class="nav-item<?= $active === $n[0] ? ' active' : '' ?>" href="<?= e(url($folder . '/' . $n[0] . '.php')) ?>">
          <?= icon($n[2], 20) ?><span><?= e($n[1]) ?></span>
          <?php if ($n[3] !== '' && !empty($badge[$n[3]])): ?><span class="nav-badge"><?= (int)$badge[$n[3]] ?></span><?php endif; ?>
        </a>
      <?php endforeach; ?>
    </nav>
    <div class="grow"></div>
    <div class="user-card"><span class="avatar"><?= e($initial) ?></span><div><div class="u-name"><?= e($name) ?></div><div class="u-sub"><?= e($subname) ?></div></div></div>
    <form method="post" action="<?= e(url('logout.php')) ?>"><?= csrf_field() ?><button class="nav-item logout" type="submit"><?= icon('out', 20) ?><span>Keluar</span></button></form>
  </aside>
  <main class="main">
    <header class="page-head">
      <div>
        <?php if ($crumb): ?><div class="crumb"><?= e($crumb) ?></div><?php endif; ?>
        <h1><?= e($title) ?></h1>
        <?php if ($sub): ?><p class="muted"><?= e($sub) ?></p><?php endif; ?>
      </div>
      <div class="actions"><?= $actions ?></div>
    </header>
    <?php foreach (get_flash() as $f): ?><div class="alert a-<?= e($f[0]) ?>"><?= e($f[1]) ?></div><?php endforeach; ?>
<?php
}
function render_footer() {
    ?>
  </main>
</div>
<script src="<?= e(url('assets/app.js')) ?>"></script>
</body>
</html>
<?php
}

// ---------- Data penyewa yang sedang login ----------
function penyewa_saya($userId) {
    $me = one("SELECT p.*, k.nomor_kamar, k.harga, k.fasilitas, u.username
               FROM penyewa p JOIN users u ON u.id = p.user_id LEFT JOIN kamar k ON k.id = p.id_kamar
               WHERE p.user_id = ? AND p.status = 'Aktif'", [$userId]);
    if (!$me) { http_response_code(404); exit('Data penyewa tidak ditemukan.'); }
    return $me;
}
