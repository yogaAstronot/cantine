<?php
require_once '../Backend/Produk.php';
session_start();

if (($_SESSION['Role'] ?? '') !== 'penjual') { header("Location: ../index.php"); exit; }

$kembali = $_SERVER['HTTP_REFERER'] ?? '../index.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
    header("Location: $kembali"); exit;
}

$produkObj = new Produk();
$userId = (int)$_SESSION['UserID'];
$aksi   = $_POST['aksi'] ?? '';
$id     = (int)($_POST['KategoriID'] ?? 0);
$nama   = trim($_POST['NamaKategori'] ?? '');
$error  = null;
$ok     = '';

if ($aksi === 'hapus') {
    $error = $produkObj->hapusKategori($id, $userId);
    $ok = 'Kategori dihapus.';
} elseif ($nama === '') {
    $error = 'Nama kategori wajib diisi.';
} elseif ($aksi === 'tambah') {
    $produkObj->tambahKategori($userId, $nama);
    $ok = 'Kategori ditambahkan.';
} elseif ($aksi === 'ubah') {
    $produkObj->ubahKategori($id, $userId, $nama);
    $ok = 'Kategori diperbarui.';
}

$_SESSION['flash'] = $error ? ['tipe' => 'error', 'pesan' => $error] : ['tipe' => 'ok', 'pesan' => $ok];

header("Location: $kembali");
exit;