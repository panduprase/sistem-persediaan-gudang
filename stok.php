<?php
require __DIR__ . '/includes/init.php';
$qs = trim($_GET['q'] ?? '');
$p = [];
$where = '';
if ($qs !== '') { $where = ' WHERE b.kode LIKE ? OR b.nama LIKE ?'; $p = ['%' . $qs . '%', '%' . $qs . '%']; }
$data = rows("SELECT b.*, k.nama kategori FROM barang b JOIN kategori k ON k.id=b.kategori_id$where ORDER BY b.nama", $p);
page_header('Stok Barang');
?>
<div class="toolbar"><form method="get"><input class="in" name="q" placeholder="Cari barang..." value="<?= e($qs) ?>" style="width:220px"><button class="btn ghost">Cari</button></form><button class="btn ghost" onclick="window.print()">Cetak</button></div>
<div class="tblwrap"><table class="tbl"><thead><tr><th>Kode</th><th>Barang</th><th>Kategori</th><th class="r">Stok</th><th class="r">Min</th><th>Status</th><th class="r">Nilai</th></tr></thead><tbody>
<?php $sum = 0; foreach ($data as $r): $nilai = $r['stok'] * $r['harga_beli']; $sum += $nilai; ?>
<tr><td><?= e($r['kode']) ?></td><td><?= e($r['nama']) ?></td><td><?= e($r['kategori']) ?></td><td class="r"><?= (int)$r['stok'] ?> <?= e($r['satuan']) ?></td><td class="r"><?= (int)$r['stok_min'] ?></td>
<td><?= $r['stok'] <= 0 ? badge('Habis', 'bad') : ($r['stok'] <= $r['stok_min'] ? badge('Menipis', 'warn') : badge('Aman', 'ok')) ?></td><td class="r"><?= rupiah($nilai) ?></td></tr>
<?php endforeach; ?>
<?php if (!$data): ?><tr><td colspan="7">Data barang tidak ditemukan.</td></tr><?php endif; ?>
</tbody><tfoot><tr><td colspan="6" class="r">Total nilai persediaan</td><td class="r"><?= rupiah($sum) ?></td></tr></tfoot></table></div>
<?php page_footer();
