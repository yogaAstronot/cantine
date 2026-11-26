<?php
require_once '../layout/header.php';
require_once '../../Backend/Transaksi.php';

if (!in_array($_SESSION['Role'], ['guru', 'siswa'])) {
    header("Location: ../../index.php");
    exit;
}

$trx  = new Transaksi();
$id   = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$data = $trx->getDetailTransaksi($id);

if (!$data || $data['PembeliUserID'] != $_SESSION['UserID']) {
    echo "<script>alert('Transaksi tidak ditemukan!'); window.location='riwayat.php';</script>";
    exit;
}

$error = '';
if (isset($_POST['upload_bukti']) && isset($_FILES['bukti'])) {
    $allowed_ext = ['jpg', 'jpeg', 'png', 'webp'];
    $ext         = strtolower(pathinfo($_FILES['bukti']['name'],PATHINFO_EXTENSION ));

    if (!in_array($ext, $allowed_ext)) {
        $error = "Format file harus gambar (JPG, JPEG, PNG, atau WEBP).";
    } elseif ($_FILES['bukti']['error'] === 0) {
        $nama_file = 'bukti_' . $id . '_' . time() . '.' . $ext;
        $folder    = __DIR__ . '/../../Assets/bukti_pembayaran/';

        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        if (move_uploaded_file($_FILES['bukti']['tmp_name'], $folder . $nama_file)) {
            $trx->uploadBuktiPembayaran($id, $nama_file);
            $_SESSION['sukses'] = "Bukti pembayaran QRIS untuk pesanan #$id berhasil dikirim! Menunggu konfirmasi penjual.";
            header("Location: riwayat.php");
            exit;
        } else {
            $error = "Gagal meng-upload bukti pembayaran.";
        }
    } else {
        $error = "Terjadi kesalahan saat memilih file.";
    }
}

// Variabel bantu untuk tampilan
$isLunas     = ($data['StatusPembayaran'] === 'lunas');
$statusLabel = ucfirst(strtolower(str_replace('_', ' ', $data['StatusPembayaran'])));
$totalFmt    = number_format($data['TotalHarga'], 0, ',', '.');
$namaPenjual = htmlspecialchars($data['NamaPenjual'] ?? '-');
$namaKelas   = htmlspecialchars($data['NamaKelas'] ?? 'Umum / Guru');
$catatan     = !empty($data['CatatanPembeli']) ? htmlspecialchars($data['CatatanPembeli']) : '-';
$qrisUrl     = !empty($data['GambarQRIS']) ? '../../Assets/qris_penjual/' . htmlspecialchars($data['GambarQRIS']) : '';
?>

<!-- Tailwind CSS (hapus 2 baris ini jika header.php sudah memuat Tailwind) -->
<script src="https://cdn.tailwindcss.com/3.4.17"></script>
<script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    ink: '#16192c',
                    brand: {
                        DEFAULT: '#d62839',
                        dark: '#b81f2f',
                        soft: '#fdecee'
                    }
                },
                fontFamily: {
                    sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif']
                }
            }
        }
    };
