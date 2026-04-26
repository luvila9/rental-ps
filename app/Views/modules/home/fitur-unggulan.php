<?= $this->extend('backend/template/layout') ?>
<?= $this->section('navbar') ?>
<?= view('backend/template/navbar') ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />

<div class="relative isolate overflow-hidden bg-gray-900 py-24 sm:py-50 min-h-screen flex flex-col justify-center">
  <div class="mx-auto max-w-7xl px-6 lg:px-8">
    <div class="mx-auto grid max-w-2xl grid-cols-1 gap-x-8 gap-y-16 sm:gap-y-20 lg:mx-0 lg:max-w-none lg:grid-cols-2">
      
      <div class="lg:pt-4 lg:pr-8">
        <div class="lg:max-w-lg">
          <h2 class="text-base/7 font-semibold text-indigo-400">WARDA PLAYSTATION</h2>
          <p class="mt-2 text-4xl font-semibold tracking-tight text-pretty text-white sm:text-5xl">Kenapa Harus Pilih Kami?</p>
          <p class="mt-6 text-lg/8 text-gray-300">Nikmati pengalaman bermain game yang maksimal dengan berbagai layanan dan fasilitas unggulan yang kami sediakan khusus untuk Anda.</p>
          
          <dl class="mt-10 max-w-xl space-y-8 text-base/7 text-gray-400 lg:max-w-none">
            
            <div class="relative pl-9">
              <dt class="inline font-semibold text-white">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" data-slot="icon" aria-hidden="true" class="absolute top-1 left-1 size-5 text-indigo-400">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M9.529 9.943a1 1 0 0 1 .523.864 1 1 0 0 1-1.077.94l-3.238-.648a1 1 0 0 1-1.12-.992c-.08-.515.226-1.004.741-1.084l3.238.648a1 1 0 0 1 .633.864Z" clip-rule="evenodd" />
                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2H9a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h3Z" />
                  <path stroke-linecap="round" stroke-linejoin="round" d="M16 11H8" />
                </svg>
                Koleksi Game Terlengkap.
              </dt>
              <dd class="inline">Semua judul game terbaru PS 4 dan PS 5 selalu tersedia. Jangan sampai ketinggalan hype!</dd>
            </div>
            
            <div class="relative pl-9">
              <dt class="inline font-semibold text-white">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" data-slot="icon" aria-hidden="true" class="absolute top-1 left-1 size-5 text-indigo-400">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.955-8.955c.421-.42 1.107-.42 1.528 0L21.75 12m-4.5 9h-4.5m-3 0h-4.5M3 12.75l7.218 7.218a1.5 1.5 0 0 0 1.06 0L21 12.75" />
                </svg>
                Ruangan Full AC & Nyaman.
              </dt>
              <dd class="inline">Bermain tanpa gerah! Kami menyediakan kursi gaming terbaik, TV layar lebar, dan ruangan ber-AC penuh.</dd>
            </div>
            
            <div class="relative pl-9">
              <dt class="inline font-semibold text-white">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" data-slot="icon" aria-hidden="true" class="absolute top-1 left-1 size-5 text-indigo-400">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2Z" />
                </svg>
                Sistem Booking Online.
              </dt>
              <dd class="inline">Tidak perlu antri! Amankan jam dan stik favoritmu dari rumah melalui sistem pemesanan online kami.</dd>
            </div>
          </dl>
        </div>
      </div>
      
      <div class="relative flex items-center justify-center">
        <div class="relative w-full max-w-sm rounded-xl overflow-hidden shadow-xl ring-1 ring-white/10"> 
          <img 
            src="<?= base_url('img/kategori.jpeg'); ?>" 
            alt="Poster Game PlayStation" 
            class="h-full w-full object-contain" />
        </div>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('footer') ?>
<?= view('backend/template/footer') ?>

<?= $this->endSection() ?>