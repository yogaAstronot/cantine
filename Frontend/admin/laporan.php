<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Proteksi halaman: hanya admin
if (!isset($_SESSION['Role']) || $_SESSION['Role'] != 'admin') {
    header("Location: ../../.php");
    exit;
}

require_once '../../Backend/Transaksi.php';

$trx = new Transaksi();
$semua_transaksi = $trx->getSemuaTransaksiAdmin() ?? [];

$namaLengkap = htmlspecialchars($_SESSION['NamaLengkap'] ?? 'Administrator Kantin', ENT_QUOTES, 'UTF-8');

// Ringkasan (dihitung dari seluruh baris yang ditampilkan di tabel)
$jumlahTransaksi = count($semua_transaksi);
$totalPenjualan  = 0;
$totalPotongan   = 0;
foreach ($semua_transaksi as $r) {
    $totalPenjualan += (float) ($r['TotalHarga'] ?? 0);
    $totalPotongan  += (float) ($r['PotonganHarga'] ?? 0);
}

function e($v)
{
    return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
}
function rupiah($n)
{
    return 'Rp ' . number_format((float) $n, 0, ',', '.');
}
// Warna badge status (nilai status di luar daftar ini tampil abu-abu)
function badgeStatus($status)
{
    $s = strtolower((string) $status);
    if (preg_match('/selesai|lunas|sukses|berhasil|diambil/', $s)) return 'bg-emerald-50 text-emerald-700 ring-emerald-600/20';
    if (preg_match('/batal|tolak|gagal/', $s))                      return 'bg-red-50 text-red-700 ring-red-600/20';
    if (preg_match('/pending|menunggu|proses|dimasak|siap/', $s))   return 'bg-amber-50 text-amber-700 ring-amber-600/20';
    return 'bg-slate-100 text-slate-600 ring-slate-500/20';
}

$urlDashboard = 'dashboard.php';
$urlLogout    = '../../auth/logout.php';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Transaksi · KASIR DIGITAL</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif']
                    },
                    colors: {
                        canvas: '#F8FAFC',
                        line: '#E2E8F0',
                        ink: '#0F172A',
                        accent: {
                            DEFAULT: '#059669',
                            dark: '#047857',
                            soft: '#ECFDF5'
                        }
                    }
                }
            }
        }
    </script>
    <style>
        @media print {
            @page {
                size: A4 landscape;
                margin: 12mm;
            }

            body {
                background: #fff !important;
            }
        }
    </style>
</head>

