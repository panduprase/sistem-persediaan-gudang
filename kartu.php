<?php
require __DIR__ . '/includes/init.php';
$barang = rows("SELECT id, kode, nama FROM barang ORDER BY nama");
$bid = (int)($_GET['barang_id'] ?? 0);
$b = $bid ? row("SELECT * FROM barang WHERE id=?", [$bid]) : null;
page_header('Kartu Stok');
?>
<div class="toolbar"><form method="get"><select class="in" name="barang_id" onchange="this.form.submit()" style="width:320px"><option value="">- pilih barang -</option>
<?php foreach ($barang as $x): ?><option value="<?= (int)$x['id'] ?>"<?= $bid === (int)$x['id'] ? ' selected' : '' ?>><?= e($x['kode'] . ' - ' . $x['nama']) ?></option><?php endforeach; ?></select><button class="btn ghost">Tampilkan</button></form></div>
<?php
if ($b) {
    $mv = rows("SELECT tanggal, created_at, no_trx, 'Masuk' jenis, qty, COALESCE(keterangan,'') ket FROM barang_masuk WHERE barang_id=?
                UNION ALL SELECT tanggal, created_at, no_trx, 'Keluar', qty, tujuan FROM barang_keluar WHERE barang_id=?
                ORDER BY tanggal, created_at, no_trx", [$bid, $bid]);
    $m = 0; $k = 0;
    foreach ($mv as $r) { if ($r['jenis'] === 'Masuk') { $m += $r['qty']; } else { $k += $r['qty']; } }
    $saldo = (int)$b['stok'] - $m + $k;   // saldo awal sebelum transaksi tercatat
    echo '<div class="tblwrap"><table class="tbl"><thead><tr><th>Tanggal</th><th>No. Transaksi</th><th>Keterangan</th><th class="r">Masuk</th><th class="r">Keluar</th><th class="r">Saldo</th></tr></thead><tbody>';
    echo '<tr><td colspan="5"><b>Saldo awal</b></td><td class="r"><b>' . $saldo . '</b></td></tr>';
    foreach ($mv as $r) {
        $saldo += ($r['jenis'] === 'Masuk') ? $r['qty'] : -$r['qty'];
        echo '<tr><td>' . tgl($r['tanggal']) . '</td><td>' . e($r['no_trx']) . '</td><td>' . e($r['ket']) . '</td><td class="r">' . ($r['jenis'] === 'Masuk' ? (int)$r['qty'] : '') . '</td><td class="r">' . ($r['jenis'] === 'Keluar' ? (int)$r['qty'] : '') . '</td><td class="r">' . $saldo . '</td></tr>';
    }
    echo '</tbody><tfoot><tr><td colspan="3" class="r">Total</td><td class="r">' . $m . '</td><td class="r">' . $k . '</td><td class="r">' . (int)$b['stok'] . ' ' . e($b['satuan']) . '</td></tr></tfoot></table></div>';
} else {
    echo '<p class="muted">Pilih barang untuk melihat riwayat keluar-masuk dan saldonya.</p>';
}
page_footer();
