<?= $this->extend('backend/template/layout') ?>

<?= $this->section('navbar') ?>
    <?= view('backend/template/navbar') ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />

<style>
    /* Styling untuk Container Hero */
    .hero-container {
        position: relative;
        overflow: hidden; 
        min-height: 100vh;
        background-color: #111827; 
        padding-top: 100px; 
    }

    /* Styling untuk Video Background */
    #video-background {
        position: absolute;
        top: 50%;
        left: 50%;
        min-width: 100%;
        min-height: 100%;
        width: auto;
        height: auto;
        z-index: 0; 
        transform: translate(-50%, -50%);
        object-fit: cover; 
        filter: brightness(50%); 
    }

    /* Styling untuk konten di atas video */
    .hero-content {
        position: relative;
        z-index: 10; 
    }

    /* Kelas untuk animasi fade-in & slide-in awal */
    .animate-initial-load {
        opacity: 0;
        transform: translateY(20px);
        transition: opacity 1s ease-out, transform 1s ease-out;
    }

    /* Kelas ketika animasi sudah selesai */
    .animate-loaded {
        opacity: 1;
        transform: translateY(0);
    }
    
    /* Modifikasi panah Swiper agar lebih kecil dan rapi */
    .swiper-button-next:after, .swiper-button-prev:after {
        font-size: 14px !important;
        font-weight: bold;
    }
</style>

<?php if (session()->getFlashdata('success')): ?>
<div id="alert-success" class="fixed top-24 right-5 z-50 bg-green-500 border border-green-600 text-white px-4 py-3 rounded-lg shadow-lg flex items-center gap-3 animate-initial-load animate-loaded">
    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
    <span><?= session()->getFlashdata('success') ?></span>
    <button onclick="document.getElementById('alert-success').style.display='none'" class="ml-auto text-white hover:text-gray-200">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
    </button>
</div>
<?php endif; ?>

<section>
    <section class="relative h-screen flex items-center justify-center text-center overflow-hidden">
        <video class="absolute top-0 left-0 w-full h-full object-cover z-[-1]" autoplay loop muted playsinline>
            <source src="<?= base_url('img/ps.mp4') ?>" type="video/mp4">
            Your browser does not support the video tag.
        </video>
        <div class="absolute top-0 left-0 w-full h-full bg-black/60"></div>
        <div class="hero-content max-w-screen-xl px-4 py-8 mx-auto lg:py-16"> 
        <div class="place-self-center w-full text-center"> 
            <h1 class="max-w-2xl mx-auto mb-4 text-4xl font-extrabold tracking-tight leading-none md:text-5xl xl:text-6xl text-white animate-initial-load" data-delay="0">
               <span class="text-green-700">Selamat</span>
               <span class="text-red-700">Datang</span>
               <span class="text-white">Di</span>
               <span class="text-blue-700">Warda</span>
               <span class="text-pink-700">PlayStation</span>
            </h1>
            <p class="mt-2 text-m font-semibold tracking-tight text-balance text-white sm:text-xl">Kami menyediakan PS 3/4/5 dan tempat kami telah hadir fitur Booking!</p>
            <div class="flex flex-col mt-6 space-y-4 sm:flex-row sm:justify-center sm:space-y-0 sm:space-x-4 animate-on-load" style="animation-delay: 0.8s;">
                <a href="/login" class="inline-flex items-center justify-center px-5 py-3 mr-3 text-base font-medium text-center text-white rounded-lg bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 dark:focus:ring-primary-900">
                LOGIN
                <svg class="w-5 h-5 ml-2 -mr-1" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
            </a>
            </div>
        </div>
    </section>
</section>

