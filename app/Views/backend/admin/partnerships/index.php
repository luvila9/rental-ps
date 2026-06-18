<?= $this->extend('backend/template/layout-admin') ?>

<?= $this->section('sidebar') ?>
<?= view('backend/template/sidebar') ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="w-full p-4">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Manajemen Pengajuan Mitra</h2>
            <p class="text-sm text-gray-500 font-medium mt-1">Daftar orang yang ingin menyewakan tempatnya untuk PlayStation.</p>
        </div>
    </div>

    <?php if (session()->getFlashdata('success')) : ?>
        <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400" role="alert">
            <span class="font-medium">Berhasil!</span> <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <div class="bg-white border border-gray-200 rounded-lg shadow-sm dark:border-gray-700 dark:bg-gray-800 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400 border-b dark:border-gray-700">
                    <tr>
                        <th scope="col" class="px-6 py-4">Nama Lengkap</th>
                        <th scope="col" class="px-6 py-4">Kontak (WA)</th>
                        <th scope="col" class="px-6 py-4">Detail Lokasi</th>
                        <th scope="col" class="px-6 py-4">Rekening Pencairan</th>
                        <th scope="col" class="px-6 py-4 text-center">Status</th>
                        <th scope="col" class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    <?php if(empty($partnerships)): ?>
                        <tr><td colspan="6" class="px-6 py-8 text-center text-gray-500 italic">Belum ada pengajuan kemitraan yang masuk.</td></tr>
                    <?php else: foreach ($partnerships as $p) : ?>
                        <tr class="bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                            <td class="px-6 py-4">
                                <div class="font-bold text-gray-900 dark:text-white text-base"><?= esc($p['name']) ?></div>
                                <div class="text-xs text-gray-500 mt-1"><?= date('d M Y, H:i', strtotime($p['created_at'])) ?></div>
                            </td>
                            <td class="px-6 py-4">
                                <a href="https://wa.me/<?= $p['whatsapp'] ?>" target="_blank" class="text-green-500 hover:text-green-600 font-medium bg-green-50 dark:bg-green-900/30 px-3 py-1.5 rounded-lg border border-green-200 dark:border-green-800 inline-flex items-center">
                                    <i class="fa-brands fa-whatsapp text-lg mr-2"></i> Hubungi
                                </a>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-medium text-indigo-600 dark:text-indigo-400 mb-1">
                                    <i class="fa-solid fa-store mr-1"></i> <?= esc($p['location_type']) ?> <span class="text-gray-400 font-normal ml-1">(<?= esc($p['room_size'] ?? '-') ?>)</span>
                                </div>
                                <div class="text-xs text-gray-600 dark:text-gray-400 max-w-xs break-words">
                                    <?= esc($p['address']) ?>
                                </div>
                            </td>
                            
                            <td class="px-6 py-4">
                                <?php if(!empty($p['bank_name']) && !empty($p['bank_account_number'])): ?>
                                    <div class="flex flex-col">
                                        <span class="text-sm font-bold text-indigo-600 dark:text-indigo-400">
                                            <i class="fa-solid fa-building-columns mr-1"></i> <?= esc($p['bank_name']) ?>
                                        </span>
                                        <span class="text-gray-900 dark:text-white font-mono font-semibold tracking-wider text-sm my-0.5">
                                            <?= esc($p['bank_account_number']) ?>
                                        </span>
                                        <span class="text-[10px] text-gray-500 uppercase font-bold">
                                            A.N. <?= esc($p['bank_account_name']) ?>
                                        </span>
                                    </div>
                                <?php else: ?>
                                    <span class="text-xs font-medium text-red-500 bg-red-50 border border-red-200 px-2 py-1 rounded-md italic inline-block mt-2">
                                        Belum Diisi
                                    </span>
                                <?php endif; ?>
                            </td>

                            <td class="px-6 py-4 text-center">
                                <?php 
                                    $badge = match($p['status']) {
                                        'approved' => 'bg-green-100 text-green-800 border-green-200 dark:bg-green-900/50 dark:text-green-400 dark:border-green-800',
                                        'rejected' => 'bg-red-100 text-red-800 border-red-200 dark:bg-red-900/50 dark:text-red-400 dark:border-red-800',
                                        default => 'bg-yellow-100 text-yellow-800 border-yellow-200 dark:bg-yellow-900/50 dark:text-yellow-400 dark:border-yellow-800'
                                    };
                                    $label = match($p['status']) {
                                        'approved' => 'DITERIMA', 'rejected' => 'DITOLAK', default => 'MENUNGGU'
                                    };
                                ?>
                                <span class="text-xs font-bold px-2.5 py-1 rounded-md border <?= $badge ?>"><?= $label ?></span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex justify-center items-center gap-3">
                                    <?php if($p['status'] == 'pending'): ?>
                                        <a href="<?= base_url('admin/partnership/status/'.$p['id'].'/approved') ?>" onclick="return confirm('Yakin ingin menyetujui pengajuan ini?')" class="text-green-600 dark:text-green-400 hover:underline font-medium">Terima</a>
                                        <a href="<?= base_url('admin/partnership/status/'.$p['id'].'/rejected') ?>" onclick="return confirm('Yakin ingin menolak pengajuan ini?')" class="text-red-600 dark:text-red-400 hover:underline font-medium">Tolak</a>
                                    <?php endif; ?>
                                    
                                    <a href="<?= base_url('admin/partnership/delete/'.$p['id']) ?>" onclick="return confirm('Data pengajuan akan dihapus permanen. Lanjutkan?')" class="text-gray-500 hover:text-red-600 dark:hover:text-red-500 hover:underline font-medium ml-2">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>