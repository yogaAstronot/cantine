<?php
session_start();

if (!isset($_SESSION['Role']) || $_SESSION['Role'] != 'penjual') {
    header("Location: ../../../index.php");
    exit;
}

// Menu sidebar: [link, label, path ikon]
$halamanAktif = basename($_SERVER['PHP_SELF']);
$menu = [
    ['../dashboard.php', 'Dashboard',     'M3 12l9-9 9 9M5 10v10a1 1 0 001 1h3v-6h6v6h3a1 1 0 001-1V10'],
    ['../produk.php',    'Produk Saya',   'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
    ['../kupon.php',     'Kupon Diskon',  'M7 7h.01M7 3h5a2 2 0 011.41.59l7 7a2 2 0 010 2.82l-5 5a2 2 0 01-2.82 0l-7-7A2 2 0 013 10V5a2 2 0 012-2z'],
    ['../pesanan.php',   'Pesanan Masuk', 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4'],
    ['../profil.php',    'Qris Code',     'M4 4h6v6H4V4zm10 0h6v6h-6V4zM4 14h6v6H4v-6zm10 0h2v2h-2v-2zm4 0h2v6h-6v-2h4v-4zm-4 4h2v2h-2v-2z'],
    ['scan.php',         'Scan Produk',   'M3 7V5a2 2 0 012-2h2M17 3h2a2 2 0 012 2v2M21 17v2a2 2 0 01-2 2h-2M7 21H5a2 2 0 01-2-2v-2M7 12h10'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scan Produk - Kasir Digital</title>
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
    <?php foreach ($menu as [$link, $label, $ikon]): ?>
        <?php
        $aktif = ($halamanAktif === basename($link));
        $kelas = 'flex items-center gap-3 rounded-xl px-3 py-2.5 transition ' . ($aktif
            ? 'bg-white text-emerald-800 shadow-sm'
            : 'text-emerald-50/90 hover:bg-white/10 hover:text-white');
        ?>
        <a href="<?= htmlspecialchars($link) ?>" class="<?= $kelas ?>">
            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="<?= $ikon ?>"/></svg>
            <span class="flex-1"><?= htmlspecialchars($label) ?></span>
        </a>
    <?php endforeach; ?>
</nav>

    <div class="shrink-0 border-t border-white/10 p-3">
        <div class="flex items-center gap-3 rounded-xl bg-white/10 p-3">
            <div class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-white font-bold text-emerald-800">
                <?= htmlspecialchars(strtoupper(mb_substr($_SESSION['NamaLengkap'] ?? 'P', 0, 1))) ?>
            </div>
            <div class="min-w-0">
                <p class="truncate text-sm font-semibold text-white"><?= htmlspecialchars($_SESSION['NamaLengkap'] ?? '') ?></p>
                <span class="rounded-full bg-emerald-600 px-2 py-0.5 text-[10px] font-semibold text-white">PENJUAL</span>
            </div>
        </div>
        <a href="../../../auth/logout.php" class="mt-2 flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-rose-200 transition hover:bg-rose-500/20 hover:text-white">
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

    <main class="mx-auto max-w-md px-4 py-8">
        <h2 class="text-2xl font-bold text-gray-900">Scan Produk</h2>
        <p class="mt-1 mb-4 text-sm"><a href="daftar_produk.php" class="text-emerald-700 hover:underline">Lihat Daftar Produk</a></p>

        <div id="reader" class="w-full overflow-hidden rounded-xl bg-white"></div>

        <p class="mt-5 mb-2 text-sm text-gray-500">Atau ketik kode manual:</p>
        <div class="flex gap-2">
            <input id="manual" placeholder="contoh: 1AB12" class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500">
            <button id="cari" type="button" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-lg transition">Cari</button>
        </div>

        <div id="hasil" class="mt-4 min-h-[50px] rounded-xl border border-gray-200 bg-white p-4 text-sm">Arahkan kamera ke barcode...</div>
    </main>
</div>

<script src="https://unpkg.com/html5-qrcode"></script>
<script>
    var sidebar = document.getElementById('sidebar'), overlay = document.getElementById('overlay');
    function toggleSidebar(buka) {
        sidebar.classList.toggle('-translate-x-full', !buka);
        overlay.classList.toggle('hidden', !buka);
        document.body.classList.toggle('overflow-hidden', buka);
    }

    const hasil = document.getElementById('hasil');
    let sibuk = false;

    function pesan(teks, error) {
        hasil.classList.toggle('text-rose-600', error);
        hasil.textContent = teks;
    }

    function tampil(p) {
        hasil.classList.remove('text-rose-600');
        hasil.replaceChildren();
        [
            ['Nama', p.NamaProduk],
            ['Kategori', p.NamaKategori ?? '-'],
            ['Harga', 'Rp ' + Number(p.Harga).toLocaleString('id-ID')],
            ['Stok', p.Stok],
            ['Penjual', p.Penjual ?? '-']
        ].forEach(([k, v]) => {
            const d = document.createElement('div');
            const b = document.createElement('b');
            b.textContent = k + ': ';
            d.append(b, document.createTextNode(String(v)));
            hasil.appendChild(d);
        });
    }

    async function cariKode(kode) {
        try {
            const res = await fetch('api.php?kode=' + encodeURIComponent(kode));
            const data = await res.json();
            if (res.ok) tampil(data); else pesan(data.error, true);
        } catch (e) {
            pesan('Gagal menghubungi server', true);
        }
    }

    const scanner = new Html5Qrcode("reader", {
        formatsToSupport: [Html5QrcodeSupportedFormats.CODE_128],
        useBarCodeDetectorIfSupported: true
    });

    scanner.start(
        { facingMode: "environment" },
        { fps: 10, qrbox: { width: 280, height: 120 } },
        async (kode) => {
            if (sibuk) return;
            sibuk = true;
            await cariKode(kode);
            setTimeout(() => sibuk = false, 2000);
        }
    ).catch(err => pesan('Kamera tidak bisa dibuka (butuh HTTPS atau localhost, dan izin kamera): ' + err, true));

    document.getElementById('cari').onclick = () => {
        const k = document.getElementById('manual').value.trim();
        if (k) cariKode(k);
    };
</script>
</body>
</html>