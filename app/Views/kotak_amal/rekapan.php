<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekapan & Filter Pemasukan - Smart Amal Box</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- CSS Eksternal Terpisah -->
    <link rel="stylesheet" href="<?= base_url('css/style.css'); ?>">
</head>

<body class="bg-masjid-real text-gray-800 antialiased min-h-screen flex flex-col">

    <!-- ================= HEADER ================= -->
    <header class="bg-white/95 backdrop-blur-md shadow-md border-b border-emerald-100">
        <div class="max-w-7xl mx-auto px-5 md:px-8 py-3 flex flex-wrap justify-between items-center gap-4">

            <!-- Logo & Judul Sisi Kiri -->
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 md:w-14 md:h-14 rounded-full overflow-hidden border-2 border-emerald-600 shadow-md flex-shrink-0 bg-white flex items-center justify-center p-0.5">
                    <img src="<?= base_url('images/Smart Amal Box.png'); ?>"
                         alt="Logo Render"
                         class="w-full h-full object-contain rounded-full"
                         style="image-rendering: -webkit-optimize-contrast;">
                </div>

                <div>
                    <h1 class="text-lg md:text-xl font-extrabold text-emerald-900 leading-tight">SMART</h1>
                    <h2 class="text-lg md:text-xl font-extrabold text-emerald-800 leading-tight">AMAL BOX</h2>
                </div>
            </div>

            <!-- Navigasi Kembali ke Live Monitor -->
            <div class="flex flex-wrap items-center gap-3">
                <a href="<?= base_url('/'); ?>"
                   class="bg-emerald-700 hover:bg-emerald-800 text-white px-4 py-2 rounded-full text-xs md:text-sm font-bold shadow transition">
                    Live Monitoring
                </a>
            </div>
        </div>
    </header>

    <!-- ================= MAIN ================= -->
    <main class="max-w-7xl mx-auto px-4 md:px-8 py-8 w-full flex-grow">

        <!-- HERO -->
        <section class="text-center mb-8">
            <h2 class="text-2xl md:text-4xl font-extrabold text-gray-900 drop-shadow-sm tracking-tight">
                REKAPAN & FILTER PEMASUKAN
            </h2>
            <p class="mt-3 text-sm md:text-base text-white font-semibold drop-shadow-md">
                Riwayat Transaksi & Rekapitulasi Pemasukan Kotak Amal Masjid
            </p>
        </section>

        <!-- PANEL FILTER TANGGAL -->
        <section class="glass-card rounded-3xl p-5 md:p-7 mb-6">
            <div class="border-b border-emerald-100 pb-4 mb-5">
                <h3 class="text-lg md:text-xl font-extrabold text-gray-900">FILTER RENTANG TANGGAL</h3>
                <p class="text-xs text-emerald-700 font-semibold tracking-wider">
                    Pilih rentang tanggal pencatatan pemasukan
                </p>
            </div>

            <form method="get" action="<?= base_url('rekapan'); ?>" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-end">
                <div>
                    <label for="dari" class="block text-xs font-extrabold text-gray-600 uppercase tracking-wider mb-1.5">
                        Dari Tanggal
                    </label>
                    <input type="date" name="dari" id="dari" value="<?= esc($filter['dari']) ?>"
                           class="w-full rounded-xl border border-emerald-200 bg-white px-3.5 py-2.5 text-sm font-semibold text-gray-800 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                <div>
                    <label for="sampai" class="block text-xs font-extrabold text-gray-600 uppercase tracking-wider mb-1.5">
                        Sampai Tanggal
                    </label>
                    <input type="date" name="sampai" id="sampai" value="<?= esc($filter['sampai']) ?>"
                           class="w-full rounded-xl border border-emerald-200 bg-white px-3.5 py-2.5 text-sm font-semibold text-gray-800 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                <div class="sm:col-span-2 lg:col-span-2 flex gap-3">
                    <button type="submit"
                            class="w-full bg-emerald-700 hover:bg-emerald-800 text-white font-extrabold text-sm px-5 py-2.5 rounded-xl shadow transition cursor-pointer">
                        Terapkan Filter
                    </button>
                    <a href="<?= base_url('rekapan'); ?>"
                       class="px-5 py-2.5 rounded-xl border border-emerald-200 bg-emerald-50 hover:bg-emerald-100 text-emerald-900 font-bold text-sm transition flex items-center justify-center">
                        Reset
                    </a>
                </div>
            </form>
        </section>

        <!-- RINGKASAN & REKAPAN PER PECAHAN -->
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-5 mb-6">

            <!-- KARTU RINGKASAN -->
            <div class="lg:col-span-5 glass-green rounded-3xl p-5 md:p-6 text-white flex flex-col justify-between">
                <div>
                    <h3 class="text-lg md:text-xl font-extrabold">RINGKASAN PEMASUKAN</h3>
                    <p class="text-xs text-green-50 font-medium mt-0.5">Akumulasi berdasarkan filter aktif</p>
                </div>

                <div class="space-y-4 my-5">
                    <div class="bg-white/15 backdrop-blur-sm rounded-2xl p-4 border border-white/20">
                        <span class="block text-xs font-bold uppercase tracking-wider text-green-50">
                            Total Pemasukan
                        </span>
                        <div class="text-2xl md:text-3xl font-extrabold mt-1">
                            Rp<?= number_format((int) $ringkasan['total_pemasukan'], 0, ',', '.') ?>
                        </div>
                    </div>

                    <div class="bg-white/15 backdrop-blur-sm rounded-2xl p-4 border border-white/20">
                        <span class="block text-xs font-bold uppercase tracking-wider text-green-50">
                            Jumlah Lembar Tercatat
                        </span>
                        <div class="text-2xl md:text-3xl font-extrabold mt-1">
                            <?= (int) $ringkasan['jumlah_lembar'] ?> <span class="text-base font-bold">Lembar</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- KARTU REKAPAN PER PECAHAN -->
            <div class="lg:col-span-7 glass-card rounded-3xl p-5 md:p-6">
                <div class="border-b border-emerald-100 pb-3 mb-4">
                    <h3 class="text-lg md:text-xl font-extrabold text-gray-900">REKAPAN PER PECAHAN</h3>
                    <p class="text-xs text-emerald-700 font-semibold tracking-wider">Rincian lembar & subtotal tiap nominal</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-emerald-100 text-xs uppercase tracking-wider text-gray-500">
                                <th class="py-2.5 px-3 font-extrabold">Kategori</th>
                                <th class="py-2.5 px-3 font-extrabold text-right">Nominal</th>
                                <th class="py-2.5 px-3 font-extrabold text-right">Lembar</th>
                                <th class="py-2.5 px-3 font-extrabold text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm">
                            <?php if (empty($pecahan)): ?>
                                <tr>
                                    <td colspan="4" class="py-6 px-3 text-center text-gray-500 font-medium">
                                        Belum ada data pada filter ini.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($pecahan as $row): ?>
                                    <tr class="hover:bg-emerald-50/50 transition">
                                        <td class="py-2.5 px-3 font-bold text-emerald-900"><?= esc($row['kategori']) ?></td>
                                        <td class="py-2.5 px-3 text-right font-semibold text-gray-700">
                                            Rp<?= number_format((int) $row['nominal'], 0, ',', '.') ?>
                                        </td>
                                        <td class="py-2.5 px-3 text-right font-bold text-gray-800">
                                            <?= (int) $row['jumlah_lembar'] ?>
                                        </td>
                                        <td class="py-2.5 px-3 text-right font-extrabold text-emerald-800">
                                            Rp<?= number_format((int) $row['subtotal'], 0, ',', '.') ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </section>

        <!-- RIWAYAT PENCATATAN -->
        <section class="glass-card rounded-3xl p-5 md:p-7">
            <div class="border-b border-emerald-100 pb-3 mb-4">
                <h3 class="text-lg md:text-xl font-extrabold text-gray-900">RIWAYAT PENCATATAN PEMASUKAN</h3>
                <p class="text-xs text-emerald-700 font-semibold tracking-wider">Log transaksi historis tersimpan di database</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-emerald-100 text-xs uppercase tracking-wider text-gray-500">
                            <th class="py-2.5 px-3 font-extrabold">#</th>
                            <th class="py-2.5 px-3 font-extrabold">Waktu</th>
                            <th class="py-2.5 px-3 font-extrabold">Kategori</th>
                            <th class="py-2.5 px-3 font-extrabold text-right">Nominal</th>
                            <th class="py-2.5 px-3 font-extrabold text-right">Saldo Sesi ESP</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        <?php if (empty($riwayat)): ?>
                            <tr>
                                <td colspan="5" class="py-6 px-3 text-center text-gray-500 font-medium">
                                    Tidak ada transaksi pemasukan pada periode ini.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($riwayat as $i => $trx): ?>
                                <tr class="hover:bg-emerald-50/50 transition">
                                    <td class="py-2.5 px-3 text-gray-500 font-semibold"><?= $i + 1 ?></td>
                                    <td class="py-2.5 px-3 font-semibold text-gray-700"><?= esc($trx['created_at']) ?></td>
                                    <td class="py-2.5 px-3 font-bold text-emerald-900"><?= esc($trx['kategori']) ?></td>
                                    <td class="py-2.5 px-3 text-right font-extrabold text-emerald-800">
                                        Rp<?= number_format((int) $trx['nominal'], 0, ',', '.') ?>
                                    </td>
                                    <td class="py-2.5 px-3 text-right font-semibold text-gray-700">
                                        Rp<?= number_format((int) $trx['total_saldo_sesudah'], 0, ',', '.') ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

    </main>

    <!-- ================= FOOTER ================= -->
    <footer class="bg-emerald-900/75 backdrop-blur-md border-t border-white/20 py-5 px-6 mt-8">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-3 text-center">
            <p class="text-white text-xs md:text-sm font-semibold">KAMUPI</p>
            <p class="text-emerald-100 text-xs md:text-sm">Devtronix Dev © 2026</p>
        </div>
    </footer>

</body>
</html>