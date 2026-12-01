<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Live Monitor Kotak Amal Masjid</title>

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

            <!-- Logo & Gambar Renderan Sisi Kiri -->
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

            <!-- Navigasi Rekapan + Status Koneksi Real-Time -->
            <div class="flex flex-wrap items-center gap-3">
                <a href="<?= base_url('rekapan'); ?>"
                   class="bg-emerald-700 hover:bg-emerald-800 text-white px-4 py-2 rounded-full text-xs md:text-sm font-bold shadow transition">
                    Rekapan & Filter
                </a>

                <div id="connectionStatus"
                    class="flex items-center gap-2 bg-emerald-100 text-emerald-800 px-4 py-2 rounded-full border border-emerald-200 text-xs md:text-sm font-bold transition-all duration-300">
                    <span id="statusDot" class="w-2.5 h-2.5 rounded-full bg-emerald-500 pulse-dot"></span>
                    <span id="statusText">LIVE CONNECTED</span>
                </div>
            </div>
        </div>
    </header>

    <!-- ================= MAIN ================= -->
    <main class="max-w-7xl mx-auto px-4 md:px-8 py-8 w-full flex-grow">

        <!-- HERO -->
        <section class="text-center mb-8">
            <h2 class="text-2xl md:text-4xl font-extrabold text-gray-900 drop-shadow-sm tracking-tight">
                LIVE MONITORING DASHBOARD
            </h2>
            <p class="mt-3 text-sm md:text-base text-white font-semibold drop-shadow-md">
                Pemantauan Real-Time Pemasukan Kotak Amal Masjid
            </p>
            <div class="mt-5 inline-block bg-emerald-800/80 backdrop-blur-md text-white px-6 py-3 rounded-full shadow-lg">
                <span class="font-bold text-sm">
                    SISTEM MONITORING KOTAK AMAL DIGITAL
                </span>
            </div>
        </section>

        <!-- ================= DASHBOARD GRID ================= -->
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-5">

            <!-- KARTU UTAMA SENSOR -->
            <div class="lg:col-span-7 glass-card rounded-3xl p-5 md:p-7 relative overflow-hidden">
                <div class="flex items-center justify-between border-b border-emerald-100 pb-4 mb-6">
                    <div>
                        <h3 class="text-lg md:text-2xl font-extrabold text-gray-900">DATA SENSOR ESP32</h3>
                        <p class="text-xs text-emerald-700 font-semibold tracking-wider">REAL-TIME MONITORING</p>
                    </div>
                </div>

                <!-- NOMINAL UANG TERDETEKSI -->
                <div class="mb-5">
                    <span class="block text-xs font-extrabold text-gray-500 uppercase tracking-widest mb-2">
                        Nominal Uang Terdeteksi
                    </span>
                    <div id="lblKategori"
                        class="bg-emerald-50 border border-emerald-200 rounded-2xl px-5 py-5 text-center text-xl md:text-3xl font-extrabold text-emerald-900 shadow-inner">
                        Menunggu Sensor...
                    </div>
                </div>

                <!-- TOTAL SALDO SESI PERANGKAT -->
                <div class="mb-5">
                    <span class="block text-xs font-extrabold text-gray-500 uppercase tracking-widest mb-2">
                        Total Saldo Sesi ESP32 (Reset saat Boot)
                    </span>
                    <div id="valTotalSaldo"
                        class="bg-amber-50 border border-amber-200 rounded-2xl px-5 py-4 text-center text-xl md:text-2xl font-extrabold text-amber-900 shadow-inner">
                        Rp0
                    </div>
                </div>

                <!-- INTENSITAS CAHAYA -->
                <div class="bg-gradient-to-r from-emerald-50 to-green-100 rounded-2xl p-5 md:p-6 mb-5 border border-emerald-100">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <span class="text-xs md:text-sm font-bold text-gray-600 uppercase tracking-wider">
                                Intensitas Cahaya (C)
                            </span>
                            <p class="text-xs text-gray-500 mt-1">Pembacaan terfilter sensor TCS34725</p>
                        </div>
                    </div>
                    <div class="flex items-baseline gap-2 mt-3">
                        <h3 id="valC" class="text-5xl md:text-6xl font-extrabold text-emerald-800">0</h3>
                        <span class="text-lg font-bold text-emerald-700">C</span>
                    </div>
                </div>

                <!-- WAKTU UPDATE -->
                <div class="bg-gray-50 rounded-2xl p-5 border border-gray-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">
                                Terakhir Pembacaan Data
                            </span>
                            <h3 id="valWaktu" class="text-lg md:text-xl font-extrabold text-gray-800 mt-2">-</h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- KOLOM KANAN -->
            <div class="lg:col-span-5 flex flex-col gap-5">

                <!-- KARTU RGB -->
                <div class="glass-green rounded-3xl p-5 md:p-6 text-white">
                    <div class="flex items-center gap-3 mb-5">
                        <div>
                            <h3 class="text-lg font-extrabold">PERSENTASE RGB</h3>
                            <p class="text-xs text-green-50 font-medium">Komposisi Warna Terbaca Sensor</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-3">
                        <div class="text-center">
                            <p class="text-sm font-extrabold mb-2">RED</p>
                            <div class="bg-red-500 rounded-xl p-3 shadow-md">
                                <h4 id="valR" class="text-2xl md:text-3xl font-extrabold">0%</h4>
                            </div>
                            <div class="progress-track h-2 mt-3 bg-white/30">
                                <div id="barR" class="progress-fill bg-red-400" style="width: 0%"></div>
                            </div>
                        </div>

                        <div class="text-center">
                            <p class="text-sm font-extrabold mb-2">GREEN</p>
                            <div class="bg-green-500 rounded-xl p-3 shadow-md">
                                <h4 id="valG" class="text-2xl md:text-3xl font-extrabold">0%</h4>
                            </div>
                            <div class="progress-track h-2 mt-3 bg-white/30">
                                <div id="barG" class="progress-fill bg-green-300" style="width: 0%"></div>
                            </div>
                        </div>

                        <div class="text-center">
                            <p class="text-sm font-extrabold mb-2">BLUE</p>
                            <div class="bg-blue-500 rounded-xl p-3 shadow-md">
                                <h4 id="valB" class="text-2xl md:text-3xl font-extrabold">0%</h4>
                            </div>
                            <div class="progress-track h-2 mt-3 bg-white/30">
                                <div id="barB" class="progress-fill bg-blue-300" style="width: 0%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- KARTU DIAGNOSTIK PERANGKAT -->
                <div class="glass-card rounded-3xl p-5 md:p-6 flex-grow">
                    <div class="flex items-center gap-3 mb-5">
                        <div>
                            <h3 class="font-extrabold text-lg text-gray-900">DIAGNOSTIK PERANGKAT</h3>
                            <p class="text-xs text-gray-500">Pemantauan koneksi ESP32 & Sensor TCS34725</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="flex justify-between items-center border-b border-gray-100 pb-3">
                            <span class="text-sm font-semibold text-gray-600">Status ESP32</span>
                            <span id="badgeEspStatus" class="text-sm font-extrabold text-emerald-800">MEMERIKSA...</span>
                        </div>
                        <div class="flex justify-between items-center border-b border-gray-100 pb-3">
                            <span class="text-sm font-semibold text-gray-600">Status Sensor TCS34725</span>
                            <span id="badgeSensorStatus" class="text-sm font-extrabold text-emerald-800">MEMERIKSA...</span>
                        </div>
                        <div class="flex justify-between items-center border-b border-gray-100 pb-3">
                            <span class="text-sm font-semibold text-gray-600">Interval Kirim / Polling</span>
                            <span class="text-sm font-extrabold text-emerald-800">200ms POST / 400ms AJAX</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm font-semibold text-gray-600">Timeout Detektor</span>
                            <span class="text-sm font-extrabold text-emerald-800">4 Detik</span>
                        </div>
                    </div>
                </div>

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

    <script>
        window.LIVE_API_URL = '<?= base_url("api/get-live") ?>';
    </script>
    <script src="<?= base_url('js/live-monitor.js'); ?>"></script>

</body>
</html>