<?= $this->extend('backend/template/layout-admin') ?>

<?= $this->section('sidebar') ?>
<?= view('backend/template/sidebar') ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="w-full p-4 max-w-4xl mx-auto">
    <div class="mb-6 flex justify-between items-center">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Edit Turnamen</h2>
        <a href="<?= base_url('admin/tournaments') ?>" class="text-gray-500 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white">
            <i class="fa-solid fa-arrow-left mr-2"></i>Kembali
        </a>
    </div>

    <div class="p-6 bg-white border border-gray-200 rounded-lg shadow-sm dark:border-gray-700 dark:bg-gray-800">
        <form action="<?= base_url('admin/tournament/update/' . $tournament['id']) ?>" method="POST" enctype="multipart/form-data">
            <?= csrf_field() ?>
            
            <div class="mb-4">
                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Judul Turnamen</label>
                <input type="text" name="title" value="<?= esc($tournament['title']) ?>" required class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white">
            </div>

            <div class="mb-4">
                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Konsol / Game</label>
                <input type="text" name="game_title" value="<?= esc($tournament['game_title']) ?>" required class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Pendaftaran Dibuka</label>
                    <input type="date" name="registration_start" value="<?= $tournament['registration_start'] ?>" required class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                </div>
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Pendaftaran Ditutup</label>
                    <input type="date" name="registration_end" value="<?= $tournament['registration_end'] ?>" required class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                </div>
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Tanggal Event (Kick-off)</label>
                    <input type="date" name="event_date" value="<?= $tournament['event_date'] ?>" required class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Total Hadiah (Rp)</label>
                    <input type="number" name="prize_pool" value="<?= $tournament['prize_pool'] ?>" required class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                </div>
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Max Slot Peserta</label>
                    <input type="number" name="max_slots" value="<?= $tournament['max_slots'] ?>" required class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                </div>
            </div>

            <div class="mb-4">
                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Deskripsi Singkat</label>
                <textarea name="description" rows="3" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white"><?= esc($tournament['description']) ?></textarea>
            </div>

            <div class="mb-6">
                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Gambar / Banner Turnamen (Opsional)</label>
                <?php if(!empty($tournament['image'])): ?>
                    <div class="mb-3">
                        <img src="<?= base_url('uploads/tournaments/' . $tournament['image']) ?>" alt="Banner" class="h-32 object-cover rounded-lg border border-gray-600">
                    </div>
                <?php endif; ?>
                <input class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400" type="file" name="image" accept="image/*">
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-300">Biarkan kosong jika tidak ingin mengubah gambar.</p>
            </div>

            <div class="flex items-start mb-6">
                <div class="flex items-center h-5">
                    <input type="checkbox" name="is_active" value="1" <?= $tournament['is_active'] ? 'checked' : '' ?> class="w-4 h-4 border border-gray-300 rounded bg-gray-50 focus:ring-3 focus:ring-indigo-300 dark:bg-gray-700 dark:border-gray-600 dark:focus:ring-indigo-600 dark:ring-offset-gray-800">
                </div>
                <label class="ms-2 text-sm font-medium text-gray-900 dark:text-gray-300">Tampilkan di Landing Page</label>
            </div>

            <button type="submit" class="text-white bg-indigo-600 hover:bg-indigo-700 focus:ring-4 focus:outline-none focus:ring-indigo-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center dark:bg-indigo-600 dark:hover:bg-indigo-700 dark:focus:ring-indigo-800 shadow-md">Perbarui Turnamen</button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>