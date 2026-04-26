<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Lokasi Cabang | WARDA Playstation') ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-900 text-white font-sans">

    <nav class="bg-gray-900 border-b border-gray-800 p-4">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <a href="<?= base_url('/') ?>" class="flex items-center gap-2">
                <i class="fa-solid fa-gamepad text-indigo-500 text-3xl"></i>
                <span class="text-xl font-bold">WARDA <br><span class="text-sm font-normal text-gray-400">PLAYSTATION</span></span>
            </a>
            <div class="hidden md:flex gap-6 font-semibold">
                <a href="<?= base_url('/') ?>" class="hover:text-indigo-400">BERANDA</a>
                <a href="<?= base_url('/lokasi-cabang') ?>" class="text-indigo-500">LOKASI CABANG</a>
                <a href="<?= base_url('/harga') ?>" class="hover:text-indigo-400">HARGA / SEWA</a>
            </div>
            <a href="<?= base_url('/login') ?>" class="bg-indigo-600 px-5 py-2 rounded font-bold hover:bg-indigo-700">LOGIN</a>
        </div>
    </nav>

    <div class="pt-16 pb-10 px-4 text-center">
        <h1 class="text-4xl md:text-5xl font-black mb-4">Temukan <span class="text-indigo-500">WARDA</span> Terdekat!</h1>
        <p class="text-gray-400 max-w-2xl mx-auto">Kami terus berkembang! Temukan mitra cabang Warda PlayStation terdekat di kota Anda. Fasilitas nyaman, game update, dan siap melayani Anda.</p>
    </div>

    <div class="max-w-7xl mx-auto px-4 pb-20">
        <?php if(empty($mitra_list)): ?>
            <div class="text-center py-20">
                <i class="fa-solid fa-store-slash text-6xl text-gray-600 mb-4"></i>
                <h3 class="text-2xl font-bold text-gray-300">Belum ada cabang yang tersedia</h3>
                <p class="text-gray-500 mt-2">Jadilah yang pertama membuka kemitraan bersama kami!</p>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                
                <?php foreach($mitra_list as $m): ?>
                    
                    <?php 
                        $photos = json_decode($m['photo'] ?? '[]');
                        if (!is_array($photos) && !empty($m['photo'])) $photos = [$m['photo']];
                        $thumbnail = !empty($photos) ? base_url('uploads/mitra/' . $photos[0]) : 'https://via.placeholder.com/400x250?text=No+Image';
                    ?>

                    <div class="bg-gray-800 rounded-xl overflow-hidden shadow-lg border border-gray-700 hover:border-indigo-500 transition duration-300 flex flex-col">
                        <div class="h-56 overflow-hidden relative">
                            <img src="<?= $thumbnail ?>" alt="Foto Cabang" class="w-full h-full object-cover hover:scale-110 transition duration-500">
                            <div class="absolute top-3 right-3 bg-green-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow-md">
                                <i class="fa-solid fa-check-circle"></i> Mitra Resmi
                            </div>
                        </div>

                        <div class="p-6 flex flex-col flex-grow">
                            <h3 class="text-2xl font-bold text-white mb-1">Warda PS - <?= esc($m['name']) ?></h3>
                            <p class="text-gray-400 text-sm mb-4 line-clamp-2"><i class="fa-solid fa-map-location-dot text-indigo-400 mr-1"></i> <?= esc($m['address'] ?? 'Alamat belum dilengkapi') ?></p>
                            
                            <div class="mb-4">
                                <p class="text-sm text-gray-300 italic mb-3">"<?= esc($m['description']) ?>"</p>
                                
                                <div class="flex flex-wrap gap-2">
                                    <?php $konsols = explode(', ', $m['ps_available']); ?>
                                    <?php foreach($konsols as $k): ?>
                                        <span class="bg-gray-700 text-indigo-300 text-xs font-semibold px-2.5 py-0.5 rounded border border-gray-600">
                                            <i class="fa-solid fa-gamepad mr-1"></i> <?= esc($k) ?>
                                        </span>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <div class="mt-auto pt-4 border-t border-gray-700 flex gap-3">
                                <?php if(!empty($m['gmaps_link'])): ?>
                                    <a href="<?= esc($m['gmaps_link']) ?>" target="_blank" class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white text-center font-bold py-2 px-4 rounded transition">
                                        <i class="fa-solid fa-location-arrow"></i> Buka Maps
                                    </a>
                                <?php else: ?>
                                    <button disabled class="flex-1 bg-gray-700 text-gray-500 text-center font-bold py-2 px-4 rounded cursor-not-allowed">
                                        Maps Belum Tersedia
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>

            </div>
        <?php endif; ?>
    </div>

</body>
</html>