<?php
require_once __DIR__ . '/../../../Config/koneksi.php';
require_once __DIR__ . '/kode.php';

$db = (new koneksi())->conn;
$id = (int)($_GET['id'] ?? 0);

$stmt = $db->prepare("SELECT ProdukID, NamaProduk, Harga FROM produk WHERE ProdukID = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$p = $stmt->get_result()->fetch_assoc();
if (!$p) { http_response_code(404); exit('Produk tidak ada'); }

$kode = buatKode((int)$p['ProdukID'], $p['Harga'], $p['NamaProduk']);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Cetak Barcode</title>
    <style>
        body { font-family: sans-serif; text-align: center; padding: 20px; }
        @media print { button { display: none; } }
    </style>
</head>
<body>
    <h3><?= htmlspecialchars($p['NamaProduk']) ?></h3>
    <svg id="barcode"></svg><br>
    <button onclick="window.print()">Cetak</button>

    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>
    <script>
        JsBarcode("#barcode", <?= json_encode($kode) ?>, {
            format: "CODE128", width: 3, height: 80, margin: 15, displayValue: true
        });
    </script>
</body>
</html>