<section 
    class="relative isolate overflow-hidden px-6 py-24 sm:py-32 lg:px-8"
    style="
    background-image: url('<?= base_url('img/Ps4 .jpeg'); ?>');
        background-size: cover;
        background-position: center;">
    <div class="absolute inset-0 -z-10 bg-gray-900/80"></div>
    
    <div class="mx-auto max-w-2xl lg:max-w-4xl relative z-10">
        <img src="<?= base_url('img/6.png'); ?>" alt="" class="mx-auto h-12" />
        <figure class="mt-10">
            <blockquote class="text-center text-xl/8 font-semibold text-white sm:text-2xl/9">
                <p>"Bermain PlayStation tidak harus layar hijau!"</p>
            </blockquote>
            <figcaption class="mt-10">
                <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80" alt="" class="mx-auto size-10 rounded-full" />
                <div class="mt-4 flex items-center justify-center space-x-3 text-base">
                    <div class="font-semibold text-white">Udin Petot</div>
                    <svg viewBox="0 0 2 2" width="3" height="3" aria-hidden="true" class="fill-white">
                        <circle r="1" cx="1" cy="1" />
                    </svg>
                    <div class="text-gray-400">CEO of WARDA</div>
                </div>
            </figcaption>
        </figure>
    </div>
</section>

<div class="relative isolate bg-gray-900 px-6 py-24 sm:py-32 lg:px-8">
    <div aria-hidden="true" class="absolute inset-x-0 -top-3 -z-10 transform-gpu overflow-hidden px-36 blur-3xl">
        <div class="mx-auto aspect-1155/678 w-288.75 bg-gradient-to-tr from-[#ff80b5] to-[#9089fc] opacity-20"></div>
    </div>
    
    <div class="mx-auto max-w-4xl text-center">
        <h2 class="text-base/7 font-semibold text-indigo-400">PILIHAN PAKET</h2>
        <p class="mt-2 text-5xl font-semibold tracking-tight text-balance text-white sm:text-6xl">Pilih Paket Bermain Terbaikmu</p>
    </div>
    <p class="mx-auto mt-6 max-w-2xl text-center text-lg font-medium text-pretty text-gray-400 sm:text-xl/8">Nikmati pengalaman bermain game terbaik dengan harga terjangkau dan fitur lengkap.</p>
    
    <div class="mx-auto mt-16 grid max-w-lg grid-cols-1 items-center gap-y-6 sm:mt-20 sm:gap-y-0 lg:max-w-4xl lg:grid-cols-2">
        
        <div class="rounded-3xl bg-white/5 p-8 ring-1 ring-white/10 sm:mx-8 sm:p-10 lg:mx-0 lg:rounded-r-none lg:rounded-l-3xl">
            <h3 id="tier-personal" class="text-base/7 font-semibold text-indigo-400">Paket Personal</h3>
            <p class="mt-4 flex items-baseline gap-x-2">
                <span class="text-5xl font-semibold tracking-tight text-white">Rp 15k</span>
                <span class="text-base text-gray-400">/jam</span>
            </p>
            <p class="mt-6 text-base/7 text-gray-300">Pilihan sempurna untuk sesi bermain solo yang tenang dan fokus.</p>
            <ul role="list" class="mt-8 space-y-3 text-sm/6 text-gray-300 sm:mt-10">
                <li class="flex gap-x-3">
                    <svg class="h-6 w-5 flex-none text-indigo-400" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" /></svg>
                    1 Stik Controller
                </li>
                <li class="flex gap-x-3">
                    <svg class="h-6 w-5 flex-none text-indigo-400" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" /></svg>
                    Akses ke semua game
                </li>
            </ul>
            <a href="/login" aria-describedby="tier-personal" class="mt-8 block rounded-md bg-white/10 px-3.5 py-2.5 text-center text-sm font-semibold text-white hover:bg-white/20 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white/75 sm:mt-10">Pesan Sekarang</a>
        </div>

        <div class="relative rounded-3xl bg-gray-800 p-8 ring-1 ring-white/10 sm:p-10 lg:rounded-l-none lg:rounded-r-3xl">
            <h3 id="tier-bareng" class="text-base/7 font-semibold text-indigo-400">Paket Bareng/Grup</h3>
            <p class="mt-4 flex items-baseline gap-x-2">
                <span class="text-5xl font-semibold tracking-tight text-white">Rp 25k</span>
                <span class="text-base text-gray-400">/jam</span>
            </p>
            <p class="mt-6 text-base/7 text-gray-300">Pilihan terbaik untuk main berdua atau rame-rame bersama temanmu!</p>
            <ul role="list" class="mt-8 space-y-3 text-sm/6 text-gray-300 sm:mt-10">
                <li class="flex gap-x-3">
                    <svg class="h-6 w-5 flex-none text-indigo-400" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" /></svg>
                    Hingga 4 Stik Controller
                </li>
                <li class="flex gap-x-3">
                    <svg class="h-6 w-5 flex-none text-indigo-400" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" /></svg>
                    Prioritas Booking Online
                </li>
            </ul>
            <a href="/login" aria-describedby="tier-bareng" class="mt-8 block rounded-md bg-indigo-500 px-3.5 py-2.5 text-center text-sm font-semibold text-white hover:bg-indigo-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500 sm:mt-10">Pesan Sekarang</a>
        </div>
    </div>
