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

<div class="w-full p-4">
    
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
            <span class="bg-red-100 text-red-800 text-xs font-medium px-2.5 py-1 rounded border border-red-400 dark:bg-red-900 dark:text-red-300 animate-pulse">Lengkapi Profil Agar Tampil</span>
        <?php endif; ?>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="p-5 bg-white border border-gray-200 rounded-lg shadow-sm dark:border-gray-700 dark:bg-gray-800">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-xs font-normal text-gray-500 dark:text-gray-400 uppercase tracking-wider">Omzet Kotor</h3>
            </div>
            <div class="text-2xl font-bold text-gray-900 dark:text-white">Rp <?= number_format($total_revenue ?? 0, 0, ',', '.') ?></div>
        </div>

        <div class="p-5 bg-white border-2 border-green-500 rounded-lg shadow-md dark:border-green-600 dark:bg-gray-800">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-xs font-bold text-green-600 dark:text-green-400 uppercase tracking-wider">Bagi Hasil (40%)</h3>
            </div>
            <div class="text-2xl font-black text-green-600 dark:text-green-400">Rp <?= number_format($mitra_share ?? 0, 0, ',', '.') ?></div>
        </div>

        <div class="p-5 bg-white border border-gray-200 rounded-lg shadow-sm dark:border-gray-700 dark:bg-gray-800">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-xs font-normal text-gray-500 dark:text-gray-400 uppercase tracking-wider">Total Transaksi</h3>
            </div>
            <div class="text-2xl font-bold text-gray-900 dark:text-white"><?= $total_transactions ?? 0 ?> <span class="text-sm font-normal text-gray-500">Sesi</span></div>
        </div>

        <div class="p-5 bg-white border border-gray-200 rounded-lg shadow-sm dark:border-gray-700 dark:bg-gray-800">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-xs font-normal text-gray-500 dark:text-gray-400 uppercase tracking-wider">Sesi Aktif</h3>
                <span class="bg-red-100 text-red-800 text-[10px] font-bold px-2 py-0.5 rounded border border-red-400 dark:bg-red-900 dark:text-red-300">LIVE</span>
            </div>
            <div class="text-2xl font-bold text-gray-900 dark:text-white flex items-center gap-2">
                <?= $active_sessions ?? 0 ?> 
                <?php if($active_sessions > 0): ?><span class="w-3 h-3 bg-red-500 rounded-full animate-ping"></span><?php endif; ?>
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
                            <div class="flex gap-4">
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
                            <p class="text-[10px] text-gray-500 mt-1">Buka lokasi Anda di Google Maps, klik <b>Share/Bagikan</b>, lalu salin link-nya ke sini.</p>
                        </div>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="text-white bg-indigo-600 hover:bg-indigo-700 focus:ring-4 focus:outline-none focus:ring-indigo-300 font-bold rounded-lg text-sm px-5 py-2.5 text-center dark:bg-indigo-600 dark:hover:bg-indigo-700 dark:focus:ring-indigo-800 shadow-lg shadow-indigo-500/30">Simpan & Publikasikan</button>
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
            datasets: [{
                label: 'Omzet Kotor',
                data: chartData,
                borderColor: '#6366f1',
                backgroundColor: gradient,
                borderWidth: 2,
                pointBackgroundColor: '#ffffff',
                pointBorderColor: '#6366f1',
                pointBorderWidth: 2,
                pointRadius: 4,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(255, 255, 255, 0.1)', drawBorder: false },
                    ticks: { color: '#9ca3af', callback: function(value) { return 'Rp ' + (value/1000) + 'k'; } }
                },
                x: {
                    grid: { display: false, drawBorder: false },
                    ticks: { color: '#9ca3af' }
                }
            }
        }
    });
});
</script>

<script>
document.getElementById('dropzone-file').addEventListener('change', function(e) {
    let fileCount = e.target.files.length;
    let textContainer = document.getElementById('upload-text');
    
    if(fileCount > 0) {
        textContainer.innerHTML = `
            <i class="fa-solid fa-circle-check text-2xl text-green-500 mb-1"></i>
            <p class="text-sm text-green-600 dark:text-green-400 font-bold">${fileCount} Foto Dipilih</p>
            <p class="text-[10px] text-gray-500">Klik 'Simpan & Publikasikan' di bawah</p>
        `;
    }
});
</script>

<?= $this->endSection() ?>