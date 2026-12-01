<?php
require_once __DIR__ . '/../../../Config/koneksi.php';
require_once __DIR__ . '/kode.php';

$db   = (new koneksi())->conn;
$rows = $db->query('SELECT ProdukID, NamaProduk, Harga, Stok FROM produk ORDER BY ProdukID')
           ->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Daftar Produk</title>
  <style>
    body { font-family: sans-serif; padding: 20px; }
    table { border-collapse: collapse; width: 100%; max-width: 700px; }
    th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
    th { background: #f0f0f0; }
  </style>
</head>
<body>
  <h2>Daftar Produk</h2>
  <p><a href="scan.html">Buka Scanner</a></p>
  <table>
    <tr><th>ID</th><th>Nama</th><th>Harga</th><th>Stok</th><th>Kode</th><th></th></tr>
    <?php foreach ($rows as $r): ?>
    <tr>
      <td><?= (int)$r['ProdukID'] ?></td>
      <td><?= htmlspecialchars($r['NamaProduk']) ?></td>
      <td>Rp <?= number_format($r['Harga'], 0, ',', '.') ?></td>
      <td><?= (int)$r['Stok'] ?></td>
      <td><code><?= htmlspecialchars(buatKode((int)$r['ProdukID'], $r['Harga'], $r['NamaProduk'])) ?></code></td>
      <td><a href="cetak.php?id=<?= (int)$r['ProdukID'] ?>" target="_blank">Cetak barcode</a></td>
    </tr>
    <?php endforeach; ?>
  </table>
</body>
</html>