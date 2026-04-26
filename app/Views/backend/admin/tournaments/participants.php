<?= $this->extend('backend/template/layout-admin') ?>

<?= $this->section('sidebar') ?>
<?= view('backend/template/sidebar') ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="w-full p-4">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Daftar Pendaftar Turnamen</h2>
            <p class="text-sm text-gray-500 font-medium mt-1"><i class="fa-solid fa-trophy text-yellow-500 mr-1"></i> <?= esc($tournament['title'] ?? 'Turnamen') ?></p>
        </div>
        <a href="<?= base_url('admin/tournaments') ?>" class="text-gray-500 bg-white border border-gray-300 hover:bg-gray-100 font-medium rounded-lg text-sm px-4 py-2 shadow-sm transition dark:bg-gray-800 dark:border-gray-600 dark:hover:bg-gray-700 dark:text-white">
            <i class="fa-solid fa-arrow-left mr-2"></i> Kembali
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
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400 border-b dark:border-gray-700">
                    <tr>
                        <th scope="col" class="px-6 py-4">Nama Tim / Squad</th>
                        <th scope="col" class="px-6 py-4">Pendaftar (IGN)</th>
                        <th scope="col" class="px-6 py-4">No. WhatsApp</th>
                        <th scope="col" class="px-6 py-4">Waktu Daftar</th>
                        <th scope="col" class="px-6 py-4 text-center">Status</th>
                        <th scope="col" class="px-6 py-4 text-center">Aksi Validasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    <?php if(empty($participants)): ?>
                        <tr><td colspan="6" class="px-6 py-8 text-center text-gray-500 italic">Belum ada peserta yang mendaftar pada turnamen ini.</td></tr>
                    <?php else: foreach ($participants as $p) : ?>
                        <tr class="bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                            <td class="px-6 py-4 font-bold text-gray-900 dark:text-white">
                                <?= esc($p['team_name']) ?>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm"><?= esc($p['username'] ?? 'User') ?></div>
                                <div class="text-xs text-indigo-500 dark:text-indigo-400 font-mono mt-0.5">IGN: <?= esc($p['in_game_name']) ?></div>
                            </td>
                            <td class="px-6 py-4">
                                <a href="https://wa.me/<?= $p['whatsapp'] ?>" target="_blank" class="text-green-500 hover:text-green-600 font-medium">
                                    <i class="fa-brands fa-whatsapp text-lg align-middle mr-1"></i> <?= esc($p['whatsapp']) ?>
                                </a>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?= date('d M Y, H:i', strtotime($p['created_at'])) ?>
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
                                <div class="flex justify-center gap-2">
                                    <?php if($p['status'] != 'approved'): ?>
                                    <a href="<?= base_url('admin/tournament/participant-status/'.$p['id'].'/approved') ?>" class="text-white bg-green-500 hover:bg-green-600 font-medium rounded-lg text-xs px-3 py-1.5 shadow-sm transition">
                                        <i class="fa-solid fa-check mr-1"></i> Terima
                                    </a>
                                    <?php endif; ?>
                                    
                                    <?php if($p['status'] != 'rejected'): ?>
                                    <a href="<?= base_url('admin/tournament/participant-status/'.$p['id'].'/rejected') ?>" class="text-white bg-red-500 hover:bg-red-600 font-medium rounded-lg text-xs px-3 py-1.5 shadow-sm transition">
                                        <i class="fa-solid fa-xmark mr-1"></i> Tolak
                                    </a>
                                    <?php endif; ?>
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