</div>

<section id="turnamen" class="py-24 bg-gray-900 border-t border-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-extrabold text-white sm:text-4xl">Turnamen Mendatang</h2>
            <p class="mt-4 text-lg text-gray-400">Jadilah juara dan menangkan total hadiah jutaan rupiah setiap bulannya!</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            <?php if(!empty($tournaments)): ?>
                <?php foreach($tournaments as $t): ?>
                    <?php 
                        $imgUrl = !empty($t['image']) ? base_url('uploads/tournaments/' . $t['image']) : 'https://via.placeholder.com/600x400/4f46e5/ffffff?text=Turnamen';
                        $today = date('Y-m-d');
                        $isRegOpen = true;
                        $btnText = 'Daftar Sekarang';
                        $btnClass = 'bg-indigo-600 hover:bg-indigo-500 shadow-indigo-600/20';

                        // Logika Cerdas Tombol Pendaftaran
                        if (!empty($t['registration_end']) && $today > $t['registration_end']) {
                            $isRegOpen = false;
                            $btnText = 'Pendaftaran Ditutup';
                            $btnClass = 'bg-gray-600 cursor-not-allowed';
                        } elseif ($t['current_slots'] >= $t['max_slots']) {
                            $isRegOpen = false;
                            $btnText = 'Slot Penuh';
                            $btnClass = 'bg-red-600 cursor-not-allowed';
                        }
                    ?>
                    <div class="bg-gray-800 rounded-2xl overflow-hidden border border-indigo-500/30 hover:border-indigo-500 transition duration-300 shadow-xl group flex flex-col">
                        <div class="relative h-48 bg-gray-700 overflow-hidden flex items-center justify-center shrink-0">
                            <img src="<?= $imgUrl ?>" alt="<?= esc($t['title']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            <div class="absolute top-4 right-4 bg-indigo-600 text-white text-[10px] uppercase tracking-wider font-bold px-3 py-1.5 rounded-md shadow-lg">
                                <?= esc($t['game_title']) ?>
                            </div>
                        </div>
                        <div class="p-5 flex-1 flex flex-col">
                            <h3 class="text-xl font-bold text-white mb-3 line-clamp-1"><?= esc($t['title']) ?></h3>
                            
                            <div class="bg-gray-900/50 border border-gray-700 rounded-xl p-3 mb-4 space-y-2">
                                <div class="flex items-center text-xs text-gray-400">
                                    <i class="fa-solid fa-pen-to-square w-4 mr-2 text-indigo-400"></i>
                                    <span>Pendaftaran: <strong class="text-gray-200"><?= !empty($t['registration_start']) ? date('d M', strtotime($t['registration_start'])) . ' - ' . date('d M Y', strtotime($t['registration_end'])) : 'TBA' ?></strong></span>
                                </div>
                                <div class="flex items-center text-xs text-gray-400">
                                    <i class="fa-solid fa-flag-checkered w-4 mr-2 text-green-400"></i>
                                    <span>Kick-Off Event: <strong class="text-white"><?= date('d M Y', strtotime($t['event_date'])) ?></strong></span>
                                </div>
                            </div>
                            
                            <div class="flex items-center justify-between px-2 mb-4">
                                <div>
                                    <p class="text-[10px] text-gray-500 uppercase tracking-wider mb-1">Prize Pool</p>
                                    <p class="text-sm font-bold text-yellow-500">Rp <?= number_format($t['prize_pool'], 0, ',', '.') ?></p>
                                </div>
                                <div class="text-right">
                                    <p class="text-[10px] text-gray-500 uppercase tracking-wider mb-1">Slot Tersedia</p>
                                    <p class="text-sm font-bold text-blue-400"><?= esc($t['current_slots']) ?> / <?= esc($t['max_slots']) ?> Tim</p>
                                </div>
                            </div>
                            
                            <?php if(!empty($t['matches'])): ?>
                                <div class="mb-5 flex-1">
                                    <h4 class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2 flex items-center justify-center gap-1.5 border-b border-gray-700 pb-2">
                                        <span class="w-1.5 h-1.5 rounded-full bg-red-500 animate-pulse"></span> MATCH SCHEDULE & SCORE
                                    </h4>
                                    <div class="space-y-2 max-h-32 overflow-y-auto pr-1" style="scrollbar-width: thin; scrollbar-color: #4b5563 #1f2937;">
                                        <?php foreach($t['matches'] as $m): ?>
                                            <div class="bg-gray-900 border <?= $m['status'] == 'completed' ? 'border-green-500/30' : 'border-gray-700' ?> rounded-lg p-2 transition hover:bg-gray-800">
                                                <div class="text-[9px] text-gray-500 text-center font-bold uppercase tracking-wider mb-1">Match <?= $m['match_number'] ?> <?= $m['status'] == 'completed' ? '<span class="text-green-500">(Selesai)</span>' : '' ?></div>
                                                
                                                <div class="flex items-center justify-between text-xs">
                                                    <div class="w-[40%] text-right font-bold truncate <?= $m['winner_id'] == $m['player1_id'] ? 'text-white' : 'text-gray-400' ?>">
                                                        <?= esc($m['team1'] ?? 'TBA') ?>
                                                    </div>
                                                    
                                                    <div class="w-[20%] flex justify-center items-center gap-1">
                                                        <span class="bg-gray-800 px-1.5 py-0.5 rounded font-mono font-bold text-white"><?= $m['score1'] ?></span>
                                                        <span class="text-orange-500 text-[10px] font-black italic">VS</span>
                                                        <span class="bg-gray-800 px-1.5 py-0.5 rounded font-mono font-bold text-white"><?= $m['score2'] ?></span>
                                                    </div>
                                                    
                                                    <div class="w-[40%] text-left font-bold truncate <?= $m['winner_id'] == $m['player2_id'] ? 'text-white' : 'text-gray-400' ?>">
                                                        <?= esc($m['team2'] ?? 'TBA') ?>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="flex-1 flex flex-col items-center justify-center text-center p-4 border border-dashed border-gray-700 rounded-xl mb-5 bg-gray-800/50">
                                    <i class="fa-solid fa-sitemap text-gray-600 text-xl mb-1"></i>
                                    <p class="text-xs text-gray-500">Jadwal pertandingan akan dirilis setelah pendaftaran ditutup.</p>
                                </div>
                            <?php endif; ?>
                            
                            <a href="<?= $isRegOpen ? base_url('turnamen/daftar/' . $t['id']) : 'javascript:void(0)' ?>" 
                               class="block text-center w-full text-white font-bold py-3 rounded-xl transition shadow-lg mt-auto <?= $btnClass ?>">
                                <?= $btnText ?>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-span-1 md:col-span-2 text-center py-10 text-gray-400 border border-dashed border-gray-700 rounded-2xl h-full flex items-center justify-center">
                    Belum ada turnamen yang dijadwalkan saat ini.
                </div>
            <?php endif; ?>

            <div class="bg-gray-800 border-2 border-dashed border-gray-600 rounded-2xl overflow-hidden flex flex-col justify-center items-center p-8 text-center h-full min-h-[400px]">
                <div class="w-16 h-16 bg-gray-700 rounded-full flex items-center justify-center mb-4 text-gray-400">
                    <svg class="h-8 w-8 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-white mb-2">Turnamen Selanjutnya</h3>
                <p class="text-gray-500 text-sm">Persiapkan tim kamu untuk kompetisi Mobile Legends & eFootball mendatang!</p>
            </div>
            
        </div>
    </div>
