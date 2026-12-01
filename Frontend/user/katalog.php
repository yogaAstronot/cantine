<?php
require_once '../layout/header.php';
require_once '../../Backend/Produk.php';
require_once '../../Backend/Transaksi.php';
if (!in_array($_SESSION['Role'], ['guru', 'siswa'])) {
    header("Location: ../../index.php");
    exit;
}

$produkObj      = new Produk();
$trxObj         = new Transaksi();
$filter_kat     = $_GET['KategoriID'] ?? '';
$kategori_list  = $produkObj->getAllKategori();
$produk_list    = $produkObj->getProduk($filter_kat);
$pelanggan_list = $trxObj->getAllPelanggan();
$kelas_list     = $trxObj->getAllKelas();
$kupon_list     = $trxObj->getAllKupon();

$keranjang = $_SESSION['keranjang'] ?? [];
$kupon     = $_SESSION['kupon'] ?? null;

$total_belanja = 0;
$jumlah_item   = 0;
foreach ($keranjang as $item) {
    $total_belanja += ($item['Harga'] * $item['JumlahProduk']);
    $jumlah_item   += $item['JumlahProduk'];
}
$PotonganHarga = $kupon['PotonganHarga'] ?? 0;
$TotalHarga    = max(0, $total_belanja - $PotonganHarga);

function e($v)
{
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}
function rp($n)
{
    return 'Rp ' . number_format($n, 0, ',', '.');
}

