<?php
require __DIR__ . '/includes/init.php';
$barang = rows("SELECT id, kode, nama, satuan, stok FROM barang ORDER BY nama");
$err = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tgl = post('tanggal');
    $bid = (int)post('barang_id');
    $qty = (int)post('qty');
    $tujuan = post('tujuan');
    $ket = post('keterangan');
    if (!strtotime($tgl)) { $err[] = 'Tanggal tidak valid.'; }
    if (!val("SELECT id FROM barang WHERE id=?", [$bid])) { $err[] = 'Pilih barang.'; }
    if ($qty < 1) { $err[] = 'Jumlah harus minimal 1.'; }
    if ($tujuan === '') { $err[] = 'Tujuan / penerima wajib diisi.'; }
    if (!$err) {
        try {
            $pdo->beginTransaction();
            $stok = val("SELECT stok FROM barang WHERE id=? FOR UPDATE", [$bid]);
            if ($stok === null || (int)$stok < $qty) { throw new RuntimeException('Stok tidak mencukupi (tersedia ' . (int)$stok . ').'); }
            $no = next_no('BK', 'barang_keluar', 'no_trx');
            q("INSERT INTO barang_keluar (no_trx, tanggal, barang_id, qty, tujuan, keterangan, user_id) VALUES (?,?,?,?,?,?,?)",
              [$no, $tgl, $bid, $qty, $tujuan, $ket ?: null, $_SESSION['user']['id']]);
            q("UPDATE barang SET stok=stok-? WHERE id=?", [$qty, $bid]);
            $pdo->commit();
            flash('Barang keluar ' . $no . ' tercatat. Stok berkurang ' . $qty . '.');
            redirect('keluar.php');
        } catch (Throwable $ex) {
            if ($pdo->inTransaction()) { $pdo->rollBack(); }
            $err[] = ($ex instanceof RuntimeException) ? $ex->getMessage() : 'Transaksi gagal disimpan.';
        }
    }
}
$list = rows("SELECT k.*, b.nama barang, b.satuan FROM barang_keluar k JOIN barang b ON b.id=k.barang_id ORDER BY k.id DESC LIMIT 30");
page_header('Barang Keluar');
if ($err) { echo '<div class="alert err">' . implode('<br>', array_map('e', $err)) . '</div>'; }
?>
<form method="post" class="card form"><?= csrf_field() ?>
<div class="grid2">
  <div><label>Tanggal *</label><input type="date" name="tanggal" value="<?= e(post('tanggal', date('Y-m-d'))) ?>" required></div>
  <div><label>Barang *</label><select name="barang_id" required><option value="">- pilih barang -</option>
    <?php foreach ($barang as $b): ?><option value="<?= (int)$b['id'] ?>"<?= (string)post('barang_id') === (string)$b['id'] ? ' selected' : '' ?>><?= e($b['kode'] . ' - ' . $b['nama'] . ' (stok ' . $b['stok'] . ' ' . $b['satuan'] . ')') ?></option><?php endforeach; ?></select></div>
  <div><label>Jumlah *</label><input type="number" name="qty" min="1" value="<?= e(post('qty', '1')) ?>" required></div>
  <div><label>Tujuan / Penerima *</label><input name="tujuan" maxlength="150" value="<?= e(post('tujuan')) ?>" required></div>
  <div><label>Keterangan</label><input name="keterangan" maxlength="255" value="<?= e(post('keterangan')) ?>"></div>
</div>
<div class="actions"><button class="btn">Simpan Barang Keluar</button></div>
</form>
<h3>30 Transaksi Terakhir</h3>
<div class="tblwrap"><table class="tbl"><thead><tr><th>No. Transaksi</th><th>Tanggal</th><th>Barang</th><th class="r">Qty</th><th>Tujuan</th><th>Keterangan</th></tr></thead><tbody>
<?php foreach ($list as $r): ?><tr><td><?= e($r['no_trx']) ?></td><td><?= tgl($r['tanggal']) ?></td><td><?= e($r['barang']) ?></td><td class="r"><?= (int)$r['qty'] ?> <?= e($r['satuan']) ?></td><td><?= e($r['tujuan']) ?></td><td><?= e($r['keterangan']) ?></td></tr><?php endforeach; ?>
<?php if (!$list): ?><tr><td colspan="6">Belum ada barang keluar.</td></tr><?php endif; ?>
</tbody></table></div>
<?php page_footer();