</section>

<section id="mitra" class="py-24 bg-gray-800 relative overflow-hidden border-t border-gray-700">
    <div class="absolute top-0 left-0 w-64 h-64 bg-indigo-500/10 rounded-full blur-3xl -translate-x-1/2 -translate-y-1/2"></div>
    <div class="absolute bottom-0 right-0 w-96 h-96 bg-orange-500/10 rounded-full blur-3xl translate-x-1/3 translate-y-1/3"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="bg-gray-900 rounded-3xl border border-gray-700 shadow-2xl overflow-hidden">
            <div class="grid grid-cols-1 lg:grid-cols-5">
                
                <div class="lg:col-span-2 p-8 md:p-12 bg-gradient-to-br from-indigo-900/50 to-gray-900 flex flex-col justify-center">
                    <h2 class="text-3xl font-bold text-white mb-6">Punya Tempat Nganggur? <br><span class="text-indigo-400">Jadikan Cuan!</span></h2>
                    <p class="text-gray-400 mb-8 leading-relaxed">
                        Bergabunglah menjadi mitra <strong>WARDA Playstation</strong>. Kami sediakan konsol PS, game terbaru, dan sistem manajemen yang transparan. Kamu cukup sediakan tempat!
                    </p>
                    
                    <ul class="space-y-5">
                        <li class="flex items-start gap-4">
                            <div class="mt-1 bg-green-500/20 p-2 rounded-lg text-green-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <div>
                                <h4 class="text-white font-semibold">Bagi Hasil Adil</h4>
                                <p class="text-sm text-gray-500">Skema persentase yang menguntungkan kedua belah pihak.</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-4">
                            <div class="mt-1 bg-blue-500/20 p-2 rounded-lg text-blue-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            </div>
                            <div>
                                <h4 class="text-white font-semibold">Bebas Pusing Maintenance</h4>
                                <p class="text-sm text-gray-500">Perbaikan stik dan update game kami yang urus.</p>
                            </div>
                        </li>
                    </ul>
                </div>

                <div class="lg:col-span-3 p-8 md:p-12">
                    <h3 class="text-2xl font-bold text-white mb-2">Ajukan Kemitraan</h3>
                    <p class="text-gray-400 mb-8 text-sm">Isi data di bawah ini, tim kami akan segera menghubungi Anda.</p>

                    <?php if (session()->getFlashdata('errors')): ?>
                        <div class="mb-4 bg-red-500/20 border border-red-500 text-red-300 p-3 rounded-lg text-sm">
                            <ul class="list-disc pl-5">
                                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                                    <li><?= esc($error) ?></li>
                                <?php endforeach ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form action="<?= base_url('mitra/ajukan') ?>" method="POST" id="form-mitra">
                        <?= csrf_field() ?>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-2">Nama Lengkap</label>
                                <input type="text" name="nama" value="<?= old('nama') ?>" required class="w-full bg-gray-800 border border-gray-700 rounded-xl p-3.5 text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition placeholder-gray-600" placeholder="John Doe">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-2">No. WhatsApp</label>
                                <input type="number" name="whatsapp" value="<?= old('whatsapp') ?>" required class="w-full bg-gray-800 border border-gray-700 rounded-xl p-3.5 text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition placeholder-gray-600" placeholder="08123456789">
                            </div>
                        </div>

                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-400 mb-2">Alamat Lengkap Lokasi</label>
                            <textarea name="alamat" rows="3" required class="w-full bg-gray-800 border border-gray-700 rounded-xl p-3.5 text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition placeholder-gray-600 resize-none" placeholder="Jl. Contoh No. 123, Kelurahan, Kecamatan..."><?= old('alamat') ?></textarea>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-2">Jenis Tempat</label>
                                <select name="jenis_tempat" required class="w-full bg-gray-800 border border-gray-700 rounded-xl p-3.5 text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition appearance-none">
                                    <option value="" disabled <?= old('jenis_tempat') ? '' : 'selected' ?>>Pilih Jenis Tempat</option>
                                    <option value="Warkop / Cafe" <?= old('jenis_tempat') == 'Warkop / Cafe' ? 'selected' : '' ?>>Warkop / Kafe</option>
                                    <option value="Ruko Kosong" <?= old('jenis_tempat') == 'Ruko Kosong' ? 'selected' : '' ?>>Ruko Kosong</option>
                                    <option value="Teras Rumah" <?= old('jenis_tempat') == 'Teras Rumah' ? 'selected' : '' ?>>Teras / Garasi Rumah</option>
                                    <option value="Lainnya" <?= old('jenis_tempat') == 'Lainnya' ? 'selected' : '' ?>>Lainnya</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-2">Estimasi Luas Ruangan</label>
                                <input type="text" name="luas" value="<?= old('luas') ?>" class="w-full bg-gray-800 border border-gray-700 rounded-xl p-3.5 text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition placeholder-gray-600" placeholder="Contoh: 3x4 meter">
                            </div>
                        </div>

                        <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-4 rounded-xl transition shadow-lg shadow-indigo-600/30 flex justify-center items-center gap-2">
                            <span>Kirim Pengajuan</span>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<div id="modalLokasi" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-[60] justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full backdrop-blur-sm bg-black/60">
    <div class="relative p-4 w-full max-w-6xl max-h-full">
        <div class="relative bg-gray-900 rounded-2xl shadow-2xl border border-gray-700">
            
            <div class="flex items-center justify-between p-5 border-b border-gray-700 rounded-t">
                <h3 class="text-2xl font-bold text-white flex items-center gap-2">
                    <i class="fa-solid fa-map-location-dot text-indigo-500"></i> Cabang WARDA PlayStation
                </h3>
                <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-700 hover:text-white rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center transition" data-modal-hide="modalLokasi">
                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                    </svg>
                    <span class="sr-only">Tutup Jendela</span>
                </button>
            </div>

            <div class="p-6 space-y-4 max-h-[75vh] overflow-y-auto" style="scrollbar-width: thin; scrollbar-color: #4f46e5 #1f2937;">
                <?php if(empty($mitra_list)): ?>
                    <div class="text-center py-10">
                        <i class="fa-solid fa-store-slash text-5xl text-gray-600 mb-3"></i>
                        <h3 class="text-xl font-bold text-gray-300">Belum ada cabang yang tersedia</h3>
                    </div>
                <?php else: ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        
                        <?php foreach($mitra_list as $m): ?>
                            <?php 
                                // Parse JSON foto yang diupload
                                $photos = json_decode($m['photo'] ?? '[]');
                                if (!is_array($photos) && !empty($m['photo'])) $photos = [$m['photo']];
                                // Jika kosong, beri gambar placeholder
                                if (empty($photos)) $photos = ['https://via.placeholder.com/400x250?text=No+Image'];
                            ?>

                            <div class="bg-gray-800 rounded-xl overflow-hidden border border-gray-700 hover:border-indigo-500 transition duration-300 flex flex-col">
                                
                                <div class="swiper mitraSwiper h-48 w-full relative group bg-black">
                                    <div class="swiper-wrapper">
                                        <?php foreach($photos as $foto): ?>
                                            <?php $imgSrc = (strpos($foto, 'http') === 0) ? $foto : base_url('uploads/mitra/' . $foto); ?>
                                            <div class="swiper-slide cursor-pointer" onclick="openLightbox('<?= $imgSrc ?>')">
                                                <img src="<?= $imgSrc ?>" alt="Foto Cabang" class="w-full h-full object-cover transition duration-500 hover:scale-105 opacity-90 hover:opacity-100">
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                    <div class="swiper-pagination !bottom-1"></div>
                                    <div class="swiper-button-next !text-white opacity-0 group-hover:opacity-100 transition drop-shadow-md"></div>
                                    <div class="swiper-button-prev !text-white opacity-0 group-hover:opacity-100 transition drop-shadow-md"></div>
                                </div>

                                <div class="p-5 flex flex-col flex-grow">
                                    <h3 class="text-xl font-bold text-white mb-1"><?= esc($m['name']) ?></h3>
                                    <p class="text-gray-400 text-xs mb-3 line-clamp-2"><i class="fa-solid fa-map-pin text-indigo-400 mr-1"></i> <?= esc($m['address'] ?? 'Alamat belum dilengkapi') ?></p>
                                    
                                    <p class="text-sm text-gray-300 italic mb-3">"<?= esc($m['description']) ?>"</p>
                                    
                                    <div class="flex flex-wrap gap-1.5 mb-4">
                                        <?php $konsols = explode(', ', $m['ps_available']); ?>
                                        <?php foreach($konsols as $k): ?>
                                            <span class="bg-gray-700 text-indigo-300 text-[10px] font-semibold px-2 py-0.5 rounded border border-gray-600">
                                                <?= esc($k) ?>
                                            </span>
                                        <?php endforeach; ?>
                                    </div>

                                    <div class="mt-auto pt-3 border-t border-gray-700">
                                        <?php if(!empty($m['gmaps_link'])): ?>
                                            <a href="<?= esc($m['gmaps_link']) ?>" target="_blank" class="block w-full bg-indigo-600 hover:bg-indigo-700 text-white text-center text-sm font-bold py-2 rounded transition">
                                                <i class="fa-solid fa-location-arrow"></i> Buka Maps
                                            </a>
                                        <?php else: ?>
                                            <button disabled class="block w-full bg-gray-700 text-gray-500 text-center text-sm font-bold py-2 rounded cursor-not-allowed">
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
            
        </div>
    </div>
