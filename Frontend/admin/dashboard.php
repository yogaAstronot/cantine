<?php

require_once '../layout/header.php';
if ($_SESSION['Role'] != 'admin') { header("Location: ../../index.php"); exit; }
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
        
</head>
<body class="opacity-0 translate-y-2 transition-all duration-1000 ease-out">
    <h2>Dashboard Administrator</h2>
<p>Halo, <strong><?= $_SESSION['NamaLengkap'] ?></strong>.</p>
<ul>
    <li><a href="registrasi.php">Buat Akun Penjual / User</a></li>
    <li><a href="laporan.php">Cek Semua Transaksi</a></li>
</ul>
<?php require_once '../layout/footer.php'; ?>
    <script src="Assets/js/transisi.js"></script>

</body>
</html>

