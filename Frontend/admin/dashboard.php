<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['Role']) || $_SESSION['Role'] != 'admin') {
    header("Location: ../../index.php");
    exit;
}

$namaLengkap = htmlspecialchars($_SESSION['NamaLengkap'] ?? 'Administrator Kantin', ENT_QUOTES, 'UTF-8');

$urlDashboard = 'dashboard.php';
$urlLogout    = '../../auth/logout.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Administrator · KASIR DIGITAL</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'] },
                    colors: {
                        canvas: '#F8FAFC',
                        line: '#E2E8F0',
                        ink: '#0F172A',
                        accent: { DEFAULT: '#059669', dark: '#047857', soft: '#ECFDF5' }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-canvas text-ink font-sans antialiased">

<!-- Overlay mobile -->
<div id="overlay" class="fixed inset-0 z-30 hidden bg-ink/40 lg:hidden" onclick="toggleSidebar()"></div>

<!-- Sidebar -->
<aside id="sidebar"
       class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col border-r border-line bg-white transition-transform duration-200 lg:translate-x-0">
    <div class="flex h-16 items-center gap-2.5 border-b border-line px-5">
        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-accent text-white">
            <svg class="h-4.5 w-4.5" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="4" y="2" width="16" height="20" rx="2"/><line x1="8" y1="6" x2="16" y2="6"/><line x1="8" y1="10" x2="8" y2="10.01"/><line x1="12" y1="10" x2="12" y2="10.01"/><line x1="16" y1="10" x2="16" y2="10.01"/><line x1="8" y1="14" x2="8" y2="14.01"/><line x1="12" y1="14" x2="12" y2="14.01"/><line x1="16" y1="14" x2="16" y2="14.01"/><line x1="8" y1="18" x2="16" y2="18"/>
            </svg>
        </span>
        <span class="text-[15px] font-bold tracking-tight">KASIR DIGITAL</span>
    </div>

    <nav class="flex-1 space-y-1 p-3" aria-label="Navigasi utama">
        <p class="px-3 pb-1 pt-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Menu</p>

        <a href="<?= $urlDashboard ?>" aria-current="page"
           class="flex items-center gap-3 rounded-lg bg-accent-soft px-3 py-2 text-sm font-medium text-accent">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/>
            </svg>
            Dashboard
        </a>

        <a href="registrasi.php"
           class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-slate-600 transition-colors hover:bg-slate-100 hover:text-ink">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/>
            </svg>
            Buat Akun
        </a>

        <a href="laporan.php"
           class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-slate-600 transition-colors hover:bg-slate-100 hover:text-ink">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="16" y2="17"/>
            </svg>
            Semua Transaksi
        </a>
    </nav>
</aside>

<!-- Area utama -->
<div class="lg:pl-64">

    <!-- Topbar -->
    <header class="sticky top-0 z-20 flex h-16 items-center justify-between border-b border-line bg-white/95 px-4 sm:px-6">
        <button type="button" onclick="toggleSidebar()"
                class="-ml-1 rounded-lg p-2 text-slate-600 hover:bg-slate-100 lg:hidden"
                aria-label="Buka menu">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="4" y1="6" x2="20" y2="6"/><line x1="4" y1="12" x2="20" y2="12"/><line x1="4" y1="18" x2="20" y2="18"/>
            </svg>
        </button>

        <div class="hidden text-sm text-slate-500 lg:block">Admin <span class="mx-1 text-slate-300">/</span> <span class="font-medium text-ink">Dashboard</span></div>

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
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>
                </svg>
                <span class="hidden sm:inline">Logout</span>
            </a>
        </div>
    </header>

    <!-- Konten -->
    <main class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:py-10">
        <div class="mb-8">
            <h1 class="text-2xl font-bold tracking-tight sm:text-[28px]">Dashboard Administrator</h1>
            <p class="mt-1 text-sm text-slate-500">Halo, <strong class="font-semibold text-ink"><?= $namaLengkap ?></strong>.</p>
        </div>

        <section aria-labelledby="aksi-cepat">
            <h2 id="aksi-cepat" class="mb-3 text-xs font-semibold uppercase tracking-wider text-slate-400">Aksi Cepat</h2>

            <div class="grid gap-4 sm:grid-cols-2">
                <a href="registrasi.php"
                   class="group flex items-start gap-4 rounded-xl border border-line bg-white p-5 transition hover:border-accent hover:shadow-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-accent-soft text-accent transition-colors group-hover:bg-accent group-hover:text-white">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/>
                        </svg>
                    </span>
                    <span class="min-w-0 flex-1">
                        <span class="block text-[15px] font-semibold">Buat Akun Penjual / User</span>
                        <span class="mt-0.5 block text-sm text-slate-500">Daftarkan akun baru untuk penjual atau pengguna kantin.</span>
                    </span>
                    <svg class="mt-1 shrink-0 text-slate-300 transition group-hover:translate-x-0.5 group-hover:text-accent" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>
                    </svg>
                </a>

                <a href="laporan.php"
                   class="group flex items-start gap-4 rounded-xl border border-line bg-white p-5 transition hover:border-accent hover:shadow-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-accent-soft text-accent transition-colors group-hover:bg-accent group-hover:text-white">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><polyline points="3 3 3 8 8 8"/><polyline points="12 7 12 12 15 14"/>
                        </svg>
                    </span>
                    <span class="min-w-0 flex-1">
                        <span class="block text-[15px] font-semibold">Cek Semua Transaksi</span>
                        <span class="mt-0.5 block text-sm text-slate-500">Lihat riwayat dan laporan seluruh transaksi kantin.</span>
                    </span>
                    <svg class="mt-1 shrink-0 text-slate-300 transition group-hover:translate-x-0.5 group-hover:text-accent" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>
                    </svg>
                </a>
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