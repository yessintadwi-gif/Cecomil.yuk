<?php
require_once 'config/koneksi.php';
$title = "Cecomil.yuk - Cemilan Lezat Teman Santai";
include 'includes/header.php';
?>

<nav class="bg-white/90 backdrop-blur-md sticky top-0 z-50 border-b border-gray-100 shadow-xs">
    <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
        <div class="text-2xl font-extrabold text-[#241c15]">Cecomil<span class="text-amber-500">.yuk</span></div>
        <div class="hidden md:flex gap-8 text-sm font-medium text-gray-600">
            <a href="#" class="text-amber-600">Beranda</a>
            <a href="#" class="hover:text-amber-500">Tentang Kami</a>
            <a href="#produk" class="hover:text-amber-500">Menu Jajanan</a>
            <a href="#promo" class="hover:text-amber-500">Promo Kedai</a>
            <a href="#testimoni" class="hover:text-amber-500">Testimoni</a>
        </div>
        <a href="dashboard.php" class="bg-amber-500 hover:bg-amber-600 text-white font-bold px-5 py-2.5 rounded-full text-sm shadow-md shadow-amber-500/20 transition">Dashboard</a>
    </div>
</nav>

<header class="bg-[#fffbeb] relative overflow-hidden py-20 px-6 border-b border-amber-100">
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
        <div>
            <h1 class="text-4xl sm:text-6xl font-black text-[#241c15] leading-tight">
                Gak Lengkap <br>Kalau Gak Ada <br><span class="text-amber-500">Cemilan Nyantai!</span>
            </h1>
            <p class="mt-6 text-gray-600 text-base max-w-md">
                Cecomil.yuk menyediakan aneka jajanan gurih, renyah, dan pedas nampol. Cocok banget buat nemenin kamu nugas, nonton film, atau sekadar kumpul bareng teman di rumah.
            </p>
            <div class="mt-8 flex flex-wrap gap-4">
                <a href="#produk" class="bg-amber-500 hover:bg-amber-600 text-white font-bold px-6 py-3 rounded-xl transition shadow-lg shadow-amber-500/30">Pilih Jajanan &rarr;</a>
                <button class="bg-white hover:bg-gray-50 text-[#241c15] font-semibold px-6 py-3 rounded-xl border border-gray-200 transition">Cerita Kedai Kami</button>
            </div>
            <div class="mt-12 flex gap-8 border-t border-amber-200/60 pt-6 text-xs text-gray-500 font-medium">
                <div>✨ Bumbu Melimpah Pas di Kantong</div>
                <div>🍿 Selalu Fresh Setiap Hari</div>
                <div>⭐ Langganan Bocil & Mahasiswa</div>
            </div>
        </div>
        <div class="flex justify-center relative">
            <div class="w-80 h-80 sm:w-96 sm:h-96 bg-amber-500/10 rounded-full absolute -z-0 blur-xl"></div>
            <div class="relative bg-gradient-to-br from-amber-400 to-orange-500 p-8 rounded-3xl text-white font-bold text-center shadow-2xl w-full max-w-sm">
                <span class="text-6xl">🍿</span>
                <h3 class="text-2xl mt-4">Siap Dikresek!</h3>
                <p class="text-amber-100 text-xs font-normal mt-2">Bisa beli bungkusan, tinggal comot langsung lahap.</p>
                <span class="absolute -top-4 -right-4 bg-orange-600 text-white text-xs px-3 py-2 rounded-full rotate-12 shadow-md">Garing & Gurih</span>
            </div>
        </div>
    </div>
</header>

<section id="produk" class="bg-white py-20 px-6">
    <div class="max-w-7xl mx-auto">
        <div class="flex items-end justify-between mb-12">
            <div>
                <h2 class="text-3xl font-black text-[#241c15]">Menu Jajanan Kedai</h2>
                <p class="text-gray-500 text-sm mt-1">Stok paling cepat habis, digoreng dan dibumbui langsung dari dapur kedai.</p>
            </div>
            <a href="#" class="text-amber-600 font-bold text-sm hover:underline">Lihat Semua Menu &rarr;</a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
            <?php 
            $query_produk = mysqli_query($conn, "SELECT * FROM produk LIMIT 4");
            while($p = mysqli_fetch_assoc($query_produk)): 
            ?>
            <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-xs hover:shadow-xl transition duration-300 flex flex-col justify-between">
                <div>
                    <div class="bg-amber-50 rounded-xl h-44 flex items-center justify-center text-4xl mb-4">🍿</div>
                    <h3 class="font-bold text-[#241c15] text-lg"><?php echo $p['nama_produk']; ?></h3>
                    <p class="text-gray-400 text-xs mt-1">Cemilan renyah, bumbunya gak pelit.</p>
                </div>
                <div class="mt-6 flex items-center justify-between">
                    <span class="text-xl font-black text-amber-600">Rp <?php echo number_format($p['harga'], 0, ',', '.'); ?></span>
                    <button class="bg-amber-500 hover:bg-amber-600 text-white px-3 py-1.5 rounded-lg text-xs font-bold transition">Bungkus +</button>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<section id="promo" class="bg-[#fffbeb] py-16 px-6 border-t border-amber-100">
    
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-12">
        <div class="bg-gradient-to-r from-orange-500 to-amber-500 rounded-3xl p-8 text-white relative overflow-hidden shadow-lg flex items-center">
            <div class="relative z-10 max-w-xs">
                <span class="bg-white/20 text-white text-xs px-2.5 py-1 rounded-md font-bold uppercase tracking-wider">Promo Khusus Pekan Ini! 🔥</span>
                <h3 class="text-3xl font-black mt-4 leading-tight">Diskon 20% Buat yang Borong</h3>
                <p class="text-amber-50/80 text-xs mt-2">Khusus pembelian langsung di kedai rumah atau order via WA area sekitaran sini!</p>
                <button class="bg-white text-orange-600 font-bold text-xs px-4 py-2.5 rounded-xl mt-6 shadow-md">Serbu Promonya &rarr;</button>
            </div>
            <div class="absolute right-0 bottom-0 text-9xl opacity-10 font-black">20%</div>
        </div>
        <div class="bg-white rounded-3xl p-8 border border-gray-100 shadow-xs flex flex-col justify-between">
            <div>
                <div id="testimoni" class="bg-white rounded-3xl p-8 border border-gray-100 shadow-xs flex flex-col justify-between">
                <h3 class="font-bold text-gray-800 text-lg">Apa Kata Tetangga & Pelanggan</h3>
                <div class="text-amber-400 mt-2">⭐⭐⭐⭐⭐</div>
                <p class="text-gray-600 text-sm mt-4 italic">"Basrengnya renyah parah, gak keras pas dikunyah. Bumbu pedas jeruknya nampol, pas banget buat temen nonton bola semalem!"</p>
            </div>
            <div class="flex items-center gap-3 mt-6 pt-4 border-t border-gray-50">
                <div class="w-10 h-10 rounded-full bg-amber-500 flex items-center justify-center text-white font-bold text-xs">AP</div>
                <div>
                    <h4 class="text-sm font-bold text-gray-800">Andi Pratama</h4>
                    <p class="text-xs text-gray-400">Langganan Samping Rumah</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php';