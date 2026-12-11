<?php
require_once __DIR__ . '/../config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

const BULAN = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
const BULAN_PANJANG = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

// ---------- URL & redirect ----------
function base_url() {
    static $b = null;
    if ($b !== null) return $b;
    if (BASE_URL !== '') { $b = rtrim(BASE_URL, '/'); return $b; }
    $dr = $_SERVER['DOCUMENT_ROOT'] ?? '';
    $doc = $dr !== '' ? realpath($dr) : false;
    $root = realpath(__DIR__ . '/..');
    $b = '';
    if ($doc && $root && strpos($root, $doc) === 0) {
        $b = str_replace('\\', '/', substr($root, strlen($doc)));
    }
    $b = rtrim($b, '/');
    return $b;
}
function url($path) { return base_url() . '/' . ltrim($path, '/'); }
function redirect($path) { header('Location: ' . url($path)); exit; }

// ---------- Database ----------
function db() {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        $pdo->exec("SET time_zone = '+07:00'");
    }
    return $pdo;
}
function q($sql, $params = []) { $st = db()->prepare($sql); $st->execute($params); return $st; }
function one($sql, $params = []) { $r = q($sql, $params)->fetch(); return $r ? $r : null; }
function all($sql, $params = []) { return q($sql, $params)->fetchAll(); }
function val($sql, $params = []) { $r = q($sql, $params)->fetchColumn(); return $r === false ? null : $r; }

// ---------- Format ----------
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function rupiah($n) { return 'Rp ' . number_format((int)$n, 0, ',', '.'); }
function tgl($d, $tahun = true) {
    if (!$d) return '-';
    $t = strtotime($d);
    return date('j', $t) . ' ' . BULAN[(int)date('n', $t) - 1] . ($tahun ? ' ' . date('Y', $t) : '');
}
function tgl_input($d) { return $d ? date('Y-m-d', strtotime($d)) : ''; }
function periode_teks($mulai, $selesai) {
    $sameYear = date('Y', strtotime($mulai)) === date('Y', strtotime($selesai));
    return tgl($mulai, !$sameYear) . ' – ' . tgl($selesai, true);
}
function valid_date($s) {
    $d = DateTime::createFromFormat('Y-m-d', (string)$s);
    return $d && $d->format('Y-m-d') === $s;
}

// ---------- Flash & CSRF ----------
function flash($type, $msg) { $_SESSION['flash'][] = [$type, $msg]; }
function get_flash() { $f = $_SESSION['flash'] ?? []; unset($_SESSION['flash']); return $f; }
function csrf_token() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_field() { return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">'; }
function csrf_check() {
    $t = $_POST['csrf'] ?? '';
    if (!is_string($t) || !hash_equals(csrf_token(), $t)) {
        http_response_code(400);
        exit('Permintaan tidak valid (CSRF). Muat ulang halaman lalu coba lagi.');
    }
}

// ---------- Auth ----------
function current_user() {
    static $u = false;
    if ($u !== false) return $u;
    $u = null;
    if (!empty($_SESSION['uid'])) {
        $u = one('SELECT * FROM users WHERE id = ? AND is_active = 1', [$_SESSION['uid']]);
        if (!$u) unset($_SESSION['uid']);
    }
    return $u;
}
function redirect_home($u) {
    redirect($u['role'] === 'pemilik' ? 'pemilik/dashboard.php' : 'penyewa/dashboard.php');
}
function require_role($role) {
    $u = current_user();
    if (!$u) redirect('login.php');
    if ($u['role'] !== $role) { http_response_code(403); exit('Akses ditolak.'); }
    return $u;
}

require_once __DIR__ . '/tagihan_service.php';
require_once __DIR__ . '/layout.php';
