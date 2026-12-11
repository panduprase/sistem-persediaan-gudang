<?php
require __DIR__ . '/includes/init.php';
crud([
    'table' => 'barang', 'title' => 'Data Barang',
    'fields' => [
        'kode' => ['label' => 'Kode Barang', 'required' => true],
        'nama' => ['label' => 'Nama Barang', 'required' => true],
        'kategori_id' => ['label' => 'Kategori', 'type' => 'select', 'required' => true, 'options_sql' => 'SELECT id, nama FROM kategori ORDER BY nama'],
        'satuan' => ['label' => 'Satuan', 'required' => true],
        'stok' => ['label' => 'Stok Awal', 'type' => 'number', 'min' => 0, 'add_only' => true],
        'stok_min' => ['label' => 'Stok Minimum', 'type' => 'number', 'min' => 0, 'default' => 5],
        'harga_beli' => ['label' => 'Harga Beli (Rp)', 'type' => 'number', 'min' => 0, 'fmt' => 'rupiah'],
    ],
    'list' => ['kode', 'nama', 'kategori_id', 'satuan', 'stok', 'stok_min', 'harga_beli'], 'search' => ['kode', 'nama'], 'order' => 'nama ASC',
]);
