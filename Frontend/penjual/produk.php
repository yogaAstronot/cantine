<?php
require_once '../../Backend/Produk.php';
session_start();

if (!isset($_SESSION['Role']) || $_SESSION['Role'] != 'penjual') {
    header("Location: ../../index.php");
    exit;
}

$produkObj     = new Produk();
$filter_kat    = $_GET['KategoriID'] ?? '';
$kategori_list = $produkObj->getKategoriPenjual($_SESSION['UserID']);
$produk_list   = $produkObj->getProduk($filter_kat, $_SESSION['UserID']);

// Token CSRF dan pesan hasil untuk form kategori
$_SESSION['csrf'] = $_SESSION['csrf'] ?? bin2hex(random_bytes(16));
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

// Class input dipakai ulang supaya form lebih ringkas
$in = 'w-full px-3 py-2 text-sm border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 text-gray-700';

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
    <title>Produk Saya - Kasir Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 min-h-screen font-sans text-gray-700">
    <div id="overlay" class="fixed inset-0 z-30 hidden bg-black/40 lg:hidden" onclick="toggleSidebar(false)"></div>

    <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col bg-emerald-800 text-white shadow-xl transition-transform duration-300 lg:translate-x-0" aria-label="Menu utama">
        <div class="flex h-16 shrink-0 items-center justify-between border-b border-white/10 px-5">
            <span class="text-base font-extrabold tracking-wider text-white">KASIR DIGITAL</span>
            <button type="button" class="rounded-lg p-1.5 text-emerald-100 hover:bg-white/10 lg:hidden" onclick="toggleSidebar(false)" aria-label="Tutup menu">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <nav class="flex-1 space-y-1 overflow-y-auto p-3 text-sm font-medium">
            <p class="px-3 pb-1 pt-2 text-[11px] font-semibold uppercase tracking-wider text-emerald-200/70">Menu</p>
            <?php foreach ($menu as [$file, $label, $ikon]): ?>
                <?php $aktif = ($halamanAktif === $file); ?>
                <a href="<?= $file ?>" <?= $aktif ? 'aria-current="page"' : '' ?>
                    class="flex items-center gap-3 rounded-xl px-3 py-2.5 transition <?= $aktif ? 'bg-white text-emerald-800 shadow-sm' : 'text-emerald-50/90 hover:bg-white/10 hover:text-white' ?>">
                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        <path d="<?= $ikon ?>" />
                    </svg>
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
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                Logout
            </a>
        </div>
    </aside>

    <div class="lg:pl-64">
        <header class="sticky top-0 z-20 flex h-14 items-center gap-3 border-b border-gray-100 bg-white/90 px-4 backdrop-blur lg:hidden">
            <button type="button" onclick="toggleSidebar(true)" class="rounded-lg p-2 text-gray-600 hover:bg-gray-100" aria-label="Buka menu" aria-controls="sidebar">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16" />
                </svg>
            </button>
            <span class="font-extrabold tracking-wider text-emerald-700">KASIR DIGITAL</span>
        </header>

        <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

            <div class="mb-6">
                <h2 class="text-2xl font-bold text-gray-900">Kelola Produk Saya</h2>
                <p class="text-sm text-gray-500 mt-1">Atur kategori, tambah produk baru, dan pantau daftar stok barang daganganmu.</p>
            </div>

            <!-- Kelola Kategori -->
            <div class="bg-white border border-gray-100 shadow-sm rounded-2xl p-6 mb-8">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Kategori Produk</h3>

                <?php if ($flash && $flash['pesan'] !== ''): ?>
                    <div class="mb-4 rounded-lg px-4 py-2 text-sm <?= $flash['tipe'] === 'ok' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' ?>">
                        <?= htmlspecialchars($flash['pesan']) ?>
                    </div>
                <?php endif; ?>

                <form action="../../Penjual/proses_kategori.php" method="POST" class="flex flex-col sm:flex-row gap-3 mb-4">
                    <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
                    <input type="hidden" name="aksi" value="tambah">
                    <input type="text" name="NamaKategori" maxlength="100" placeholder="Nama kategori baru" required class="<?= $in ?>">
                    <button type="submit" class="py-2 px-4 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-lg transition shadow-sm whitespace-nowrap">Tambah Kategori</button>
                </form>
            </div>

            <!-- Form Tambah Produk Baru -->
            <div class="bg-white border border-gray-100 shadow-sm rounded-2xl p-6 mb-8">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Tambah Produk Baru</h3>
                <form action="../../Penjual/proses_produk.php" method="POST" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-4 items-center">
                    <select name="KategoriID" required class="<?= $in ?> bg-white">
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach ($kategori_list as $k): ?>
                            <option value="<?= (int)$k['KategoriID'] ?>"><?= htmlspecialchars($k['NamaKategori']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <input type="text" name="NamaProduk" placeholder="Nama Produk" required class="<?= $in ?>">
                    <input type="number" name="Harga" placeholder="Harga (Rp)" required class="<?= $in ?>">
                    <input type="number" name="Stok" placeholder="Jumlah Stok" required class="<?= $in ?>">
                    <button type="submit" name="tambah" class="w-full py-2 px-4 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-lg transition shadow-sm">Tambah Produk</button>
                </form>
            </div>

            <!-- Daftar Produk Saya -->
            <div class="bg-white border border-gray-100 shadow-sm rounded-2xl overflow-hidden">
                <div class="p-6 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <h3 class="text-lg font-bold text-gray-900">Daftar Produk Saya</h3>
                    <form method="GET" class="flex items-center gap-2">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Filter:</label>
                        <select name="KategoriID" onchange="this.form.submit()" class="px-3 py-1.5 text-xs border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white text-gray-700 font-medium">
                            <option value="">Semua Kategori</option>
                            <?php foreach ($kategori_list as $k): ?>
                                <option value="<?= (int)$k['KategoriID'] ?>" <?= ($filter_kat == $k['KategoriID']) ? 'selected' : '' ?>><?= htmlspecialchars($k['NamaKategori']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </form>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse whitespace-nowrap">
                        <thead>
                            <tr class="bg-gray-50 text-gray-400 text-xs font-semibold uppercase tracking-wider">
                                <th class="py-3 px-6">ID Produk</th>
                                <th class="py-3 px-6">Kategori</th>
                                <th class="py-3 px-6">Nama Produk</th>
                                <th class="py-3 px-6">Harga</th>
                                <th class="py-3 px-6">Stok</th>
                                <th class="py-3 px-6 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm text-gray-600">
                            <?php if (empty($produk_list)): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-8 text-gray-400">Belum ada produk terdaftar.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($produk_list as $p): ?>
                                    <tr class="hover:bg-gray-50/50 transition">
                                        <td class="py-4 px-6 font-medium text-gray-900">#<?= $p['ProdukID'] ?></td>
                                        <td class="py-4 px-6">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">
                                                <?= htmlspecialchars($p['NamaKategori'] ?? 'Umum') ?>
                                            </span>
                                        </td>
                                        <td class="py-4 px-6 font-semibold text-gray-900"><?= htmlspecialchars($p['NamaProduk']) ?></td>
                                        <td class="py-4 px-6 font-medium text-gray-900">Rp <?= number_format($p['Harga'], 0, ',', '.') ?></td>
                                        <td class="py-4 px-6">
                                            <span class="<?= $p['Stok'] <= 5 ? 'text-rose-600 font-bold' : 'text-gray-700' ?>">
                                                <?= $p['Stok'] ?>
                                            </span>
                                        </td>
                                        <td class="py-4 px-6 text-center">
                                            <a href="../../Penjual/proses_produk.php?hapus=<?= $p['ProdukID'] ?>" class="px-3 py-1.5 border border-rose-200 text-rose-600 hover:bg-rose-50 text-xs font-medium rounded-lg transition inline-block" onclick="return confirm('Hapus produk ini?')">Hapus</a>
                                            <button type="button" onclick='ubah(<?= htmlspecialchars(json_encode($p), ENT_QUOTES) ?>)' class="px-3 py-1.5 border border-emerald-200 text-emerald-600 hover:bg-emerald-50 text-xs font-medium rounded-lg transition inline-block">Ubah</button>
                                            <dialog id="dlg" class="m-auto w-full max-w-xl rounded-2xl p-8 backdrop:bg-black/40">
                                                <h3 class="text-xl font-bold text-gray-900 mb-5">Ubah Produk</h3>
                                                <form action="../../Penjual/proses_edit_produk.php" method="POST" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                                    <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
                                                    <input type="hidden" name="ProdukID" id="e_id">

                                                    <div class="sm:col-span-2">
                                                        <label class="block text-xs font-semibold text-gray-500 mb-1">Nama Produk</label>
                                                        <input type="text" name="NamaProduk" id="e_nama" required class="<?= $in ?>">
                                                    </div>
                                                    <div class="sm:col-span-2">
                                                        <label class="block text-xs font-semibold text-gray-500 mb-1">Kategori</label>
                                                        <select name="KategoriID" id="e_kat" class="<?= $in ?> bg-white">
                                                            <?php foreach ($kategori_list as $k): ?>
                                                                <option value="<?= (int)$k['KategoriID'] ?>"><?= htmlspecialchars($k['NamaKategori']) ?></option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-semibold text-gray-500 mb-1">Harga (Rp)</label>
                                                        <input type="number" name="Harga" id="e_harga" step="any" min="0" required class="<?= $in ?>">
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-semibold text-gray-500 mb-1">Stok</label>
                                                        <input type="number" name="Stok" id="e_stok" min="0" required class="<?= $in ?>">
                                                    </div>

                                                    <div class="sm:col-span-2 flex justify-end gap-2 pt-2">
                                                        <button type="button" onclick="this.closest('dialog').close()" class="px-4 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-lg">Batal</button> <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-lg">Simpan</button>
                                                    </div>
                                                </form>
                                            </dialog>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>

    <script>
        function ubah(data) {
            document.getElementById('e_id').value = data.ProdukID;
            document.getElementById('e_kat').value = data.KategoriID ?? '';
            document.getElementById('e_nama').value = data.NamaProduk;
            document.getElementById('e_harga').value = data.Harga;
            document.getElementById('e_stok').value = data.Stok;
            document.getElementById('dlg').showModal();
        }
    </script>

    <script>
        var sidebar = document.getElementById('sidebar'),
            overlay = document.getElementById('overlay');

        function toggleSidebar(buka) {
            sidebar.classList.toggle('-translate-x-full', !buka);
            overlay.classList.toggle('hidden', !buka);
            document.body.classList.toggle('overflow-hidden', buka);
        }
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') toggleSidebar(false);
        });
    </script>
</body>

</html>