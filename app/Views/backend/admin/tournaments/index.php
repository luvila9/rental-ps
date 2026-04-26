<?= $this->extend('backend/template/layout-admin') ?>

<?= $this->section('sidebar') ?>
<?= view('backend/template/sidebar') ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="w-full p-4">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Manajemen Turnamen</h2>
        <a href="<?= base_url('admin/tournament/create') ?>" class="text-white bg-indigo-600 hover:bg-indigo-700 font-medium rounded-lg text-sm px-5 py-2.5 text-center shadow-md">
            + Tambah Turnamen
        </a>
    </div>

    <?php if (session()->getFlashdata('success')) : ?>
        <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400" role="alert">
            <span class="font-medium">Berhasil!</span> <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <div class="bg-white border border-gray-200 rounded-lg shadow-sm dark:border-gray-700 dark:bg-gray-800 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                    <tr>
                        <th scope="col" class="px-6 py-3">Konsol/Game</th>
                        <th scope="col" class="px-6 py-3">Judul Turnamen</th>
                        <th scope="col" class="px-6 py-3">Tanggal</th>
                        <th scope="col" class="px-6 py-3">Status</th>
                        <th scope="col" class="px-6 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tournaments as $t) : ?>
                        <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                            <td class="px-6 py-4">
                                <span class="bg-indigo-100 text-indigo-800 text-xs font-bold px-2.5 py-0.5 rounded dark:bg-indigo-900 dark:text-indigo-300">
                                    <?= esc($t['game_title']) ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">
                                <?= esc($t['title']) ?>
                            </td>
                            <td class="px-6 py-4">
                                <?= date('d M Y', strtotime($t['event_date'])) ?>
                            </td>
                            <td class="px-6 py-4">
                                <?= $t['is_active'] 
                                    ? '<span class="text-green-500 font-bold">Tampil</span>' 
                                    : '<span class="text-red-500 font-bold">Sembunyi</span>' ?>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <a href="<?= base_url('admin/tournament/participants/' . $t['id']) ?>" class="font-medium text-blue-600 dark:text-blue-500 hover:underline mr-3">Lihat Peserta</a>
                                
                                <a href="<?= base_url('admin/tournament/bracket/' . $t['id']) ?>" class="font-medium text-orange-500 hover:text-orange-600 hover:underline mr-3">Bagan</a>
                                
                                <a href="<?= base_url('admin/tournament/edit/' . $t['id']) ?>" class="font-medium text-indigo-600 dark:text-indigo-500 hover:underline mr-3">Edit</a>
                                
                                <a href="<?= base_url('admin/tournament/delete/' . $t['id']) ?>" onclick="return confirm('Yakin ingin menghapus turnamen ini?')" class="font-medium text-red-600 dark:text-red-500 hover:underline">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if(empty($tournaments)): ?>
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-500">Belum ada turnamen yang ditambahkan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>