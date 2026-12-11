<?php
require __DIR__ . '/includes/init.php';
crud(['table' => 'kategori', 'title' => 'Kategori Barang', 'fields' => ['nama' => ['label' => 'Nama Kategori', 'required' => true]], 'search' => ['nama'], 'order' => 'nama ASC']);
