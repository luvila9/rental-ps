<?= $this->extend('backend/template/layout') ?>

<?= $this->section('navbar') ?>
    <?= view('backend/template/navbar') ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />

<div class="relative isolate overflow-hidden bg-gray-900 py-24 sm:py-50 min-h-screen flex flex-col justify-center">
    
    <img src="<?= base_url('img/ml.jpg'); ?>" alt="" class="absolute inset-0 -z-20 size-full object-cover object-right md:object-center" />
    
    <div class="absolute inset-0 -z-10 bg-gray-900/60 sm:bg-gray-900/50"></div>
    
    <div aria-hidden="true" class="hidden sm:absolute sm:-top-10 sm:right-1/2 sm:-z-10 sm:mr-10 sm:block sm:transform-gpu sm:blur-3xl">
        <div style="clip-path: polygon(74.1% 44.1%, 100% 61.6%, 97.5% 26.9%, 85.5% 0.1%, 80.7% 2%, 72.5% 32.5%, 60.2% 62.4%, 52.4% 68.1%, 47.5% 58.3%, 45.2% 34.5%, 27.5% 76.7%, 0.1% 64.9%, 17.9% 100%, 27.6% 76.8%, 76.1% 97.7%, 74.1% 44.1%)" class="aspect-1097/845 w-274.25 bg-linear-to-tr from-[#ff4694] to-[#776fff] opacity-30"></div>
    </div>
    
    <div class="mx-auto max-w-7xl px-6 lg:px-8 relative z-10">
        <div class="mx-auto max-w-2xl lg:mx-0">
            <h2 class="text-5xl font-semibold tracking-tight text-white sm:text-7xl drop-shadow-md">Tempat Main PS Terbaikmu</h2>
            <p class="mt-8 text-lg font-medium text-pretty text-gray-200 sm:text-xl/8 drop-shadow-sm">Kami hadir untuk memberikan pengalaman bermain PlayStation yang tak terlupakan. Nikmati koleksi game terbaru dengan konsol terawat, tempat yang nyaman, dan harga yang bersahabat.</p>
        </div>
            
            <dl class="mt-16 grid grid-cols-1 gap-8 sm:mt-20 sm:grid-cols-2 lg:grid-cols-4">
                <div class="flex flex-col-reverse gap-1">
                    <dt class="text-base/7 text-gray-300">Total Unit Konsol</dt>
                    <dd class="text-4xl font-semibold tracking-tight text-white">12</dd> </div>
                <div class="flex flex-col-reverse gap-1">
                    <dt class="text-base/7 text-gray-300">Judul Game Terbaru</dt>
                    <dd class="text-4xl font-semibold tracking-tight text-white">100+</dd> </div>
                <div class="flex flex-col-reverse gap-1">
                    <dt class="text-base/7 text-gray-300">Layanan Non-stop</dt>
                    <dd class="text-4xl font-semibold tracking-tight text-white">24/7</dd> </div>
                <div class="flex flex-col-reverse gap-1">
                    <dt class="text-base/7 text-gray-300">Rating Pelanggan</dt>
                    <dd class="text-4xl font-semibold tracking-tight text-white">5.0</dd> </div>
            </dl>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('footer') ?>
    <?= view('backend/template/footer') ?>
<?= $this->endSection() ?>