// Kelas yang dipakai berulang
$input = 'w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-acc';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Kantin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 text-slate-900 antialiased">
    <div class="mx-auto grid max-w-6xl gap-8 px-4 pb-28 pt-6 lg:grid-cols-[minmax(0,1fr)_350px] lg:items-start">

        <main>
            <h1 class="text-3xl font-bold tracking-tight">Katalog Kantin</h1>
            <p class="mb-5 mt-0.5 text-slate-500">Pilih menu, atur jumlah, lalu bayar di keranjang.</p>

            <nav class="flex gap-1.5 overflow-x-auto border-b-2 border-slate-900 pb-2.5" aria-label="Filter kategori">
                <?php
                $tab    = 'shrink-0 rounded-t-lg px-3.5 py-2 font-semibold';
                $tabOn  = 'bg-slate-900 text-white hover:-translate-y-[0.5px]';
                $tabOff = 'text-slate-500 hover:text-slate-900';
                ?>
                <a href="?" class="<?= $tab . ' ' . ($filter_kat === '' ? $tabOn : $tabOff) ?>">Semua</a>
                <?php foreach ($kategori_list as $k): ?>
                    <a href="?KategoriID=<?= e($k['KategoriID']) ?>"
                        class="<?= $tab . ' ' . (($filter_kat == $k['KategoriID']) ? $tabOn : $tabOff) ?>"><?= e($k['NamaKategori']) ?></a>
                <?php endforeach; ?>
            </nav>

            <!--ini buat nampilin-->
            <?php if (!empty($kupon_list)): ?>
                <div class="mt-3 rounded-2xl bg-[url('../../Assets/image/bgfood.jpg')] bg-cover bg-center bg-no-repeat p-4 text-white">
                    <h2 class="text-center font-bold">Kupon yang masih berlaku, <p class="font-bold">MINIMAL 1 KUPON</p>
                    </h2>
                    <div class="mt-2 flex flex-wrap justify-center gap-2">
                        <?php foreach ($kupon_list as $kp): ?>
                            <span class="rounded-lg bg-white px-3 py-1 text-sm font-semibold text-green-700">
                                <?= e($kp['KodeKupon']) ?> (<?= rp($kp['MinimalBelanja']) ?> )
                                <h4>Kuota tersisa: <?= e($kp['Kuota']) ?></h4>
                            </span>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Daftar menu -->
            <?php if (empty($produk_list)): ?>
                <p class="py-10 text-center text-slate-500"><b class="block text-slate-900">Belum ada menu di kategori ini.</b>Coba pilih kategori lain.</p>
            <?php else: ?>
                <ul>
                    <?php foreach ($produk_list as $p): $habis = $p['Stok'] <= 0; ?>
                        <li class="flex flex-col gap-2.5 border-b border-slate-200 py-3.5 sm:flex-row sm:items-center sm:gap-4">
                            <div class="min-w-0 flex-1 <?= $habis ? 'opacity-50' : '' ?>">
                                <div class="flex items-baseline">
                                    <span class="text-[1.05rem] font-semibold"><?= e($p['NamaProduk']) ?></span>
                                    <span class="relative -top-1 mx-2 min-w-3.5 flex-1 border-b-2 border-dotted border-slate-300"></span>
                                    <span class="whitespace-nowrap font-bold tabular-nums"><?= rp($p['Harga']) ?></span>
                                </div>
                                <div class="mt-0.5 flex flex-wrap gap-x-3.5 gap-y-1 text-sm text-slate-500">
                                    <span><?= e($p['NamaPenjual'] ?? '-') ?></span>
                                    <span><?= e($p['NamaKategori'] ?? 'Umum') ?></span>
                                    <?php if ($habis): ?>
                                        <span class="font-semibold text-red-700">Habis</span>
                                    <?php elseif ($p['Stok'] <= 5): ?>
                                        <span class="font-semibold text-amber-700">Sisa <?= (int)$p['Stok'] ?></span>
                                    <?php else: ?>
                                        <span class="font-semibold text-emerald-700">Stok <?= (int)$p['Stok'] ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <form class="flex shrink-0 justify-end gap-2" action="../../User/proses_keranjang.php" method="POST">
                                <input type="hidden" name="ProdukID" value="<?= e($p['ProdukID']) ?>">
                                <input type="number" name="JumlahProduk" value="1" min="1" max="<?= (int)$p['Stok'] ?>"
                                    aria-label="Jumlah <?= e($p['NamaProduk']) ?>" <?= $habis ? 'disabled' : '' ?>
                                    class="w-16 rounded-lg border border-slate-200 bg-white px-2 py-2 text-center focus:outline-none focus:ring-2 focus:ring-acc disabled:bg-slate-200 disabled:text-slate-400">
                                <button type="submit" name="tambah_keranjang" <?= $habis ? 'disabled' : '' ?>
                                    class="rounded-lg bg-acc px-4 py-2 font-semibold text-white hover:bg-acc-d disabled:cursor-not-allowed disabled:bg-slate-200 disabled:text-slate-400">Tambah</button>
                            </form>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </main>

        <!-- Keranjang -->
        <aside id="keranjang" class="rounded-xl border border-slate-200 bg-[url('../../Assets/image/bg3.avif')] bg-cover bg-center bg-no-repeat p-4 sm:p-5 lg:sticky lg:top-4">
            <div class="mb-1.5 flex items-baseline justify-between">
                <h2 class="text-lg font-bold">Keranjang</h2>
                <?php if (!empty($keranjang)): ?>
                    <a href="../../User/proses_keranjang.php?reset=1" class="text-sm text-slate-500 hover:text-red-700">Kosongkan</a>
                <?php endif; ?>
            </div>

            <?php if (empty($keranjang)): ?>
                <p class="px-2 py-5 text-center text-slate-500"><b class="block text-slate-900">Keranjang masih kosong.</b>Tambahkan menu dari daftar.</p>
            <?php else: ?>
                <ul>
                    <?php foreach ($keranjang as $id => $item): ?>
                        <li class="flex justify-between gap-3 border-b border-slate-200 py-2.5">
                            <div>
                                <b class="block"><?= e($item['NamaProduk']) ?></b>
                                <small class="text-slate-500"><?= (int)$item['JumlahProduk'] ?> x <?= rp($item['Harga']) ?></small>
                            </div>
                            <div class="flex flex-col items-end font-semibold tabular-nums">
                                <span><?= rp($item['Harga'] * $item['JumlahProduk']) ?></span>
                                <a href="../../User/proses_keranjang.php?hapus_item=<?= e($id) ?>" class="text-sm font-normal text-slate-500 hover:text-red-700">Hapus</a>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <?php if (isset($_SESSION['pesan_kupon'])): ?>
                <p class="mt-3 rounded-lg bg-acc-s px-3 py-2 text-sm"><?= e($_SESSION['pesan_kupon']);
                                                                        unset($_SESSION['pesan_kupon']); ?></p>
            <?php endif; ?>

            <form class="my-3.5 flex gap-2" action="../../User/proses_keranjang.php" method="POST">
                <input type="text" name="KodeKupon" placeholder="Kode kupon" aria-label="Kode kupon"
                    value="<?= e($kupon['KodeKupon'] ?? '') ?>" class="min-w-0 flex-1 uppercase <?= $input ?>">
                <button type="submit" name="pakai_kupon"
                    class="rounded-lg border-[1.5px] border-acc px-4 py-2.5 font-semibold text-acc hover:bg-acc hover:text-white">Pakai</button>
            </form>

            <dl class="mb-4 space-y-0.5 border-y border-dashed border-slate-300 py-3 tabular-nums">
                <div class="flex justify-between">
                    <dt class="text-slate-500">Subtotal</dt>
                    <dd class="font-semibold"><?= rp($total_belanja) ?></dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-slate-500">Potongan</dt>
                    <dd class="font-semibold">- <?= rp($PotonganHarga) ?></dd>
                </div>
                <div class="mt-1.5 flex justify-between pt-2 text-lg">
                    <dt class="font-bold">Total</dt>
                    <dd class="font-extrabold"><?= rp($TotalHarga) ?></dd>
                </div>
            </dl>

            <form action="../../User/proses_checkout.php" method="POST" class="space-y-3">
                <div>
                    <label for="kelas" class="mb-1 block text-sm font-semibold">Kelas <span class="font-normal text-slate-500">(kosongkan jika guru)</span></label>
                    <select id="kelas" name="KelasID" <?= ($_SESSION['Role'] === 'siswa') ? 'required' : '' ?> class="<?= $input ?>">
                        <option value="">Pilih kelas atau umum</option>
                        <?php foreach ($kelas_list as $kls): ?>
                            <option value="<?= e($kls['KelasID']) ?>"><?= e($kls['NamaKelas']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label for="bayar" class="mb-1 block text-sm font-semibold">Metode pembayaran</label>
                    <select id="bayar" name="MetodePembayaran" required class="<?= $input ?>">
                        <option value="cash">Cash, bayar di tempat</option>
                        <option value="qris">QRIS, scan lalu upload bukti</option>
                    </select>
                </div>

                <div>
                    <label for="cat" class="mb-1 block text-sm font-semibold">Catatan untuk penjual <span class="font-normal text-slate-500">(opsional)</span></label>
                    <textarea id="cat" name="CatatanPembeli" rows="3" placeholder="Contoh: pedas, tanpa seledri, bungkus terpisah" class="resize-y <?= $input ?>"></textarea>
                </div>

                <button type="submit" name="checkout" <?= empty($keranjang) ? 'disabled' : '' ?>
                    class="mt-2 w-full rounded-xl bg-acc py-3.5 font-bold text-white hover:bg-acc-d disabled:cursor-not-allowed disabled:bg-slate-200 disabled:text-slate-400">Bayar sekarang</button>
            </form>
        </aside>

    </div>

    <!-- Bar keranjang untuk HP -->
    <?php if (!empty($keranjang)): ?>
        <a href="#keranjang" class="fixed inset-x-3 bottom-3 z-10 flex justify-between gap-3 rounded-xl bg-slate-900 px-4 py-3.5 font-semibold text-white shadow-xl lg:hidden">
            <span>Lihat keranjang</span>
            <span><?= (int)$jumlah_item ?> item, <?= rp($TotalHarga) ?></span>
        </a>
    <?php endif; ?>
    <?php require_once '../layout/footer.php'; ?>
    
</body>

</html>