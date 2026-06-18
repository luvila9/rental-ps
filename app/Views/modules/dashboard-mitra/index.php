<?= $this->extend('backend/template/layout-admin') ?>

<?= $this->section('sidebar') ?>
<aside id="logo-sidebar" class="fixed top-0 left-0 z-40 w-64 h-screen pt-20 transition-transform -translate-x-full bg-white border-r border-gray-200 sm:translate-x-0 dark:bg-gray-800 dark:border-gray-700" aria-label="Sidebar">
   <div class="h-full px-3 pb-4 overflow-y-auto bg-white dark:bg-gray-800">
      <ul class="space-y-2 font-medium">
         <li>
            <a href="<?= base_url('dashboard_mitra') ?>" class="flex items-center p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 group">
               <i class="fa-solid fa-chart-line text-gray-500 w-5 h-5 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white"></i>
               <span class="ms-3">Dashboard Mitra</span>
            </a>
         </li>
         <li>
            <a href="#profil-cabang" class="flex items-center p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 group">
               <i class="fa-solid fa-store text-gray-500 w-5 h-5 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white"></i>
               <span class="ms-3">Profil Cabang</span>
               <?php if(!$mitra_info['is_published']): ?>
                   <span class="inline-flex items-center justify-center w-3 h-3 p-3 ms-3 text-sm font-medium text-red-800 bg-red-100 rounded-full dark:bg-red-900 dark:text-red-300">!</span>
               <?php endif; ?>
            </a>
         </li>
         <li>
            <a href="<?= base_url('product') ?>" class="flex items-center p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 group">
               <i class="fa-solid fa-box text-gray-500 w-5 h-5 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white"></i>
               <span class="ms-3">Products</span>
            </a>
         </li>
         <li>
            <a href="<?= base_url('admin/bookings') ?>" class="flex items-center p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 group">
               <i class="fa-solid fa-download text-gray-500 w-5 h-5 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white"></i>
               <span class="ms-3">Booking Order</span>
            </a>
         </li>
         <li>
            <a href="<?= base_url('admin/food-order') ?>" class="flex items-center p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 group">
               <i class="fa-solid fa-list-ol text-gray-500 w-5 h-5 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white"></i>
               <span class="ms-3">Food & Drink Order</span>
            </a>
         </li>
         <li>
            <a href="<?= base_url('admin/tournaments') ?>" class="flex items-center p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 group">
               <i class="fa-solid fa-trophy text-gray-500 w-5 h-5 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white"></i>
               <span class="ms-3">Turnamen</span>
            </a>
         </li>
         <li>
            <a href="<?= base_url('logout') ?>" class="flex items-center p-2 text-red-600 rounded-lg hover:bg-red-50 dark:hover:bg-red-900/20 group mt-10">
               <i class="fa-solid fa-right-from-bracket w-5 h-5 flex-shrink-0 transition duration-75"></i>
               <span class="flex-1 ms-3 whitespace-nowrap">Logout</span>
            </a>
         </li>
      </ul>
   </div>
