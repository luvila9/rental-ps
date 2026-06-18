<?= $this->extend('backend/template/layout-admin') ?>

<?= $this->section('sidebar') ?>
    <?= view('backend/template/sidebar') ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="container mx-auto px-4 py-6">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Pengelolaan Akun & Aktivitas</h1>
            <p class="text-sm text-gray-500 mt-1">Sistem akan menyapu bersih akun tanpa transaksi selama 30 hari secara otomatis.</p>
        </div>
        <div class="flex gap-2">
            <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-4 py-2 rounded-lg border border-blue-200 flex items-center shadow-sm">
                <i class="fa-solid fa-users mr-2"></i> Total Terdaftar: <?= count($users) ?>
            </span>
        </div>
    </div>

    <?php if (session()->getFlashdata('success')) : ?>
        <script>
            Swal.fire({ icon: 'success', title: 'Berhasil!', text: '<?= session()->getFlashdata('success'); ?>', showConfirmButton: false, timer: 1500 });
        </script>
        <div class="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-lg border border-green-200" role="alert">
            <i class="fa-solid fa-circle-check mr-2"></i> <?= session()->getFlashdata('success'); ?>
        </div>
    <?php endif; ?>

    <div class="bg-white shadow-xl rounded-xl overflow-hidden border border-gray-100">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-600">
                <thead class="text-[11px] text-gray-500 uppercase bg-gray-50 border-b border-gray-200 tracking-wider">
                    <tr>
                        <th scope="col" class="px-5 py-4 font-bold">User / Kontak</th>
                        <th scope="col" class="px-5 py-4 font-bold text-center">Total Trx</th>
                        <th scope="col" class="px-5 py-4 font-bold">Aktivitas Terakhir</th>
                        <th scope="col" class="px-5 py-4 font-bold text-center">Tgl. Daftar</th>
                        <th scope="col" class="px-5 py-4 font-bold text-center">Status</th>
                        <th scope="col" class="px-5 py-4 font-bold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php if (empty($users)) : ?>
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <i class="fa-solid fa-folder-open text-4xl text-gray-300 mb-3 block"></i>
                                <span class="text-gray-400 italic">Belum ada data member terdaftar.</span>
                            </td>
                        </tr>
                    <?php else : ?>
                        <?php foreach ($users as $usr) : ?>
                            <?php 
                                // Kalkulasi Data Transaksi
                                $totalTrx = ($usr['total_bookings'] ?? 0) + ($usr['total_orders'] ?? 0);
                                $lastTrxRaw = $usr['last_transaction'] ?? '2000-01-01 00:00:00';
                                $hasTransaction = ($lastTrxRaw != '2000-01-01 00:00:00');
                                
                                // Hitung selisih hari dari transaksi terakhir
                                $daysSinceLastTrx = 0;
                                $isWarning = false;
                                if ($hasTransaction) {
                                    $date1 = new DateTime($lastTrxRaw);
                                    $date2 = new DateTime();
                                    $daysSinceLastTrx = $date2->diff($date1)->days;
                                    if ($daysSinceLastTrx >= 25) $isWarning = true; // Warning jika mendekati 30 hari mati
                                }

                                // Logika Status Dinamis
                                $status = strtolower($usr['status'] ?? 'pending');
                                $badgeColor = 'bg-amber-100 text-amber-700 border-amber-200';
                                $statusText = 'Pending';
                                if ($status == 'active' || $status == 'verified') {
                                    $badgeColor = 'bg-emerald-100 text-emerald-700 border-emerald-200';
                                    $statusText = 'Aktif';
                                } elseif ($status == 'rejected' || $status == 'banned') {
                                    $badgeColor = 'bg-rose-100 text-rose-700 border-rose-200';
                                    $statusText = 'Ditolak';
                                }
                            ?>
                            <tr class="bg-white hover:bg-slate-50 transition duration-150">
                                
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 font-bold shadow-sm">
                                            <?= strtoupper(substr($usr['nama'] ?? $usr['username'] ?? 'U', 0, 1)) ?>
                                        </div>
                                        <div>
                                            <div class="font-bold text-gray-900"><?= esc($usr['nama'] ?? $usr['username'] ?? 'No Name') ?></div>
                                            <div class="text-[11px] text-gray-500"><?= esc($usr['email']) ?></div>
                                            <div class="text-[11px] text-gray-400 font-mono mt-0.5"><?= esc($usr['phone'] ?? '-') ?></div>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-5 py-4 text-center">
                                    <?php if($totalTrx > 0): ?>
                                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-indigo-50 text-indigo-600 font-bold border border-indigo-100">
                                            <?= $totalTrx ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-gray-300 font-bold">-</span>
                                    <?php endif; ?>
                                </td>

                                <td class="px-5 py-4">
                                    <?php if($hasTransaction): ?>
                                        <div class="text-sm font-semibold text-gray-700">
                                            <?= date('d M Y', strtotime($lastTrxRaw)) ?>
                                        </div>
                                        <div class="text-[11px] <?= $isWarning ? 'text-red-500 font-bold' : 'text-gray-500' ?> mt-0.5 flex items-center gap-1">
                                            <i class="fa-regular fa-clock"></i> <?= $daysSinceLastTrx == 0 ? 'Hari ini' : $daysSinceLastTrx . ' hari yang lalu' ?>
                                        </div>
                                    <?php else: ?>
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-gray-100 text-gray-500 text-xs border border-gray-200">
                                            <i class="fa-solid fa-ghost text-[10px]"></i> Belum ada aktivitas
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td class="px-5 py-4 text-center text-xs text-gray-500">
                                    <?= isset($usr['created_at']) ? date('d/m/Y', strtotime($usr['created_at'])) : '-' ?>
                                </td>

                                <td class="px-5 py-4 text-center">
                                    <span class="text-[11px] font-bold px-3 py-1.5 rounded-full border <?= $badgeColor ?> uppercase tracking-wide">
                                        <?= $statusText ?>
                                    </span>
                                </td>

                                <td class="px-5 py-4 text-center">
                                    <div class="flex justify-center items-center gap-2">
                                        <?php if($status == 'pending'): ?>
                                            <a href="<?= base_url('admin/verify/' . $usr['id'] . '/active') ?>" class="btn-verify text-xs font-bold text-white bg-emerald-500 hover:bg-emerald-600 px-3 py-2 rounded-lg shadow-sm transition">Terima</a>
                                            <a href="<?= base_url('admin/verify/' . $usr['id'] . '/rejected') ?>" class="btn-reject text-xs font-bold text-gray-700 bg-amber-300 hover:bg-amber-400 px-3 py-2 rounded-lg shadow-sm transition">Tolak</a>
                                        <?php else: ?>
                                            <a href="<?= base_url('admin/delete-user/' . $usr['id']) ?>" class="btn-delete text-xs font-bold text-rose-600 bg-rose-50 hover:bg-rose-500 hover:text-white border border-rose-200 hover:border-rose-500 px-3 py-2 rounded-lg transition flex items-center gap-1.5">
                                               <i class="fa-solid fa-trash-can"></i> Hapus
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('.btn-verify').forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault(); const href = this.getAttribute('href'); 
            Swal.fire({ title: 'Terima Akun?', text: "Akun ini akan diaktifkan dan bisa melakukan booking.", icon: 'question', showCancelButton: true, confirmButtonColor: '#10B981', cancelButtonColor: '#6B7280', confirmButtonText: 'Ya, Terima!', cancelButtonText: 'Batal' })
            .then((result) => { if (result.isConfirmed) window.location.href = href; });
        });
    });

    document.querySelectorAll('.btn-reject').forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault(); const href = this.getAttribute('href'); 
            Swal.fire({ title: 'Tolak Akun?', text: "Pendaftaran akun ini akan ditolak.", icon: 'warning', showCancelButton: true, confirmButtonColor: '#F59E0B', cancelButtonColor: '#6B7280', confirmButtonText: 'Ya, Tolak!', cancelButtonText: 'Batal' })
            .then((result) => { if (result.isConfirmed) window.location.href = href; });
        });
    });

    document.querySelectorAll('.btn-delete').forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault(); const href = this.getAttribute('href'); 
            Swal.fire({ title: 'Hapus Permanen?', text: "Data user, riwayat booking, dan ordernya akan ikut terhapus selamanya!", icon: 'error', showCancelButton: true, confirmButtonColor: '#EF4444', cancelButtonColor: '#6B7280', confirmButtonText: 'Ya, Hapus!', cancelButtonText: 'Batal' })
            .then((result) => { if (result.isConfirmed) window.location.href = href; });
        });
    });
</script>
<?= $this->endSection(); ?>