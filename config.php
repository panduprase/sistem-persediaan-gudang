<?php
// Konfigurasi koneksi database - sesuaikan dengan MySQL/XAMPP Anda
const DB_HOST = 'localhost';
const DB_NAME = 'db_gudang';
const DB_USER = 'root';
const DB_PASS = '';
const APP_NAME = 'SIM Gudang';

date_default_timezone_set('Asia/Jakarta');
$MENU = ['Utama' => ['index.php' => 'Dashboard', 'stok.php' => 'Stok Barang'], 'Transaksi' => ['masuk.php' => 'Barang Masuk', 'keluar.php' => 'Barang Keluar', 'kartu.php' => 'Kartu Stok', 'laporan.php' => 'Laporan'], 'Master Data' => ['barang.php' => 'Barang', 'kategori.php' => 'Kategori', 'supplier.php' => 'Supplier']];