</aside>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="w-full p-4 sm:p-6">
    
    <?php if (session()->getFlashdata('success')): ?>
        <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400 border border-green-200 dark:border-green-800" role="alert">
            <span class="font-medium">Berhasil!</span> <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <div class="mb-6 flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Portal Mitra WARDA</h2>
            <p class="text-gray-500 dark:text-gray-400 mt-1">Selamat datang, pengelola cabang <strong class="text-indigo-500"><?= esc($mitra_info['name']) ?></strong></p>
        </div>
        <?php if($mitra_info['is_published']): ?>
            <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-1 rounded border border-green-400 dark:bg-green-900 dark:text-green-300">Tampil di Publik</span>
        <?php else: ?>
            <span class="bg-red-100 text-red-800 text-xs font-medium px-2.5 py-1 rounded border border-red-400 dark:bg-red-900 dark:text-red-300 animate-pulse">Lengkapi Profil</span>
        <?php endif; ?>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5 flex flex-col justify-between dark:bg-gray-800 dark:border-gray-700">
            <div class="flex justify-between items-start mb-2">
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Omzet Kotor</p>
            </div>
            <div>
                <h3 class="text-3xl font-extrabold text-gray-900 dark:text-white mb-1">Rp <?= number_format($total_revenue ?? 0, 0, ',', '.') ?></h3>
                <p class="text-xs text-gray-500 dark:text-gray-400">Pendapatan Cabang</p>
            </div>
        </div>

        <div class="bg-white border-2 border-green-500 rounded-xl shadow-sm p-5 flex flex-col justify-between dark:bg-gray-800 dark:border-green-600">
            <div class="flex justify-between items-start mb-2">
                <p class="text-sm font-bold text-green-600 dark:text-green-400">Bagi Hasil (40%)</p>
                <span class="bg-green-100 text-green-800 text-xs font-semibold px-2 py-0.5 rounded dark:bg-green-900/30 dark:text-green-400">
                    Mitra
                </span>
            </div>
            <div>
                <h3 class="text-3xl font-black text-green-600 dark:text-green-400 mb-1">Rp <?= number_format($mitra_share ?? 0, 0, ',', '.') ?></h3>
                <p class="text-xs text-green-600/70 dark:text-green-400/70">Pencairan Bulan Ini</p>
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5 flex flex-col justify-between dark:bg-gray-800 dark:border-gray-700">
            <div class="flex justify-between items-start mb-2">
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Transaksi</p>
            </div>
            <div>
                <h3 class="text-3xl font-extrabold text-gray-900 dark:text-white mb-1"><?= $total_transactions ?? 0 ?> <span class="text-base font-medium text-gray-500">Sesi</span></h3>
                <p class="text-xs text-gray-500 dark:text-gray-400">Penyewaan Berhasil</p>
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5 flex flex-col justify-between dark:bg-gray-800 dark:border-gray-700">
            <div class="flex justify-between items-start mb-2">
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Sesi Aktif</p>
                <span class="bg-red-100 text-red-800 text-xs font-bold px-2 py-0.5 rounded border border-red-400 dark:bg-red-900 dark:text-red-300">
                    LIVE
                </span>
            </div>
            <div>
                <h3 class="text-3xl font-extrabold text-gray-900 dark:text-white mb-1 flex items-center gap-3">
                    <?= $active_sessions ?? 0 ?>
                    <?php if(($active_sessions ?? 0) > 0): ?>
                        <span class="flex h-3 w-3 relative">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-3 w-3 bg-red-500"></span>
                        </span>
                    <?php endif; ?>
                </h3>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">PlayStation Sedang Digunakan</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        <div class="lg:col-span-2 p-6 bg-white border border-gray-200 rounded-lg shadow-sm dark:border-gray-700 dark:bg-gray-800">
            <h3 class="mb-4 text-lg font-bold text-gray-900 dark:text-white">Grafik Omzet Cabang (<?= date('Y') ?>)</h3>
            <div class="relative w-full h-72">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

        <div class="p-6 bg-white border border-gray-200 rounded-lg shadow-sm dark:border-gray-700 dark:bg-gray-800">
            <h3 class="mb-4 text-lg font-bold text-gray-900 dark:text-white">Transaksi Terakhir</h3>
            <div class="space-y-4 overflow-y-auto max-h-[300px] pr-2">
                <?php if(!empty($transactions)): ?>
                    <?php foreach(array_slice($transactions, 0, 5) as $trx): ?>
                        <div class="flex justify-between items-center pb-4 border-b dark:border-gray-700 last:border-0 last:pb-0">
                            <div>
                                <p class="text-sm font-bold text-gray-900 dark:text-white">#<?= esc($trx['booking_code']) ?></p>
                                <p class="text-xs text-gray-500"><?= date('d M, H:i', strtotime($trx['created_at'])) ?> • <span class="uppercase text-indigo-400"><?= esc($trx['package']) ?></span></p>
                            </div>
                            <div class="text-sm font-bold text-green-500">
                                + Rp <?= number_format($trx['total_price'], 0, ',', '.') ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-center text-sm text-gray-500 py-4">Belum ada transaksi.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div id="profil-cabang" class="p-6 bg-white border border-gray-200 rounded-lg shadow-sm dark:border-gray-700 dark:bg-gray-800 mb-10">
        <div class="mb-6">
            <h3 class="text-xl font-bold text-gray-900 dark:text-white flex items-center gap-2">
                <i class="fa-solid fa-store text-indigo-500"></i> Etalase Profil Cabang
            </h3>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Lengkapi data ini agar cabangmu muncul di halaman utama WARDA saat pengunjung mencari lokasi main terdekat.</p>
        </div>

        <form action="<?= base_url('dashboard_mitra/update_profile') ?>" method="POST" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= $mitra_info['id'] ?>">

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="col-span-1">
                    <label class="block mb-2 text-sm font-bold text-gray-900 dark:text-white">Foto Tempat (Bisa Pilih Banyak)</label>
                    
                    <?php 
                        $photos = json_decode($mitra_info['photo'] ?? '[]');
                        if (!is_array($photos) && !empty($mitra_info['photo'])) {
                            $photos = [$mitra_info['photo']]; 
                        }
                    ?>
                    <?php if(!empty($photos)): ?>
                        <div class="grid grid-cols-2 gap-2 mb-3">
                            <?php foreach($photos as $foto): ?>
                                <div class="relative h-24 rounded-lg overflow-hidden border border-gray-600 shadow-sm group">
                                    <img src="<?= base_url('uploads/mitra/' . $foto) ?>" class="w-full h-full object-cover group-hover:scale-110 transition duration-300">
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <div class="flex items-center justify-center w-full">
                        <label for="dropzone-file" class="flex flex-col items-center justify-center w-full h-24 border-2 border-indigo-300 border-dashed rounded-lg cursor-pointer bg-indigo-50/50 dark:hover:bg-gray-800 dark:bg-gray-700 hover:bg-indigo-50 dark:border-gray-600 dark:hover:border-indigo-500 transition">
                            <div id="upload-text" class="flex flex-col items-center justify-center pt-5 pb-6 text-center px-2">
                                <i class="fa-solid fa-images text-2xl text-indigo-500 mb-1"></i>
                                <p class="text-xs text-gray-500 dark:text-gray-400 font-semibold">Klik untuk pilih foto baru</p>
                            </div>
                            <input id="dropzone-file" type="file" name="photo[]" multiple class="hidden" accept="image/*" />
                        </label>
                    </div>
                    <p class="text-[10px] text-gray-400 mt-1.5 italic">*Tahan tombol CTRL/Shift untuk memilih beberapa foto sekaligus di komputer. Upload baru menggantikan foto lama.</p>
                </div>

                <div class="col-span-2 space-y-4">
                    <div>
                        <label class="block mb-2 text-sm font-bold text-gray-900 dark:text-white">Alamat Lengkap Lokasi</label>
                        <textarea name="address" rows="2" required class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white" placeholder="Masukkan detail jalan, RT/RW, atau patokan lokasi..."><?= esc($mitra_info['address'] ?? '') ?></textarea>
                    </div>

                    <div>
                        <label class="block mb-2 text-sm font-bold text-gray-900 dark:text-white">Deskripsi Cabang</label>
                        <textarea name="description" rows="3" required class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white" placeholder="Contoh: Warkop asik dengan fasilitas WiFi gratis, kopi murah..."><?= esc($mitra_info['description']) ?></textarea>
                    </div>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block mb-2 text-sm font-bold text-gray-900 dark:text-white">Konsol yang Tersedia</label>
                            <?php $ps_avail = explode(', ', $mitra_info['ps_available'] ?? ''); ?>
                            <div class="flex gap-4 mt-2">
                                <label class="flex items-center text-sm dark:text-gray-300">
                                    <input type="checkbox" name="ps_available[]" value="PS3" <?= in_array('PS3', $ps_avail) ? 'checked' : '' ?> class="w-4 h-4 text-indigo-600 bg-gray-100 border-gray-300 rounded dark:bg-gray-700 dark:border-gray-600">
                                    <span class="ml-2">PS 3</span>
                                </label>
                                <label class="flex items-center text-sm dark:text-gray-300">
                                    <input type="checkbox" name="ps_available[]" value="PS4" <?= in_array('PS4', $ps_avail) ? 'checked' : '' ?> class="w-4 h-4 text-indigo-600 bg-gray-100 border-gray-300 rounded dark:bg-gray-700 dark:border-gray-600">
                                    <span class="ml-2">PS 4</span>
                                </label>
                                <label class="flex items-center text-sm dark:text-gray-300">
                                    <input type="checkbox" name="ps_available[]" value="PS5" <?= in_array('PS5', $ps_avail) ? 'checked' : '' ?> class="w-4 h-4 text-indigo-600 bg-gray-100 border-gray-300 rounded dark:bg-gray-700 dark:border-gray-600">
                                    <span class="ml-2">PS 5</span>
                                </label>
                            </div>
                        </div>
                        
                        <div>
                            <label class="block mb-2 text-sm font-bold text-gray-900 dark:text-white">Titik Koordinat / Link Maps</label>
                            <input type="url" name="gmaps_link" value="<?= esc($mitra_info['gmaps_link']) ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white" placeholder="Contoh: https://maps.app.goo.gl/...">
                        </div>
                    </div>

                    <div class="border-t border-gray-200 dark:border-gray-700 pt-5 mt-4">
                        <h4 class="mb-4 text-base font-bold text-gray-900 dark:text-white flex items-center gap-2">
                            <i class="fa-solid fa-building-columns text-indigo-500"></i> Informasi Rekening Pencairan
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block mb-2 text-xs font-bold text-gray-900 dark:text-white">Bank / e-Wallet</label>
                                <input type="text" name="bank_name" value="<?= esc($mitra_info['bank_name'] ?? '') ?>" required class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white">
                            </div>
                            <div>
                                <label class="block mb-2 text-xs font-bold text-gray-900 dark:text-white">Nomor Rekening</label>
                                <input type="number" name="bank_account_number" value="<?= esc($mitra_info['bank_account_number'] ?? '') ?>" required class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white">
                            </div>
                            <div>
                                <label class="block mb-2 text-xs font-bold text-gray-900 dark:text-white">Atas Nama</label>
                                <input type="text" name="bank_account_name" value="<?= esc($mitra_info['bank_account_name'] ?? '') ?>" required class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white">
                            </div>
                        </div>
                    </div>
                    <div class="pt-4">
                        <button type="submit" class="w-full sm:w-auto text-white bg-indigo-600 hover:bg-indigo-700 font-bold rounded-lg text-sm px-8 py-3 dark:bg-indigo-600 shadow-lg shadow-indigo-500/30">
                            <i class="fa-solid fa-floppy-disk mr-2"></i> Simpan & Perbarui
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const ctx = document.getElementById('revenueChart').getContext('2d');
    const chartData = <?= $chart_data ?>;
    let gradient = ctx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(99, 102, 241, 0.5)'); 
    gradient.addColorStop(1, 'rgba(99, 102, 241, 0)');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
            datasets: [{ label: 'Omzet Kotor', data: chartData, borderColor: '#6366f1', backgroundColor: gradient, borderWidth: 2, pointBackgroundColor: '#ffffff', pointBorderColor: '#6366f1', fill: true, tension: 0.4 }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, grid: { color: 'rgba(255, 255, 255, 0.1)', drawBorder: false }, ticks: { color: '#9ca3af', callback: function(value) { return 'Rp ' + (value/1000) + 'k'; } } }, x: { grid: { display: false, drawBorder: false }, ticks: { color: '#9ca3af' } } } }
    });
});

document.getElementById('dropzone-file').addEventListener('change', function(e) {
    let fileCount = e.target.files.length;
    let textContainer = document.getElementById('upload-text');
    if(fileCount > 0) {
        textContainer.innerHTML = `<i class="fa-solid fa-circle-check text-2xl text-green-500 mb-1"></i><p class="text-sm text-green-600 dark:text-green-400 font-bold">${fileCount} Foto Dipilih</p>`;
    }
});
</script>
<?= $this->endSection() ?>