</div>

<div id="lightboxOverlay" class="fixed inset-0 z-[100] hidden bg-black/90 items-center justify-center p-4 backdrop-blur-sm cursor-zoom-out" onclick="closeLightbox()">
    <button class="absolute top-5 right-5 text-white text-4xl hover:text-red-500 transition">&times;</button>
    <img id="lightboxImage" src="" class="max-w-full max-h-[90vh] object-contain rounded-lg shadow-2xl" onclick="event.stopPropagation()">
</div>


<script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/1.8.1/flowbite.min.js"></script>
<script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Animasi Text Hero
        const animatedElements = document.querySelectorAll('.animate-initial-load');
        animatedElements.forEach((element) => {
            const delay = parseInt(element.getAttribute('data-delay')) || 0;
            setTimeout(() => {
                element.classList.add('animate-loaded');
            }, delay);
        });

        // Inisialisasi Swiper.js untuk foto Mitra
        var swiper = new Swiper(".mitraSwiper", {
            observer: true,           // Penting: Agar swiper bisa membaca lebar di dalam modal yang hidden
            observeParents: true,     // Penting: Agar swiper bisa membaca lebar di dalam modal yang hidden
            pagination: { 
                el: ".swiper-pagination", 
                dynamicBullets: true 
            },
            navigation: { 
                nextEl: ".swiper-button-next", 
                prevEl: ".swiper-button-prev" 
            },
            loop: false,
        });
    });

    // Fungsi Buka Tutup Detail Foto (Lightbox)
    function openLightbox(imgSrc) {
        const lightbox = document.getElementById('lightboxOverlay');
        const img = document.getElementById('lightboxImage');
        img.src = imgSrc;
        lightbox.classList.remove('hidden');
        lightbox.classList.add('flex');
    }

    function closeLightbox() {
        const lightbox = document.getElementById('lightboxOverlay');
        lightbox.classList.add('hidden');
        lightbox.classList.remove('flex');
    }
</script>
<?= $this->endSection() ?>

<?= $this->section('footer') ?>
<?= view('backend/template/footer') ?>
<?= $this->endSection() ?>