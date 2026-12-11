<?php
require __DIR__ . '/includes/init.php';
$barang = rows("SELECT id, kode, nama, satuan, harga_beli FROM barang ORDER BY nama");
$supplier = rows("SELECT id, nama FROM supplier ORDER BY nama");
$err = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tgl = post('tanggal');
    $sid = (int)post('supplier_id');
    $bid = (int)post('barang_id');
    $qty = (int)post('qty');
    $harga = (float)post('harga');
    $ket = post('keterangan');
    if (!strtotime($tgl)) { $err[] = 'Tanggal tidak valid.'; }
    if (!val("SELECT id FROM barang WHERE id=?", [$bid])) { $err[] = 'Pilih barang.'; }
    if ($sid && !val("SELECT id FROM supplier WHERE id=?", [$sid])) { $err[] = 'Supplier tidak valid.'; }
    if ($qty < 1) { $err[] = 'Jumlah harus minimal 1.'; }
    if ($harga < 0) { $err[] = 'Harga tidak boleh negatif.'; }
    if (!$err) {
        try {
            $pdo->beginTransaction();
            $no = next_no('BM', 'barang_masuk', 'no_trx');
            q("INSERT INTO barang_masuk (no_trx, tanggal, supplier_id, barang_id, qty, harga, keterangan, user_id) VALUES (?,?,?,?,?,?,?,?)",
              [$no, $tgl, $sid ? $sid : null, $bid, $qty, $harga, $ket ?: null, $_SESSION['user']['id']]);
            q("UPDATE barang SET stok=stok+?, harga_beli=? WHERE id=?", [$qty, $harga, $bid]);
            $pdo->commit();
            flash('Barang masuk ' . $no . ' tercatat. Stok bertambah ' . $qty . '.');
            redirect('masuk.php');
        } catch (Throwable $ex) {
            if ($pdo->inTransaction()) { $pdo->rollBack(); }
            $err[] = 'Transaksi gagal disimpan.';
        }
    }
}
$list = rows("SELECT m.*, b.nama barang, b.satuan, s.nama supplier FROM barang_masuk m JOIN barang b ON b.id=m.barang_id LEFT JOIN supplier s ON s.id=m.supplier_id ORDER BY m.id DESC LIMIT 30");
page_header('Barang Masuk');
if ($err) { echo '<div class="alert err">' . implode('<br>', array_map('e', $err)) . '</div>'; }
?>
<form method="post" class="card form"><?= csrf_field() ?>
<div class="grid2">
  <div><label>Tanggal *</label><input type="date" name="tanggal" value="<?= e(post('tanggal', date('Y-m-d'))) ?>" required></div>
  <div><label>Supplier</label><select name="supplier_id"><option value="">- tanpa supplier -</option><?= opt_list($supplier, post('supplier_id')) ?></select></div>
  <div><label>Barang *</label><select name="barang_id" id="brg" required onchange="setHarga()"><option value="">- pilih barang -</option>
    <?php foreach ($barang as $b): ?><option value="<?= (int)$b['id'] ?>" data-h="<?= (float)$b['harga_beli'] ?>"<?= (string)post('barang_id') === (string)$b['id'] ? ' selected' : '' ?>><?= e($b['kode'] . ' - ' . $b['nama'] . ' (' . $b['satuan'] . ')') ?></option><?php endforeach; ?></select></div>
  <div><label>Jumlah *</label><input type="number" name="qty" min="1" value="<?= e(post('qty', '1')) ?>" required></div>
  <div><label>Harga Beli / Satuan (Rp)</label><input type="number" name="harga" id="hrg" min="0" step="any" value="<?= e(post('harga', '0')) ?>"></div>
  <div><label>Keterangan</label><input name="keterangan" maxlength="255" value="<?= e(post('keterangan')) ?>"></div>
</div>
<div class="actions"><button class="btn">Simpan Barang Masuk</button></div>
</form>
<script>function setHarga(){var s=document.getElementById('brg'),o=s.options[s.selectedIndex];if(o&&o.getAttribute('data-h')){document.getElementById('hrg').value=o.getAttribute('data-h');}}</script>
<h3>30 Transaksi Terakhir</h3>
<div class="tblwrap"><table class="tbl"><thead><tr><th>No. Transaksi</th><th>Tanggal</th><th>Barang</th><th class="r">Qty</th><th class="r">Harga</th><th>Supplier</th><th>Keterangan</th></tr></thead><tbody>
<?php foreach ($list as $r): ?><tr><td><?= e($r['no_trx']) ?></td><td><?= tgl($r['tanggal']) ?></td><td><?= e($r['barang']) ?></td><td class="r"><?= (int)$r['qty'] ?> <?= e($r['satuan']) ?></td><td class="r"><?= rupiah($r['harga']) ?></td><td><?= e($r['supplier'] ?: '-') ?></td><td><?= e($r['keterangan']) ?></td></tr><?php endforeach; ?>
<?php if (!$list): ?><tr><td colspan="7">Belum ada barang masuk.</td></tr><?php endif; ?>
</tbody></table></div>
<?php page_footer();
