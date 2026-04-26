<?= $this->extend('backend/template/layout-admin') ?>

<?= $this->section('sidebar') ?>
    <?= view('backend/template/sidebar') ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Permohonan Akun Member</h1>
        <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded">
            Total Pending: <?= count($users) ?>
        </span>
    </div>

    <?php if (session()->getFlashdata('success')) : ?>
        <script>
            // Opsional: Gunakan SweetAlert juga untuk notifikasi sukses
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '<?= session()->getFlashdata('success'); ?>',
                showConfirmButton: false,
                timer: 1500
            });
        </script>
        <div class="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-lg" role="alert">
            <?= session()->getFlashdata('success'); ?>
        </div>
    <?php endif; ?>

    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <table class="w-full text-sm text-left text-gray-500">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3">No</th>
                    <th scope="col" class="px-6 py-3">Nama User</th>
                    <th scope="col" class="px-6 py-3">Email</th>
                    <th scope="col" class="px-6 py-3">Tanggal Daftar</th>
                    <th scope="col" class="px-6 py-3">Status</th>
                    <th scope="col" class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($users)) : ?>
                    <tr>
                        <td colspan="6" class="px-6 py-4 text-center text-gray-400 italic">
                            Tidak ada permohonan akun baru saat ini.
                        </td>
                    </tr>
                <?php else : ?>
                    <?php foreach ($users as $i => $usr) : ?>
                        <tr class="bg-white border-b hover:bg-gray-50">
                            <td class="px-6 py-4"><?= $i + 1 ?></td>
                            <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                                <?= esc($usr['nama'] ?? $usr['username'] ?? 'No Name') ?>
                            </td>
                            <td class="px-6 py-4"><?= esc($usr['email']) ?></td>
                            <td class="px-6 py-4">
                                <?= isset($usr['created_at']) ? date('d M Y H:i', strtotime($usr['created_at'])) : '-' ?>
                            </td>
                            <td class="px-6 py-4">
                                <span class="bg-yellow-100 text-yellow-800 text-xs font-medium px-2.5 py-0.5 rounded">
                                    Pending
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center space-x-2">
                                
                                <a href="<?= base_url('backend/admin/verify/' . $usr['id'] . '/active') ?>" 
                                   class="btn-verify font-medium text-white bg-green-500 hover:bg-green-600 px-3 py-1.5 rounded transition">
                                   Terima
                                </a>
                                
                                <a href="<?= base_url('backend/admin/delete-user/' . $usr['id']) ?>" 
                                   class="btn-reject font-medium text-white bg-red-500 hover:bg-red-600 px-3 py-1.5 rounded transition">
                                   Tolak
                                </a>

                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    // 1. Script untuk Tombol Terima (Verify)
    document.querySelectorAll('.btn-verify').forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault(); // Mencegah link langsung dieksekusi
            const href = this.getAttribute('href'); // Ambil link dari tombol

            Swal.fire({
                title: 'Konfirmasi Terima',
                text: "Apakah Anda yakin ingin menerima user ini?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#10B981', // Warna Hijau (Tailwind emerald-500)
                cancelButtonColor: '#6B7280',  // Warna Abu-abu
                confirmButtonText: 'Ya, Terima!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = href; // Lanjut ke link jika dikonfirmasi
                }
            });
        });
    });

    // 2. Script untuk Tombol Tolak (Reject/Delete)
    document.querySelectorAll('.btn-reject').forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault(); 
            const href = this.getAttribute('href'); 

            Swal.fire({
                title: 'Konfirmasi Tolak',
                text: "Yakin ingin menolak dan menghapus data user ini? Data tidak bisa dikembalikan.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#EF4444', // Warna Merah (Tailwind red-500)
                cancelButtonColor: '#6B7280',
                confirmButtonText: 'Ya, Tolak!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = href;
                }
            });
        });
    });
</script>

<?= $this->endSection(); ?>