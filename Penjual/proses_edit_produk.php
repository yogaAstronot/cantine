<?php
require_once '../Backend/Produk.php';
session_start();

if (($_SESSION['Role'] ?? '') !== 'penjual') { header("Location: ../index.php"); exit; }

$kembali = $_SERVER['HTTP_REFERER'] ?? '../index.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
    $nama = trim($_POST['NamaProduk'] ?? '');

    if ($nama !== '') {
        (new Produk())->ubahProduk(
            (int)$_POST['ProdukID'],
            (int)$_SESSION['UserID'],
            (int)($_POST['KategoriID'] ?? 0),
            $nama,
            max(0, (float)$_POST['Harga']),
            max(0, (int)$_POST['Stok'])
        );
    }
}

header("Location: $kembali");
exit;