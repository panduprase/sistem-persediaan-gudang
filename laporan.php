<?php
require __DIR__ . '/includes/init.php';
$dari = $_GET['dari'] ?? date('Y-m-01');
$sampai = $_GET['sampai'] ?? date('Y-m-d');
$masuk = rows("SELECT m.*, b.nama barang, b.satuan, s.nama supplier FROM barang_masuk m JOIN barang b ON b.id=m.barang_id LEFT JOIN supplier s ON s.id=m.supplier_id WHERE m.tanggal BETWEEN ? AND ? ORDER BY m.tanggal, m.id", [$dari, $sampai]);
$keluar = rows("SELECT k.*, b.nama barang, b.satuan FROM barang_keluar k JOIN barang b ON b.id=k.barang_id WHERE k.tanggal BETWEEN ? AND ? ORDER BY k.tanggal, k.id", [$dari, $sampai]);
$tm = 0; $tn = 0; $tk = 0;
foreach ($masuk as $r) { $tm += $r['qty']; $tn += $r['qty'] * $r['harga']; }
foreach ($keluar as $r) { $tk += $r['qty']; }
page_header('Laporan Persediaan');
?>
<div class="toolbar"><form method="get">Dari <input class="in" type="date" name="dari" value="<?= e($dari) ?>"> sampai <input class="in" type="date" name="sampai" value="<?= e($sampai) ?>"><button class="btn">Tampilkan</button></form><button class="btn ghost" onclick="window.print()">Cetak</button></div>
<div class="stats"><?php stat_box('Total unit masuk', $tm); stat_box('Nilai pembelian', rupiah($tn)); stat_box('Total unit keluar', $tk); ?></div>
<h3>Barang Masuk</h3>
<div class="tblwrap"><table class="tbl"><thead><tr><th>Tanggal</th><th>No.</th><th>Barang</th><th>Supplier</th><th class="r">Qty</th><th class="r">Harga</th><th class="r">Jumlah</th></tr></thead><tbody>
<?php foreach ($masuk as $r): ?><tr><td><?= tgl($r['tanggal']) ?></td><td><?= e($r['no_trx']) ?></td><td><?= e($r['barang']) ?></td><td><?= e($r['supplier'] ?: '-') ?></td><td class="r"><?= (int)$r['qty'] ?> <?= e($r['satuan']) ?></td><td class="r"><?= rupiah($r['harga']) ?></td><td class="r"><?= rupiah($r['qty'] * $r['harga']) ?></td></tr><?php endforeach; ?>
<?php if (!$masuk): ?><tr><td colspan="7">Tidak ada data.</td></tr><?php endif; ?>
</tbody><tfoot><tr><td colspan="6" class="r">Total</td><td class="r"><?= rupiah($tn) ?></td></tr></tfoot></table></div>
<h3>Barang Keluar</h3>
<div class="tblwrap"><table class="tbl"><thead><tr><th>Tanggal</th><th>No.</th><th>Barang</th><th>Tujuan</th><th class="r">Qty</th></tr></thead><tbody>
<?php foreach ($keluar as $r): ?><tr><td><?= tgl($r['tanggal']) ?></td><td><?= e($r['no_trx']) ?></td><td><?= e($r['barang']) ?></td><td><?= e($r['tujuan']) ?></td><td class="r"><?= (int)$r['qty'] ?> <?= e($r['satuan']) ?></td></tr><?php endforeach; ?>
<?php if (!$keluar): ?><tr><td colspan="5">Tidak ada data.</td></tr><?php endif; ?>
</tbody></table></div>
<?php page_footer();
