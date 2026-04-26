<?= $this->extend('backend/template/layout') ?>
<?= $this->section('navbar') ?>
<?= view('backend/template/navbar') ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="bg-gray-900 py-24 sm:py-32 min-h-screen">
    <div class="mx-auto max-w-2xl text-center">
        <h2 class="text-4xl font-extrabold tracking-tight text-white sm:text-6xl">
            Pesan Konsol Sekarang!
        </h2>
        <p class="mt-4 text-lg leading-8 text-gray-300">
            Isi detail di bawah ini untuk mengamankan unit PlayStation pilihan Anda.
        </p>
    </div>
    
    <div class="mx-auto mt-16 max-w-xl sm:mt-20 bg-gray-800 p-8 rounded-lg shadow-xl">
        <form action="#" method="POST" class="space-y-6">
            <div>
                <label for="nama" class="block text-sm font-medium leading-6 text-white">Nama Lengkap</label>
                <div class="mt-2">
                    <input type="text" name="nama" id="nama" required class="block w-full rounded-md border-0 bg-white/5 py-1.5 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-inset focus:ring-blue-500 sm:text-sm sm:leading-6 p-2">
                </div>
            </div>
            
            <div>
                <label for="konsol" class="block text-sm font-medium leading-6 text-white">Pilih Konsol</label>
                <div class="mt-2">
                    <select id="konsol" name="konsol" required class="block w-full rounded-md border-0 bg-white/5 py-1.5 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-inset focus:ring-blue-500 sm:text-sm sm:leading-6 p-2">
                        <option value="PS3">PlayStation 3 (PS3)</option>
                        <option value="PS4" selected>PlayStation 4 (PS4)</option>
                        <option value="PS5">PlayStation 5 (PS5)</option>
                    </select>
                </div>
            </div>

            <div>
                <label for="durasi" class="block text-sm font-medium leading-6 text-white">Durasi Sewa (Jam)</label>
                <div class="mt-2">
                    <input type="number" name="durasi" id="durasi" min="1" required class="block w-full rounded-md border-0 bg-white/5 py-1.5 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-inset focus:ring-blue-500 sm:text-sm sm:leading-6 p-2">
                </div>
            </div>
            
            <button type="submit" class="w-full rounded-md bg-blue-600 px-3.5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 transition-colors">
                Konfirmasi Booking
            </button>
        </form>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('footer') ?>
    <?= view('backend/template/footer') ?>
<?= $this->endSection() ?>