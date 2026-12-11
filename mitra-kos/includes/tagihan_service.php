<?php
/**
 * Tagihan otomatis.
 * Tagihan pertama terbit pada tanggal masuk penyewa, lalu terbit lagi setiap 1 bulan
 * pada tanggal yang sama (bila bulan tidak punya tanggal tsb, dipakai hari terakhir bulan itu).
 * Aman dijalankan berulang: kombinasi (penyewa, periode_mulai) bersifat unik.
 */
function tanggal_ke(DateTime $masuk, $n) {
    $y = (int)$masuk->format('Y');
    $m = (int)$masuk->format('n') + $n;
    $d = (int)$masuk->format('j');
    $y += intdiv($m - 1, 12);
    $m = (($m - 1) % 12) + 1;
    $maks = (int)date('t', mktime(0, 0, 0, $m, 1, $y));
    return new DateTime(sprintf('%04d-%02d-%02d', $y, $m, min($d, $maks)));
}

function buat_tagihan_otomatis(PDO $db, $idPenyewa = null) {
    $sql = "SELECT p.id, p.id_kamar, p.tanggal_masuk, k.harga
            FROM penyewa p JOIN kamar k ON k.id = p.id_kamar
            WHERE p.status = 'Aktif'";
    $params = [];
    if ($idPenyewa) { $sql .= ' AND p.id = ?'; $params[] = $idPenyewa; }
    $st = $db->prepare($sql);
    $st->execute($params);
    $today = new DateTime('today');
    $ins = $db->prepare(
        "INSERT IGNORE INTO tagihan
         (id_penyewa, id_kamar, tanggal_tagihan, periode_mulai, periode_selesai, total_tagihan, total_bayar, sisa_tagihan, status)
         VALUES (?, ?, ?, ?, ?, ?, 0, ?, 'Belum Lunas')"
    );
    $dibuat = 0;
    foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $p) {
        $masuk = new DateTime($p['tanggal_masuk']);
        for ($n = 0; $n < 600; $n++) {
            $mulai = tanggal_ke($masuk, $n);
            if ($mulai > $today) break;
            $selesai = tanggal_ke($masuk, $n + 1);
            $selesai->modify('-1 day');
            $ins->execute([
                $p['id'], $p['id_kamar'], $mulai->format('Y-m-d'),
                $mulai->format('Y-m-d'), $selesai->format('Y-m-d'),
                $p['harga'], $p['harga'],
            ]);
            $dibuat += $ins->rowCount();
        }
    }
    return $dibuat;
}
