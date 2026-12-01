<?php

require_once __DIR__ . '/../../../Config/koneksi.php';
require_once __DIR__ . '/kode.php';
header('Content-Type: application/json');

$kode = strtoupper(trim($_GET['kode'] ?? ''));

if (!preg_match('/^(\d)([A-Z]{2})(\d+)$/', $kode, $m)) {
    http_response_code(400);
    echo json_encode(['error' => 'Format kode tidak valid']);
    exit;
}

$db = (new koneksi())->conn;
$id = (int)$m[3];

$stmt = $db->prepare(
    "SELECT pr.ProdukID, pr.NamaProduk, pr.Harga, pr.Stok,
            k.NamaKategori, u.NamaLengkap AS Penjual
     FROM produk pr
     LEFT JOIN kategori k ON k.KategoriID = pr.KategoriID
     LEFT JOIN user u     ON u.UserID     = pr.PenjualID
     WHERE pr.ProdukID = ?"
);
$stmt->bind_param('i', $id);
$stmt->execute();
$p = $stmt->get_result()->fetch_assoc();

if (!$p || buatKode((int)$p['ProdukID'], $p['Harga'], $p['NamaProduk']) !== $kode) {
    http_response_code(404);
    echo json_encode(['error' => 'Produk tidak ditemukan']);
    exit;
}

echo json_encode($p);