</script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<div class="font-sans text-ink bg-slate-100 rounded-3xl max-w-4xl mx-auto my-6 px-4 py-6 sm:px-8 sm:py-8">

    <!-- Header halaman -->
    <div class="flex flex-wrap items-start justify-between gap-4 mb-6">
        <div>
            <a href="riwayat.php" class="inline-flex items-center gap-1.5 mb-2 text-sm font-medium text-slate-500 hover:text-ink focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand rounded">
                &larr; Riwayat belanja
            </a>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight leading-tight">Bayar dengan QRIS</h1>
            <p class="mt-1.5 text-[15px] text-slate-500">Pesanan #<?= $id ?> &middot; <?= $namaPenjual ?></p>
        </div>

        <span class="inline-flex items-center gap-2 rounded-full px-3.5 py-2 text-sm font-bold
            <?= $isLunas ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' ?>">
            <span class="h-2 w-2 rounded-full bg-current"></span>
            <?= htmlspecialchars($statusLabel) ?>
        </span>
    </div>

    <?php if (!empty($error)): ?>
        <div role="alert" class="flex items-start gap-3 mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3.5 text-[15px] font-semibold text-red-800">
            <span class="flex h-5 w-5 flex-none items-center justify-center rounded-full bg-red-700 text-xs font-bold text-white">!</span>
            <span><?= htmlspecialchars($error) ?></span>
        </div>
    <?php endif; ?>

    <?php if ($qrisUrl !== ''): ?>

        <div class="grid grid-cols-1 items-start gap-6 md:grid-cols-[380px_1fr] md:gap-8">

            <!-- Kiri: tiket QR -->
            <section aria-label="Kode QRIS" class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-xl shadow-slate-900/10">
                <div class="bg-ink px-6 pt-5 pb-6 text-white">
                    <p class="mb-1 text-[13px] text-slate-300">Total tagihan</p>
                    <div class="text-[2rem] sm:text-[2.5rem] font-extrabold leading-none tracking-tight tabular-nums">
                        <span class="mr-1.5 text-[0.5em] font-semibold text-slate-300">Rp</span><?= $totalFmt ?>
                    </div>
                </div>

                <!-- Garis sobekan tiket -->
                <div class="relative mx-5 border-t-2 border-dashed border-slate-200" aria-hidden="true">
                    <span class="absolute -left-[31px] -top-[13px] h-6 w-6 rounded-full border border-slate-200 bg-slate-100"></span>
                    <span class="absolute -right-[31px] -top-[13px] h-6 w-6 rounded-full border border-slate-200 bg-slate-100"></span>
                </div>

                <div class="px-6 py-6 text-center">
                    <div class="inline-block rounded-2xl border-2 border-ink bg-white p-3.5">
                        <img src="<?= $qrisUrl ?>" alt="Kode QRIS milik <?= $namaPenjual ?>" class="block h-auto w-full max-w-[260px] rounded">
                    </div>
                    <p class="mt-4 text-[15px] text-slate-500">
                        Penerima
                        <strong class="mt-0.5 block text-[17px] text-ink"><?= $namaPenjual ?></strong>
                    </p>
                </div>
            </section>

            <!-- Kanan: detail, langkah, upload -->
            <div class="grid gap-5">

                <section class="rounded-2xl border border-slate-200 bg-white p-5 sm:px-6 sm:py-[22px]">
                    <h2 class="mb-4 text-[17px] font-bold tracking-tight">Detail pesanan</h2>
                    <dl class="grid grid-cols-1 gap-x-4 gap-y-1 text-[15px] sm:grid-cols-[110px_1fr] sm:gap-y-3">
                        <dt class="text-slate-500">Penjual</dt>
                        <dd class="mb-2 font-semibold break-words sm:mb-0"><?= $namaPenjual ?></dd>
                        <dt class="text-slate-500">Kelas</dt>
                        <dd class="mb-2 font-semibold break-words sm:mb-0"><?= $namaKelas ?></dd>
                        <dt class="text-slate-500">Catatan</dt>
                        <dd class="font-semibold break-words"><?= $catatan ?></dd>
                    </dl>
                </section>

                <?php if (!$isLunas): ?>

                    <section class="rounded-2xl border border-slate-200 bg-white p-5 sm:px-6 sm:py-[22px]">
                        <h2 class="mb-4 text-[17px] font-bold tracking-tight">Cara membayar</h2>
                        <ol class="grid gap-3.5 text-[15px] leading-relaxed">
                            <?php
                            $langkah = [
                                'Buka aplikasi e-wallet atau mobile banking, lalu pilih Scan QRIS.',
                                'Scan kode di samping dan masukkan nominal <strong>Rp ' . $totalFmt . '</strong>.',
                                'Selesaikan pembayaran, lalu screenshot bukti transfer.',
                                'Upload screenshot di bawah dan tunggu konfirmasi penjual.',
                            ];
                            foreach ($langkah as $i => $teks): ?>
                                <li class="grid grid-cols-[32px_1fr] items-start gap-3">
                                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-brand-soft text-sm font-extrabold text-brand"><?= $i + 1 ?></span>
                                    <span class="pt-1"><?= $teks ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ol>
                    </section>

                    <section class="rounded-2xl border border-slate-200 bg-white p-5 sm:px-6 sm:py-[22px]">
                        <h2 class="mb-4 text-[17px] font-bold tracking-tight">Upload bukti pembayaran</h2>

                        <form method="POST" enctype="multipart/form-data" id="formBukti">
                            <label id="dropzone"
                                class="relative block cursor-pointer rounded-2xl border-2 border-dashed border-slate-300 bg-slate-50 px-4 py-7 text-center transition hover:border-brand hover:bg-brand-soft focus-within:outline focus-within:outline-2 focus-within:outline-offset-2 focus-within:outline-brand">
                                <input type="file" name="bukti" id="bukti" accept="image/jpeg,image/png,image/webp" required
                                    class="absolute inset-0 h-full w-full cursor-pointer opacity-0">
                                <span class="block text-[15px] font-bold">Pilih atau seret screenshot ke sini</span>
                                <span class="mt-1 block text-[13px] text-slate-500">JPG, PNG, atau WEBP, maksimal 5 MB</span>
                            </label>

                            <div id="preview" class="mt-3.5 hidden items-center gap-3.5 rounded-xl border border-slate-200 bg-slate-50 p-2.5">
                                <img id="previewImg" src="" alt="Pratinjau bukti pembayaran" class="h-16 w-16 flex-none rounded-lg object-cover">
                                <div class="min-w-0">
                                    <div id="previewName" class="text-sm font-semibold break-words"></div>
                                    <div id="previewSize" class="text-[13px] text-slate-500"></div>
                                </div>
                            </div>

                            <button type="submit" name="upload_bukti" id="submitBtn"
                                class="mt-4 w-full rounded-xl bg-brand px-5 py-3.5 text-base font-bold text-white transition hover:bg-brand-dark active:translate-y-px disabled:cursor-not-allowed disabled:bg-slate-300 disabled:hover:bg-slate-300 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">
                                Kirim bukti pembayaran
                            </button>
                        </form>
                    </section>

                <?php else: ?>

                    <div class="rounded-2xl bg-emerald-100 px-6 py-8 text-center text-emerald-800">
                        <span class="mb-2.5 block text-4xl leading-none">&#10003;</span>
                        <h2 class="mb-1.5 text-xl font-bold">Pembayaran lunas</h2>
                        <p class="text-[15px] leading-relaxed">Pesanan ini sudah dibayar. Tidak ada tindakan lain yang diperlukan.</p>
                    </div>

                <?php endif; ?>

            </div>
        </div>

    <?php else: ?>

        <div class="grid grid-cols-1 items-start gap-6 md:grid-cols-2">
            <section class="rounded-2xl border border-slate-200 bg-white p-5 sm:px-6 sm:py-[22px]">
                <h2 class="mb-4 text-[17px] font-bold tracking-tight">Detail pesanan</h2>
                <dl class="grid grid-cols-1 gap-x-4 gap-y-1 text-[15px] sm:grid-cols-[110px_1fr] sm:gap-y-3">
                    <dt class="text-slate-500">Penjual</dt>
                    <dd class="mb-2 font-semibold break-words sm:mb-0"><?= $namaPenjual ?></dd>
                    <dt class="text-slate-500">Kelas</dt>
                    <dd class="mb-2 font-semibold break-words sm:mb-0"><?= $namaKelas ?></dd>
                    <dt class="text-slate-500">Catatan</dt>
                    <dd class="mb-2 font-semibold break-words sm:mb-0"><?= $catatan ?></dd>
                    <dt class="text-slate-500">Total tagihan</dt>
                    <dd class="font-semibold tabular-nums">Rp <?= $totalFmt ?></dd>
                </dl>
            </section>

            <div class="rounded-2xl border border-amber-200 bg-amber-50 px-6 py-8 text-center text-amber-900">
                <span class="mb-2.5 block text-4xl leading-none">&#9888;</span>
                <h2 class="mb-1.5 text-xl font-bold">QRIS belum tersedia</h2>
                <p class="text-[15px] leading-relaxed"><?= $namaPenjual ?> belum meng-upload kode QRIS. Bayar secara tunai langsung di kantin.</p>
            </div>
        </div>

    <?php endif; ?>

</div>

<?php require_once '../layout/footer.php'; ?>