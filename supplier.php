<?php
require __DIR__ . '/includes/init.php';
crud([
    'table' => 'supplier', 'title' => 'Data Supplier',
    'fields' => ['nama' => ['label' => 'Nama Supplier', 'required' => true], 'telepon' => ['label' => 'Telepon'], 'alamat' => ['label' => 'Alamat', 'type' => 'textarea']],
    'list' => ['nama', 'telepon', 'alamat'], 'search' => ['nama', 'telepon'], 'order' => 'nama ASC',
]);
