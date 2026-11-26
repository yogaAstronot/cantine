<?php
require_once '../layout/header.php';
require_once '../../Backend/Transaksi.php';
if (!in_array($_SESSION['Role'], ['guru', 'siswa'])) { header("Location: ../../index.php"); exit; }

$trx             = new Transaksi();
$riwayat_belanja = $trx->getRiwayatPembeli($_SESSION['UserID']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="Assets/css/output.css">
</head>
<body>
    <div class="mx-auto max-w-4xl px-4 pb-10 pt-6">

    <h1 class="text-3xl font-bold tracking-tight">Riwayat Belanja</h1>
    <p class="mb-5 mt-0.5 text-slate-500">Semua pesanan yang pernah kamu buat.</p>

    <?php if (isset($_SESSION['sukses'])): ?>
        <p class="mb-4 rounded-lg bg-emerald-100 px-4 py-3 font-semibold text-emerald-800">
            <?= htmlspecialchars($_SESSION['sukses']); unset($_SESSION['sukses']); ?>
        </p>
    <?php endif; ?>

    <?php if (empty($riwayat_belanja)): ?>
        <div class="rounded-xl border border-slate-200 bg-white px-4 py-12 text-center text-slate-500">
            <b class="block text-slate-900">Belum ada pesanan.</b>
            <a href="katalog.php" class="mt-1 inline-block font-semibold text-acc hover:underline">Mulai belanja</a>
        </div>
    <?php endif; ?>

    <div class="space-y-3">
        <?php foreach ($riwayat_belanja as $r): ?>
            <div class="gap-4 rounded-xl bg-[url('../../Assets/image/bgfood4.jpg')] bg-cover bg-center bg-no-repeat p-4 sm:flex sm:items-center sm:justify-between">

                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <b>#<?= (int)$r['PenjualanID'] ?></b>
                        <span class="text-sm text-slate-500"><?= date('d/m/Y', strtotime($r['TanggalPenjualan'])) ?></span>
                        <span class=" <?= $warna_pesanan[$r['StatusPesanan']] ?? '' ?> font-bold">
                            <?= ucfirst($r['StatusPesanan']) ?>
                        </span>
                        <span class=" <?= $warna_bayar[$r['StatusPembayaran']] ?? '' ?>">
                            <?= strtoupper($r['MetodePembayaran']) ?>: <?= ucfirst(str_replace('_', ' ', $r['StatusPembayaran'])) ?>
                        </span>
                    </div>

                    <p class="mt-2 text-sm text-slate-600">
                        Kelas: <?= htmlspecialchars($r['NamaKelas'] ?? 'Umum / Guru') ?>
                    </p>

                    <?php if (!empty($r['CatatanPembeli'])): ?>
                        <p class="text-sm text-slate-600">Catatan: <?= htmlspecialchars($r['CatatanPembeli']) ?></p>
                    <?php endif; ?>

                    <?php if (!empty($r['KodeKupon'])): ?>
                        <p class="text-sm text-slate-600">
                            Kupon <b><?= htmlspecialchars($r['KodeKupon']) ?></b>,
                            hemat Rp <?= number_format($r['PotonganHarga'], 0, ',', '.') ?>
                        </p>
                    <?php endif; ?>
                </div>

                <div class="mt-3 flex items-center justify-between gap-4 sm:mt-0 sm:flex-col sm:items-end">
                    <div class="text-lg font-extrabold">Rp <?= number_format($r['TotalHarga'], 0, ',', '.') ?></div>

                    <?php if ($r['MetodePembayaran'] === 'qris' && $r['StatusPembayaran'] === 'belum_bayar' && $r['StatusPesanan'] !== 'dibatalkan'): ?>
                        <a href="bayar_qris.php?id=<?= (int)$r['PenjualanID'] ?>"
                           class="rounded-lg bg-acc px-4 py-2 text-sm font-bold text-white hover:bg-acc-d">Bayar QRIS</a>

                    <?php elseif (!empty($r['BuktiPembayaran'])): ?>
                        <a href="../../Assets/bukti_pembayaran/<?= htmlspecialchars($r['BuktiPembayaran']) ?>" target="_blank"
                           class="rounded-lg border border-slate-900 px-4 py-2 text-sm font-semibold hover:bg-slate-900 hover:text-white">Lihat Bukti</a>
                    <?php endif; ?>
                </div>

            </div>
        <?php endforeach; ?>
    </div>

</div>
</body>
</html>

<?php require_once '../layout/footer.php'; ?>
