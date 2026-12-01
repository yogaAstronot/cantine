<?php
require_once '../../Backend/Transaksi.php'; // atau file session / backend yang sesuai
session_start();

if (!isset($_SESSION['Role']) || $_SESSION['Role'] != 'penjual') { 
    header("Location: ../../index.php"); 
    exit; 
}

// Menu sidebar: [file, label, path ikon]. Tambah menu baru cukup tambah satu baris.
$halamanAktif = basename($_SERVER['PHP_SELF']);
$menu = [
    ['dashboard.php', 'Dashboard',     'M3 12l9-9 9 9M5 10v10a1 1 0 001 1h3v-6h6v6h3a1 1 0 001-1V10'],
    ['produk.php',    'Produk Saya',   'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
    ['kupon.php',     'Kupon Diskon',  'M7 7h.01M7 3h5a2 2 0 011.41.59l7 7a2 2 0 010 2.82l-5 5a2 2 0 01-2.82 0l-7-7A2 2 0 013 10V5a2 2 0 012-2z'],
    ['pesanan.php',   'Pesanan Masuk', 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4'],
    ['profil.php',      'Qris Code',     'M4 4h6v6H4V4zm10 0h6v6h-6V4zM4 14h6v6H4v-6zm10 0h2v2h-2v-2zm4 0h2v6h-6v-2h4v-4zm-4 4h2v2h-2v-2z'],
        ['scan/scan.php', 'Scan Produk',    'M3 7V5a2 2 0 012-2h2M17 3h2a2 2 0 012 2v2M21 17v2a2 2 0 01-2 2h-2M7 21H5a2 2 0 01-2-2v-2M7 12h10'],

];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Qris Code - Kasir Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen font-sans text-gray-700">
<div id="overlay" class="fixed inset-0 z-30 hidden bg-black/40 lg:hidden" onclick="toggleSidebar(false)"></div>

<aside id="sidebar" class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col bg-emerald-800 text-white shadow-xl transition-transform duration-300 lg:translate-x-0" aria-label="Menu utama">
    <div class="flex h-16 shrink-0 items-center justify-between border-b border-white/10 px-5">
        <span class="text-base font-extrabold tracking-wider text-white">KASIR DIGITAL</span>
        <button type="button" class="rounded-lg p-1.5 text-emerald-100 hover:bg-white/10 lg:hidden" onclick="toggleSidebar(false)" aria-label="Tutup menu">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    <nav class="flex-1 space-y-1 overflow-y-auto p-3 text-sm font-medium">
        <p class="px-3 pb-1 pt-2 text-[11px] font-semibold uppercase tracking-wider text-emerald-200/70">Menu</p>
        <?php foreach ($menu as [$file, $label, $ikon]): ?>
            <?php $aktif = ($halamanAktif === $file); ?>
            <a href="<?= $file ?>" <?= $aktif ? 'aria-current="page"' : '' ?>
               class="flex items-center gap-3 rounded-xl px-3 py-2.5 transition <?= $aktif ? 'bg-white text-emerald-800 shadow-sm' : 'text-emerald-50/90 hover:bg-white/10 hover:text-white' ?>">
                <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="<?= $ikon ?>"/></svg>
                <span class="flex-1"><?= $label ?></span>
                <?php if ($file === 'pesanan.php' && !empty($badgePesanan)): ?>
                    <span class="rounded-full bg-amber-400 px-2 py-0.5 text-[11px] font-bold text-amber-950"><?= (int)$badgePesanan ?></span>
                <?php endif; ?>
            </a>
        <?php endforeach; ?>
    </nav>

    <div class="shrink-0 border-t border-white/10 p-3">
        <div class="flex items-center gap-3 rounded-xl bg-white/10 p-3">
            <div class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-white font-bold text-emerald-800">
                <?= htmlspecialchars(strtoupper(mb_substr($_SESSION['NamaLengkap'], 0, 1))) ?>
            </div>
            <div class="min-w-0">
                <p class="truncate text-sm font-semibold text-white"><?= htmlspecialchars($_SESSION['NamaLengkap']) ?></p>
                <span class="rounded-full bg-emerald-600 px-2 py-0.5 text-[10px] font-semibold text-white">PENJUAL</span>
            </div>
        </div>
        <a href="../../auth/logout.php" class="mt-2 flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-rose-200 transition hover:bg-rose-500/20 hover:text-white">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
            Logout
        </a>
    </div>
</aside>

<div class="lg:pl-64">
    <header class="sticky top-0 z-20 flex h-14 items-center gap-3 border-b border-gray-100 bg-white/90 px-4 backdrop-blur lg:hidden">
        <button type="button" onclick="toggleSidebar(true)" class="rounded-lg p-2 text-gray-600 hover:bg-gray-100" aria-label="Buka menu" aria-controls="sidebar">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
        </button>
        <span class="font-extrabold tracking-wider text-emerald-700">KASIR DIGITAL</span>
    </header>

    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

        <div class="mx-auto max-w-3xl">
            <div class="mb-6">
                <h2 class="text-2xl font-bold text-gray-900">QRIS Toko</h2>
                <p class="text-sm text-gray-500 mt-1">Upload atau perbarui gambar QRIS toko kamu agar pembeli dapat melakukan pembayaran digital.</p>
            </div>

            <?php if (isset($_SESSION['sukses'])): ?>
                <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-sm flex justify-between items-center shadow-sm" role="alert">
                    <span><?= $_SESSION['sukses']; unset($_SESSION['sukses']); ?></span>
                    <button type="button" class="text-emerald-600 hover:text-emerald-800 font-bold" onclick="this.parentElement.remove();">&times;</button>
                </div>
            <?php endif; ?>

            <div class="bg-white border border-gray-100 shadow-sm rounded-2xl p-6 sm:p-8">
                <form action="../../Penjual/proses_qris.php" method="POST" enctype="multipart/form-data" class="space-y-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Upload Gambar QRIS Toko Kamu:</label>
                        <div class="flex items-center justify-center w-full">
                            <label class="flex flex-col items-center justify-center w-full h-36 border-2 border-gray-300 border-dashed rounded-xl cursor-pointer bg-gray-50 hover:bg-gray-100 transition">
                                <div class="flex flex-col items-center justify-center pt-5 pb-6 px-4 text-center">
                                    <svg class="w-8 h-8 mb-2 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                                    <p class="mb-1 text-sm text-gray-500"><span class="font-semibold">Klik untuk memilih file</span> atau seret kesini</p>
                                    <p class="text-xs text-gray-400">PNG, JPG atau JPEG (Maks. 2MB)</p>
                                </div>
                                <input type="file" name="qris" accept="image/*" required class="hidden" onchange="document.getElementById('file-name').textContent = this.files[0] ? this.files[0].name : 'Belum ada file dipilih';">
                            </label>
                        </div>
                        <p id="file-name" class="mt-2 text-xs text-gray-500 font-medium">Belum ada file dipilih</p>
                    </div>

                    <button type="submit" name="simpan_qris" class="w-full py-2.5 px-4 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-xl transition shadow-sm">Simpan QRIS</button>
                </form>
            </div>
        </div>

    </main>
</div>

<script>
    var sidebar = document.getElementById('sidebar'), overlay = document.getElementById('overlay');
    function toggleSidebar(buka) {
        sidebar.classList.toggle('-translate-x-full', !buka);
        overlay.classList.toggle('hidden', !buka);
        document.body.classList.toggle('overflow-hidden', buka);
    }
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') toggleSidebar(false); });
</script>
</body>
</html>
