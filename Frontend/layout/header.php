<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['UserID'], $_SESSION['Role'])) {
    header("Location: ../../Auth/logout.php");
    exit;
}
$Role = $_SESSION['Role'];

$link = 'whitespace-nowrap rounded-lg px-3 py-1.5 text-sm font-semibold text-slate-600 hover:bg-slate-100 hover:text-slate-900';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Kasir</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        acc: {
                            DEFAULT: '#098400',
                            d: '#098400',
                            s: '#fdece9'
                        }
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-slate-100 text-slate-900 ">

    <header class="sticky top-0 z-20 border-b border-slate-200 bg-white">

        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3 ">
            <strong class="text-lg">Kantin Digital</strong>
            <div class="flex items-center gap-3 ">
                <span class="text-sm">
                    <?= htmlspecialchars($_SESSION['NamaLengkap']) ?>
                    <span class="text-slate-500">(<?= strtoupper($Role) ?>)</span>
                </span>
                <a href="../../Auth/logout.php" class="rounded-lg border border-slate-900 px-3 py-1.5 text-sm font-semibold hover:bg-slate-900 hover:text-white">Keluar</a>
            </div>
        </div>

        <nav class="mx-auto flex max-w-6xl gap-1 overflow-x-auto px-4 pb-2 ">
            <?php if ($Role == 'admin'): ?>
                <a href="../admin/dashboard.php" class="<?= $link ?>">Dashboard</a>
                <a href="../admin/registrasi.php" class="<?= $link ?>">Buat Akun</a>
                <a href="../admin/laporan.php" class="<?= $link ?>">Semua Transaksi</a>

            <?php elseif ($Role == 'penjual'): ?>
                <a href="../penjual/dashboard.php" class="<?= $link ?>">Dashboard</a>
                <a href="../penjual/produk.php" class="<?= $link ?>">Produk Saya</a>
                <a href="../penjual/kupon.php" class="<?= $link ?>">Kupon Diskon</a>
                <a href="../penjual/pesanan.php" class="<?= $link ?>">Pesanan Masuk</a>
                <a href="../penjual/profil.php" class="<?= $link ?>">Kode QRIS</a>
                <a href="../penjual/scan/scan.html" class="<?= $link ?>">Scan Produk</a>

            <?php else: ?>
                <a href="../user/katalog.php" class="<?= $link ?>">Belanja Produk</a>
                <a href="../user/riwayat.php" class="<?= $link ?>">Riwayat Belanja</a>

            <?php endif; ?>
        </nav>

    </header>