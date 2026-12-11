<?php
require __DIR__ . '/includes/init.php';
$jenis = (int)val("SELECT COUNT(*) FROM barang");
$kurang = rows("SELECT kode, nama, stok, stok_min, satuan FROM barang WHERE stok<=stok_min ORDER BY stok ASC LIMIT 10");
$in = val("SELECT COALESCE(SUM(qty),0) FROM barang_masuk WHERE YEAR(tanggal)=YEAR(CURDATE()) AND MONTH(tanggal)=MONTH(CURDATE())");
$out = val("SELECT COALESCE(SUM(qty),0) FROM barang_keluar WHERE YEAR(tanggal)=YEAR(CURDATE()) AND MONTH(tanggal)=MONTH(CURDATE())");
$nilai = val("SELECT COALESCE(SUM(stok*harga_beli),0) FROM barang");
page_header('Dashboard');
echo '<div class="stats">';
stat_box('Jenis barang', $jenis);
stat_box('Perlu restok', count($kurang));
stat_box('Masuk bulan ini', $in . ' unit');
stat_box('Keluar bulan ini', $out . ' unit');
stat_box('Nilai persediaan', rupiah($nilai));
echo '</div><h3>Stok Menipis / Habis</h3><div class="tblwrap"><table class="tbl"><thead><tr><th>Kode</th><th>Barang</th><th class="r">Stok</th><th class="r">Minimum</th><th>Status</th></tr></thead><tbody>';
foreach ($kurang as $r) { echo '<tr><td>' . e($r['kode']) . '</td><td>' . e($r['nama']) . '</td><td class="r">' . (int)$r['stok'] . ' ' . e($r['satuan']) . '</td><td class="r">' . (int)$r['stok_min'] . '</td><td>' . ($r['stok'] <= 0 ? badge('Habis', 'bad') : badge('Menipis', 'warn')) . '</td></tr>'; }
if (!$kurang) { echo '<tr><td colspan="5">Semua stok di atas batas minimum.</td></tr>'; }
echo '</tbody></table></div>';
page_footer();
