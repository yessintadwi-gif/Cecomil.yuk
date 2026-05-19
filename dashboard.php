<?php
require_once 'config/koneksi.php';

// Eksekusi Query Gabungan untuk pengisian tabel Laporan Utama
$sql_join = "SELECT t.id_transaksi, p.nama AS nama_pelanggan, pr.nama_produk, d.jumlah, d.subtotal, t.tanggal 
             FROM transaksi t
             JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan
             JOIN detail_transaksi d ON t.id_transaksi = d.id_transaksi
             JOIN produk pr ON d.id_produk = pr.id_produk
             ORDER BY t.id_transaksi DESC LIMIT 5";
$query_dashboard = mysqli_query($conn, $sql_join);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Cecomil.yuk</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-[#f8fafc] text-slate-800 min-h-screen flex flex-col md:flex-row">

    <aside class="w-full md:w-64 bg-[#1e2229] text-gray-400 p-6 flex flex-col justify-between border-b md:border-b-0 md:border-r border-slate-800">
        <div>
            <div class="flex items-center gap-3 mb-8 pb-4 border-b border-slate-700/40">
                <div class="w-8 h-8 rounded-xl bg-orange-500 flex items-center justify-center text-white text-sm">🍿</div>
                <span class="text-lg font-bold tracking-wider text-white">Cecomil<span class="text-orange-400">.yuk</span></span>
            </div>
            <nav class="space-y-1">
                <a href="#" class="flex items-center gap-3 px-4 py-3 text-xs font-semibold rounded-xl bg-orange-500 text-white shadow-md shadow-orange-500/20">
                    🎛️ Dashboard
                </a>
                <a href="#" class="flex items-center gap-3 px-4 py-3 text-xs font-medium rounded-xl hover:bg-slate-800 hover:text-white transition">👥 Data Pelanggan</a>
                <a href="#" class="flex items-center gap-3 px-4 py-3 text-xs font-medium rounded-xl hover:bg-slate-800 hover:text-white transition">📦 Data Produk</a>
                <a href="#" class="flex items-center gap-3 px-4 py-3 text-xs font-medium rounded-xl hover:bg-slate-800 hover:text-white transition">📑 Data Transaksi</a>
                <a href="#" class="flex items-center gap-3 px-4 py-3 text-xs font-medium rounded-xl hover:bg-slate-800 hover:text-white transition">📊 Laporan Penjualan</a>
                <a href="#" class="flex items-center gap-3 px-4 py-3 text-xs font-medium rounded-xl hover:bg-slate-800 hover:text-white transition">⚙️ Pengaturan</a>
                <a href="index.php" class="flex items-center gap-3 px-4 py-3 text-xs font-medium rounded-xl hover:bg-red-500/10 hover:text-red-400 text-red-400/80 transition mt-6">🚪 Keluar</a>
            </nav>
        </div>
        <div class="text-[10px] text-slate-500 pt-4 border-t border-slate-800 hidden md:block">
            Cemilan lezat teman santai setiap hari! 🍿
        </div>
    </aside>

    <main class="flex-1 p-6 md:p-8 overflow-y-auto">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-2xl font-black text-slate-900 tracking-tight">Dashboard</h1>
                <p class="text-xs text-slate-400 mt-0.5">Dashboard / Overview</p>
            </div>
            <div class="flex items-center gap-3 bg-white px-4 py-2 rounded-xl shadow-xs border border-slate-100">
                <div class="w-8 h-8 rounded-full bg-orange-100 text-orange-600 font-bold flex items-center justify-center text-xs">AC</div>
                <div class="text-left">
                    <h4 class="text-xs font-bold text-slate-800">Admin Cecomil</h4>
                    <p class="text-[10px] text-slate-400 font-medium">Administrator</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
            <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-xs">
                <span class="text-xs text-slate-400 font-medium">Total Pelanggan</span>
                <h3 class="text-2xl font-extrabold text-slate-900 mt-1">120</h3>
                <span class="text-[10px] text-green-500 font-bold mt-1 inline-block">+12% <span class="text-slate-400 font-normal">dari bulan lalu</span></span>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-xs">
                <span class="text-xs text-slate-400 font-medium">Total Produk</span>
                <h3 class="text-2xl font-extrabold text-slate-900 mt-1">15</h3>
                <span class="text-[10px] text-green-500 font-bold mt-1 inline-block">+3 <span class="text-slate-400 font-normal">produk baru</span></span>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-xs">
                <span class="text-xs text-slate-400 font-medium">Total Transaksi</span>
                <h3 class="text-2xl font-extrabold text-slate-900 mt-1">245</h3>
                <span class="text-[10px] text-green-500 font-bold mt-1 inline-block">+18% <span class="text-slate-400 font-normal">dari bulan lalu</span></span>
            </div>
            <div class="bg-orange-500 p-5 rounded-2xl text-white shadow-md shadow-orange-500/10">
                <span class="text-xs text-orange-100 font-medium">Total Pendapatan</span>
                <h3 class="text-2xl font-black mt-1">Rp 7,8JT</h3>
                <span class="text-[10px] text-orange-100 font-bold mt-1 inline-block">+25% <span class="text-orange-200 font-normal">dari bulan lalu</span></span>
            </div>
        </div>

        <div class="bg-white border border-slate-100 rounded-2xl shadow-xs overflow-hidden mb-8">
            <div class="p-5 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                <h2 class="font-bold text-slate-800 text-sm">Laporan Penjualan (JOIN 4 Tabel)</h2>
                <button class="text-xs font-bold text-orange-600 bg-orange-50 px-3 py-1.5 rounded-lg">Lihat Semua</button>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left text-slate-500">
                    <thead class="bg-slate-50 text-slate-400 uppercase font-bold tracking-wider border-b border-slate-100">
                        <tr>
                            <th class="px-6 py-4">ID Transaksi</th>
                            <th class="px-6 py-4">Nama Pelanggan</th>
                            <th class="px-6 py-4">Nama Produk</th>
                            <th class="px-6 py-4 text-center">Jumlah</th>
                            <th class="px-6 py-4">Subtotal</th>
                            <th class="px-6 py-4">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php while($row = mysqli_fetch_assoc($query_dashboard)): ?>
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-6 py-4 font-mono font-bold text-slate-900">TRX-<?php echo sprintf("%03d", $row['id_transaksi']); ?></td>
                            <td class="px-6 py-4 font-medium text-slate-800"><?php echo $row['nama_pelanggan']; ?></td>
                            <td class="px-6 py-4"><?amp; echo $row['nama_produk']; ?></td>
                            <td class="px-6 py-4 text-center font-bold"><?php echo $row['jumlah']; ?></td>
                            <td class="px-6 py-4 font-semibold text-slate-900">Rp <?php echo number_format($row['subtotal'], 0, ',', '.'); ?></td>
                            <td class="px-6 py-4 text-slate-400"><?php echo $row['tanggal']; ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white border border-slate-100 rounded-2xl shadow-xs p-5 mb-8">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">Query JOIN 4 Tabel</h3>
                <span class="text-[10px] bg-slate-100 text-slate-500 px-2 py-1 rounded font-mono">📋 Salin Query</span>
            </div>
            <pre class="bg-slate-900 text-orange-400 text-xs p-4 rounded-xl font-mono overflow-x-auto whitespace-pre-wrap leading-relaxed shadow-inner">
SELECT transaksi.id_transaksi, pelanggan.nama, produk.nama_produk, detail_transaksi.jumlah, detail_transaksi.subtotal, transaksi.tanggal 
FROM transaksi 
JOIN pelanggan ON transaksi.id_pelanggan = pelanggan.id_pelanggan 
JOIN detail_transaksi ON transaksi.id_transaksi = detail_transaksi.id_transaksi 
JOIN produk ON detail_transaksi.id_produk = produk.id_produk;</pre>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white border border-slate-100 rounded-2xl shadow-xs p-5">
                <h4 class="text-xs font-bold text-slate-400 uppercase mb-4">Grafik Penjualan</h4>
                <div class="h-44 bg-slate-50 rounded-xl border border-dashed border-slate-200 flex items-center justify-center text-xs text-slate-400">
                    📈 Garis Tren Omset (Januari - Mei)
                </div>
            </div>
            <div class="bg-white border border-slate-100 rounded-2xl shadow-xs p-5">
                <h4 class="text-xs font-bold text-slate-400 uppercase mb-4">Penjualan per Produk</h4>
                <div class="h-44 bg-slate-50 rounded-xl border border-dashed border-slate-200 flex items-center justify-center text-xs text-slate-400">
                    📊 Donut Chart (Basreng 35%, Makroni 25%)
                </div>
            </div>
        </div>
    </main>

</body>
</html>