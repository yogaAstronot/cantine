<?php
require_once '../../Backend/Transaksi.php';
session_start();

if (!isset($_SESSION['Role']) || $_SESSION['Role'] != 'penjual') { 
    header("Location: ../../index.php"); 
    exit; 
}

$trx = new Transaksi();
$PenjualID     = $_SESSION['UserID'];
$ringkasan     = $trx->getRingkasanPenjual($PenjualID);
$pesanan_masuk = $trx->getPesananPenjual($PenjualID);

// Folder bukti bayar (sama dengan folder upload di halaman pembeli: Assets/bukti_pembayaran/)
$urlFolderBukti = '../../Assets/bukti_pembayaran/';

// Menu sidebar: [file, label, path ikon]. Tambah menu baru cukup tambah satu baris.
$halamanAktif = basename($_SERVER['PHP_SELF']);
$menu = [
    ['dashboard.php', 'Dashboard',      'M3 12l9-9 9 9M5 10v10a1 1 0 001 1h3v-6h6v6h3a1 1 0 001-1V10'],
    ['produk.php',    'Produk Saya',    'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
    ['kupon.php',     'Kupon Diskon',   'M7 7h.01M7 3h5a2 2 0 011.41.59l7 7a2 2 0 010 2.82l-5 5a2 2 0 01-2.82 0l-7-7A2 2 0 013 10V5a2 2 0 012-2z'],
    ['pesanan.php',   'Pesanan Masuk',  'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4'],
    ['profil.php',    'Qris Code',      'M4 4h6v6H4V4zm10 0h6v6h-6V4zM4 14h6v6H4v-6zm10 0h2v2h-2v-2zm4 0h2v6h-6v-2h4v-4zm-4 4h2v2h-2v-2z'],
    ['scan/scan.php', 'Scan Produk',    'M3 7V5a2 2 0 012-2h2M17 3h2a2 2 0 012 2v2M21 17v2a2 2 0 01-2 2h-2M7 21H5a2 2 0 01-2-2v-2M7 12h10'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Penjual - Kasir Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen font-sans text-gray-700">

    <!-- Overlay (khusus HP) -->
    <div id="overlay" class="fixed inset-0 z-30 hidden bg-black/40 lg:hidden" onclick="toggleSidebar(false)"></div>

    <!-- SIDEBAR -->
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
                    <?php if ($file === 'pesanan.php' && (int)$ringkasan['pending'] > 0): ?>
                        <span class="rounded-full bg-amber-400 px-2 py-0.5 text-[11px] font-bold text-amber-950"><?= (int)$ringkasan['pending'] ?></span>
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

    <!-- AREA KONTEN -->
    <div class="lg:pl-64">
        <!-- Top bar (khusus HP) -->
        <header class="sticky top-0 z-20 flex h-14 items-center gap-3 border-b border-gray-100 bg-white/90 px-4 backdrop-blur lg:hidden">
            <button type="button" onclick="toggleSidebar(true)" class="rounded-lg p-2 text-gray-600 hover:bg-gray-100" aria-label="Buka menu" aria-controls="sidebar">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>
            <span class="font-extrabold tracking-wider text-emerald-700">KASIR DIGITAL</span>
        </header>

        <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            <div class="mb-6">
                <h2 class="text-2xl font-bold text-gray-900">Dashboard Penjual</h2>
                <p class="mt-1 text-sm text-gray-500">Halo, <strong class="text-gray-700"><?= htmlspecialchars($_SESSION['NamaLengkap']) ?></strong></p>
            </div>

            <?php if (isset($_SESSION['sukses'])): ?>
                <div class="mb-6 flex items-center justify-between rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800" role="alert">
                    <span><?= $_SESSION['sukses']; unset($_SESSION['sukses']); ?></span>
                    <button type="button" class="font-bold text-emerald-600 hover:text-emerald-800" onclick="this.parentElement.remove();">&times;</button>
                </div>
            <?php endif; ?>

            <!-- Ringkasan -->
            <div class="mb-8 grid grid-cols-1 gap-6 md:grid-cols-3">
                <div class="rounded-2xl bg-emerald-700 p-6 text-white shadow-sm transition hover:shadow-md">
                    <p class="mb-2 text-xs font-semibold uppercase tracking-wider text-emerald-100">Total Pendapatan</p>
                    <h3 class="text-2xl font-extrabold tracking-tight">Rp <?= number_format($ringkasan['omzet'], 0, ',', '.') ?></h3>
                </div>
                <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm transition hover:shadow-md">
                    <p class="mb-2 text-xs font-semibold uppercase tracking-wider text-gray-400">Pesanan Perlu Diproses</p>
                    <h3 class="text-2xl font-extrabold text-gray-900"><?= $ringkasan['pending'] ?></h3>
                </div>
                <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm transition hover:shadow-md">
                    <p class="mb-2 text-xs font-semibold uppercase tracking-wider text-gray-400">Produk Stok Menipis (&le; 5)</p>
                    <h3 class="text-2xl font-extrabold text-gray-900"><?= $ringkasan['stok_menipis'] ?></h3>
                </div>
            </div>

            <!-- Antrean Pesanan Masuk -->
            <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
                <div class="border-b border-gray-100 p-6">
                    <h3 class="text-lg font-bold text-gray-900">Antrean Pesanan Masuk</h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full whitespace-nowrap border-collapse text-left">
                        <thead>
                            <tr class="bg-gray-50 text-xs font-semibold uppercase tracking-wider text-gray-400">
                                <th class="px-6 py-3">ID Penjualan</th>
                                <th class="px-6 py-3">Tanggal</th>
                                <th class="px-6 py-3">Pembeli</th>
                                <th class="px-6 py-3">Nama Produk</th>
                                <th class="px-6 py-3">Jumlah</th>
                                <th class="px-6 py-3">Subtotal</th>
                                <th class="px-6 py-3">Diskon</th>
                                <th class="px-6 py-3">Total Bayar</th>
                                <th class="px-6 py-3">Bukti Bayar</th>
                                <th class="px-6 py-3">Status</th>
                                <th class="px-6 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm text-gray-600">
                            <?php if (empty($pesanan_masuk)): ?>
                                <tr>
                                    <td colspan="11" class="py-8 text-center text-gray-400">Belum ada pesanan masuk.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($pesanan_masuk as $row): ?>
                                <?php
                                    // Sesuaikan nama kolom dengan hasil query getPesananPenjual() di Backend/Transaksi.php
                                    $subtotal   = (float)($row['Subtotal'] ?? 0);
                                    $diskon     = (float)($row['Diskon'] ?? $row['NilaiDiskon'] ?? $row['PotonganHarga'] ?? $row['JumlahDiskon'] ?? 0);
                                    $kodeKupon  = $row['KodeKupon'] ?? $row['KuponKode'] ?? $row['NamaKupon'] ?? '';
                                    $totalBayar = isset($row['TotalBayar']) ? (float)$row['TotalBayar']
                                                : (isset($row['TotalSetelahDiskon']) ? (float)$row['TotalSetelahDiskon']
                                                : max(0, $subtotal - $diskon));
                                ?>
                                <tr class="transition hover:bg-gray-50/50">
                                    <td class="px-6 py-4 font-medium text-gray-900">#<?= $row['PenjualanID'] ?></td>
                                    <td class="px-6 py-4 text-gray-500"><?= $row['TanggalPenjualan'] ?></td>
                                    <td class="px-6 py-4">
                                        <span class="font-medium text-gray-800"><?= htmlspecialchars($row['NamaPembeli'] ?? 'Umum') ?></span>
                                        <span class="text-xs text-gray-400">(<?= htmlspecialchars($row['RolePembeli'] ?? '-') ?>)</span>
                                    </td>
                                    <td class="px-6 py-4 font-medium text-gray-900"><?= htmlspecialchars($row['NamaProduk']) ?></td>
                                    <td class="px-6 py-4"><?= $row['JumlahProduk'] ?></td>
                                    <td class="px-6 py-4 font-medium text-gray-900">Rp <?= number_format($row['Subtotal'], 0, ',', '.') ?></td>
                                    <td class="px-6 py-4">
                                        <?php if ($diskon > 0): ?>
                                            <span class="font-medium text-rose-600">- Rp <?= number_format($diskon, 0, ',', '.') ?></span>
                                            <?php if ($kodeKupon !== ''): ?>
                                                <span class="block text-xs text-gray-400"><?= htmlspecialchars($kodeKupon) ?></span>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="text-gray-400">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 font-bold text-emerald-700">Rp <?= number_format($totalBayar, 0, ',', '.') ?></td>

                                    <!-- Bukti Bayar QRIS -->
                                    <td class="px-6 py-4">
                                        <?php
                                            // Nama kolom disesuaikan dengan yang dipakai $trx->uploadBuktiPembayaran()
                                            $namaBukti = $row['BuktiPembayaran'] ?? $row['BuktiBayar'] ?? '';
                                        ?>
                                        <?php if (!empty($namaBukti)): ?>
                                            <?php $srcBukti = $urlFolderBukti . rawurlencode(basename($namaBukti)); ?>
                                            <button type="button"
                                                    class="btn-bukti inline-flex items-center gap-1.5 rounded-lg border border-emerald-200 px-3 py-1.5 text-xs font-medium text-emerald-700 transition hover:bg-emerald-50"
                                                    data-src="<?= htmlspecialchars($srcBukti, ENT_QUOTES, 'UTF-8') ?>"
                                                    data-id="<?= (int)$row['PenjualanID'] ?>"
                                                    data-total="<?= number_format($totalBayar, 0, ',', '.') ?>">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                                Lihat Bukti
                                            </button>
                                        <?php else: ?>
                                            <span class="text-xs text-gray-400">Belum upload</span>
                                        <?php endif; ?>
                                    </td>

                                    <td class="px-6 py-4">
                                        <?php 
                                            $status = strtolower($row['StatusPesanan']);
                                            $badgeClass = 'bg-gray-100 text-gray-700';
                                            if ($status == 'menunggu') $badgeClass = 'bg-amber-100 text-amber-800';
                                            elseif ($status == 'diproses') $badgeClass = 'bg-sky-100 text-sky-800';
                                            elseif ($status == 'selesai') $badgeClass = 'bg-emerald-100 text-emerald-800';
                                            elseif ($status == 'dibatalkan') $badgeClass = 'bg-rose-100 text-rose-800';
                                        ?>
                                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold <?= $badgeClass ?>">
                                            <?= strtoupper($row['StatusPesanan']) ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <?php if ($row['StatusPesanan'] == 'menunggu'): ?>
                                            <div class="inline-flex items-center gap-2">
                                                <a href="../../Penjual/proses_pesanan.php?id=<?= $row['PenjualanID'] ?>&status=diproses" class="rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-medium text-white shadow-sm transition hover:bg-emerald-700">Terima</a>
                                                <a href="../../Penjual/proses_pesanan.php?id=<?= $row['PenjualanID'] ?>&status=dibatalkan" class="rounded-lg border border-rose-200 px-3 py-1.5 text-xs font-medium text-rose-600 transition hover:bg-rose-50" onclick="return confirm('Tolak pesanan ini?')">Tolak</a>
                                            </div>
                                        <?php elseif ($row['StatusPesanan'] == 'diproses'): ?>
                                            <a href="../../Penjual/proses_pesanan.php?id=<?= $row['PenjualanID'] ?>&status=selesai" class="rounded-lg bg-indigo-600 px-3 py-1.5 text-xs font-medium text-white shadow-sm transition hover:bg-indigo-700">Selesai</a>
                                        <?php else: ?>
                                            <span class="text-gray-400">-</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- Modal Bukti Bayar -->
    <div id="modalBukti" class="fixed inset-0 z-50 hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="judulBukti">
        <div class="absolute inset-0 bg-black/50" onclick="tutupBukti()"></div>
        <div class="relative w-full max-w-md overflow-hidden rounded-2xl bg-white shadow-xl">
            <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
                <div>
                    <h3 id="judulBukti" class="font-bold text-gray-900">Bukti Pembayaran QRIS</h3>
                    <p class="mt-0.5 text-xs text-gray-500">Pesanan <span id="buktiId" class="font-medium"></span> · Rp <span id="buktiTotal"></span></p>
                </div>
                <button type="button" onclick="tutupBukti()" class="text-2xl leading-none text-gray-400 hover:text-gray-600" aria-label="Tutup">&times;</button>
            </div>
            <div class="flex max-h-[70vh] justify-center overflow-auto bg-gray-50 p-4">
                <img id="buktiImg" src="" alt="Bukti transfer QRIS" class="h-auto max-w-full rounded-lg border border-gray-200">
            </div>
            <div class="flex justify-end gap-2 border-t border-gray-100 px-5 py-3">
                <a id="buktiBuka" href="#" target="_blank" rel="noopener" class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-medium text-gray-700 transition hover:bg-gray-50">Buka di tab baru</a>
                <button type="button" onclick="tutupBukti()" class="rounded-lg bg-emerald-700 px-3 py-1.5 text-xs font-medium text-white transition hover:bg-emerald-800">Tutup</button>
            </div>
        </div>
    </div>

    <script>
        // Sidebar (HP)
        var sidebar = document.getElementById('sidebar'), overlay = document.getElementById('overlay');
        function toggleSidebar(buka) {
            sidebar.classList.toggle('-translate-x-full', !buka);
            overlay.classList.toggle('hidden', !buka);
            document.body.classList.toggle('overflow-hidden', buka);
        }

        // Modal bukti bayar
        var modalBukti = document.getElementById('modalBukti');
        function tutupBukti() {
            modalBukti.classList.add('hidden');
            modalBukti.classList.remove('flex');
            document.getElementById('buktiImg').src = '';
        }
        document.querySelectorAll('.btn-bukti').forEach(function (btn) {
            btn.addEventListener('click', function () {
                document.getElementById('buktiImg').src = btn.dataset.src;
                document.getElementById('buktiBuka').href = btn.dataset.src;
                document.getElementById('buktiId').textContent = '#' + btn.dataset.id;
                document.getElementById('buktiTotal').textContent = btn.dataset.total;
                modalBukti.classList.remove('hidden');
                modalBukti.classList.add('flex');
            });
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') { tutupBukti(); toggleSidebar(false); }
        });
    </script>

</body>
</html>