<body class="bg-canvas text-ink font-sans antialiased">

    <!-- Overlay mobile -->
    <div id="overlay" class="fixed inset-0 z-30 hidden bg-ink/40 lg:hidden print:hidden" onclick="toggleSidebar()"></div>

    <!-- Sidebar -->
    <aside id="sidebar"
        class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col border-r border-line bg-white transition-transform duration-200 lg:translate-x-0 print:hidden">
        <div class="flex h-16 items-center gap-2.5 border-b border-line px-5">
            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-accent text-white">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="4" y="2" width="16" height="20" rx="2" />
                    <line x1="8" y1="6" x2="16" y2="6" />
                    <line x1="8" y1="10" x2="8" y2="10.01" />
                    <line x1="12" y1="10" x2="12" y2="10.01" />
                    <line x1="16" y1="10" x2="16" y2="10.01" />
                    <line x1="8" y1="14" x2="8" y2="14.01" />
                    <line x1="12" y1="14" x2="12" y2="14.01" />
                    <line x1="16" y1="14" x2="16" y2="14.01" />
                    <line x1="8" y1="18" x2="16" y2="18" />
                </svg>
            </span>
            <span class="text-[15px] font-bold tracking-tight">KASIR DIGITAL</span>
        </div>

        <nav class="flex-1 space-y-1 p-3" aria-label="Navigasi utama">
            <p class="px-3 pb-1 pt-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Menu</p>

            <a href="<?= $urlDashboard ?>"
                class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-slate-600 transition-colors hover:bg-slate-100 hover:text-ink">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="3" width="7" height="9" rx="1" />
                    <rect x="14" y="3" width="7" height="5" rx="1" />
                    <rect x="14" y="12" width="7" height="9" rx="1" />
                    <rect x="3" y="16" width="7" height="5" rx="1" />
                </svg>
                Dashboard
            </a>

            <a href="registrasi.php"
                class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-slate-600 transition-colors hover:bg-slate-100 hover:text-ink">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                    <circle cx="9" cy="7" r="4" />
                    <line x1="19" y1="8" x2="19" y2="14" />
                    <line x1="22" y1="11" x2="16" y2="11" />
                </svg>
                Buat Akun
            </a>

            <a href="laporan.php" aria-current="page"
                class="flex items-center gap-3 rounded-lg bg-accent-soft px-3 py-2 text-sm font-medium text-accent">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                    <polyline points="14 2 14 8 20 8" />
                    <line x1="8" y1="13" x2="16" y2="13" />
                    <line x1="8" y1="17" x2="16" y2="17" />
                </svg>
                Semua Transaksi
            </a>
        </nav>
    </aside>

    <!-- Area utama -->
    <div class="lg:pl-64 print:pl-0">

        <!-- Topbar -->
        <header class="sticky top-0 z-20 flex h-16 items-center justify-between border-b border-line bg-white/95 px-4 sm:px-6 print:hidden">
            <button type="button" onclick="toggleSidebar()"
                class="-ml-1 rounded-lg p-2 text-slate-600 hover:bg-slate-100 lg:hidden"
                aria-label="Buka menu">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="4" y1="6" x2="20" y2="6" />
                    <line x1="4" y1="12" x2="20" y2="12" />
                    <line x1="4" y1="18" x2="20" y2="18" />
                </svg>
            </button>

            <div class="hidden text-sm text-slate-500 lg:block">Admin <span class="mx-1 text-slate-300">/</span> <span class="font-medium text-ink">Semua Transaksi</span></div>

            <div class="flex items-center gap-2 sm:gap-3">
                <div class="flex items-center gap-2.5">
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-slate-100 text-xs font-semibold text-slate-600"
                        aria-hidden="true"><?= strtoupper(substr(strip_tags($namaLengkap), 0, 1)) ?></span>
                    <div class="hidden leading-tight sm:block">
                        <p class="text-sm font-medium"><?= $namaLengkap ?></p>
                    </div>
                    <span class="rounded-md bg-accent-soft px-2 py-0.5 text-[11px] font-semibold tracking-wide text-accent">ADMIN</span>
                </div>

                <span class="h-6 w-px bg-line" aria-hidden="true"></span>

                <a href="<?= $urlLogout ?>"
                    class="group flex items-center gap-1.5 rounded-lg px-2.5 py-1.5 text-sm font-medium text-slate-600 transition-colors hover:bg-red-50 hover:text-red-600">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                        <polyline points="16 17 21 12 16 7" />
                        <line x1="21" y1="12" x2="9" y2="12" />
                    </svg>
                    <span class="hidden sm:inline">Logout</span>
                </a>
            </div>
        </header>

        <!-- Konten -->
        <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:py-10 print:max-w-none print:p-0">

            <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h1 class="text-2xl font-bold tracking-tight sm:text-[28px]">Monitoring Semua Transaksi</h1>
                    <p class="mt-1 text-sm text-slate-500">Laporan penjualan seluruh penjual di kantin.
                        <span class="hidden print:inline">Dicetak: <?= date('d/m/Y H:i') ?></span>
                    </p>
                </div>
                <button type="button" onclick="window.print()"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-accent px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-accent-dark focus:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 print:hidden">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polyline points="6 9 6 2 18 2 18 9" />
                        <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                        <rect x="6" y="14" width="12" height="8" />
                    </svg>
                    Cetak Laporan
                </button>
            </div>

            <!-- Ringkasan -->
            <section aria-label="Ringkasan" class="mb-6 grid gap-4 sm:grid-cols-3">
                <div class="rounded-xl border border-line bg-white p-5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Jumlah Transaksi</p>
                    <p class="mt-2 text-2xl font-bold tracking-tight"><?= number_format($jumlahTransaksi, 0, ',', '.') ?></p>
                </div>
                <div class="rounded-xl border border-line bg-white p-5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Penjualan</p>
                    <p class="mt-2 text-2xl font-bold tracking-tight text-accent"><?= rupiah($totalPenjualan) ?></p>
                </div>
                <div class="rounded-xl border border-line bg-white p-5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Potongan</p>
                    <p class="mt-2 text-2xl font-bold tracking-tight"><?= rupiah($totalPotongan) ?></p>
                </div>
            </section>

            <!-- Tabel -->
            <section class="overflow-hidden rounded-xl border border-line bg-white">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm">
                        <thead class="border-b border-line bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th scope="col" class="whitespace-nowrap px-4 py-3">ID</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-3">Tanggal</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-3">Pembeli</th>
                                <th scope="col" class="px-4 py-3">Rincian Barang &amp; Penjual</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-3">Status</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-3">Kupon</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-3 text-right">Potongan</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-3 text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            <?php foreach ($semua_transaksi as $row): ?>
                                <tr class="align-top transition-colors hover:bg-slate-50 print:break-inside-avoid">
                                    <td class="whitespace-nowrap px-4 py-3 font-medium">#<?= e($row['PenjualanID']) ?></td>
                                    <td class="whitespace-nowrap px-4 py-3 text-slate-600"><?= e($row['TanggalPenjualan']) ?></td>
                                    <td class="px-4 py-3">
                                        <?= e($row['NamaPembeli'] ?? $row['NamaPelanggan'] ?? 'Umum') ?>
                                        <span class="ml-1 text-xs text-slate-400">(<?= e($row['RolePembeli'] ?? '-') ?>)</span>
                                    </td>
                                    <td class="min-w-[14rem] px-4 py-3 text-slate-600"><?= e($row['RincianBarang']) ?></td>
                                    <td class="whitespace-nowrap px-4 py-3">
                                        <span class="inline-flex items-center rounded-md px-2 py-0.5 text-[11px] font-semibold tracking-wide ring-1 ring-inset <?= badgeStatus($row['StatusPesanan']) ?>">
                                            <?= e(strtoupper((string) $row['StatusPesanan'])) ?>
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3 text-slate-600"><?= e($row['KodeKupon'] ?? '-') ?></td>
                                    <td class="whitespace-nowrap px-4 py-3 text-right tabular-nums text-slate-600"><?= rupiah($row['PotonganHarga']) ?></td>
                                    <td class="whitespace-nowrap px-4 py-3 text-right font-semibold tabular-nums"><?= rupiah($row['TotalHarga']) ?></td>
                                </tr>
                            <?php endforeach; ?>

                            <?php if ($jumlahTransaksi === 0): ?>
                                <tr>
                                    <td colspan="8" class="px-4 py-14 text-center text-sm text-slate-500">Belum ada transaksi.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('-translate-x-full');
            document.getElementById('overlay').classList.toggle('hidden');
        }
    </script>
</body>

</html>