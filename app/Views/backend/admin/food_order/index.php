<?= $this->extend('backend/template/layout-admin') ?>
<?= $this->section('sidebar') ?>
<?= view('backend/template/sidebar') ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="p-4 bg-white border border-gray-200 rounded-lg shadow-sm dark:border-gray-700 sm:p-6 dark:bg-gray-800">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h3 class="text-xl font-bold text-gray-900 dark:text-white">Daftar Pesanan F&B</h3>
            <p class="text-sm text-gray-500 dark:text-gray-400">Kelola pesanan makanan & minuman pelanggan.</p>
        </div>
        <div class="flex space-x-2">
            <a href="<?= base_url('admin/food-order') ?>" class="text-gray-900 bg-white border border-gray-300 focus:outline-none hover:bg-gray-100 focus:ring-4 focus:ring-gray-200 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:bg-gray-700 dark:focus:ring-gray-700">
                <i class="fa-solid fa-arrows-rotate"></i>
            </a>
        </div>
    </div>

    <?php if (session()->getFlashdata('success')) : ?>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: '<?= session()->getFlashdata('success') ?>',
                timer: 3000,
                showConfirmButton: false
            });
        </script>
    <?php endif; ?>

    <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th scope="col" class="px-6 py-3">Pelanggan & Lokasi</th>
                    <th scope="col" class="px-6 py-3">Menu Pesanan</th>
                    <th scope="col" class="px-6 py-3">Total Harga</th>
                    <th scope="col" class="px-6 py-3">Waktu Pesan</th>
                    <th scope="col" class="px-6 py-3 text-center">Status</th>
                    <th scope="col" class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($orders)) : ?>
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <i class="fa-solid fa-utensils text-4xl text-gray-300 mb-2"></i>
                                <span class="text-gray-500">Belum ada pesanan masuk.</span>
                            </div>
                        </td>
                    </tr>
                <?php else : ?>
                    <?php foreach ($orders as $row) : ?>
                        <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                            
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="font-bold text-gray-900 dark:text-white text-base capitalize"><?= esc($row['name']) ?></div>
                                <div class="flex items-center text-xs text-gray-500 mt-1">
                                    <i class="fa-solid fa-gamepad mr-1.5"></i> 
                                    <span class="font-bold text-indigo-500">PS / <?= str_ireplace(['pc-', 'pc '], '', esc($row['pc_number'] ?? '-')) ?></span>
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                <ul class="max-w-md space-y-3 text-gray-500 list-inside dark:text-gray-400">
                                    <?php 
                                        if(isset($row['order_items']) && is_array($row['order_items'])) {
                                            foreach($row['order_items'] as $item) {
                                                echo '<li class="flex flex-col pb-2 border-b border-gray-100 dark:border-gray-700 last:border-0">';
                                                echo '<div class="flex items-center w-full">';
                                                    echo '<span class="bg-gray-100 text-gray-800 text-xs font-bold px-2 py-0.5 rounded dark:bg-gray-700 dark:text-gray-300 mr-2">'.esc($item['qty']).'x</span>';
                                                    echo '<span class="font-bold text-gray-800 dark:text-white">'.esc($item['product_name']).'</span>';
                                                echo '</div>';
                                                if(!empty($item['variant'])) {
                                                    echo '<div class="flex items-center mt-1 ml-9 text-xs font-medium text-blue-600 dark:text-blue-400"><i class="fa-solid fa-tag mr-1.5 text-[10px]"></i><span>'.esc($item['variant']).'</span></div>';
                                                }
                                                if(!empty($item['topping'])) {
                                                    echo '<div class="flex items-center mt-0.5 ml-9 text-xs font-medium text-purple-600 dark:text-purple-400"><i class="fa-solid fa-layer-group mr-1.5 text-[10px]"></i><span>+ '.esc($item['topping']).'</span></div>';
                                                }
                                                if(!empty($item['note'])) {
                                                    echo '<div class="text-xs text-red-500 italic ml-9 mt-0.5">"'.esc($item['note']).'"</div>';
                                                }
                                                echo '</li>';
                                            }
                                        }
                                    ?>
                                </ul>

                                <?php if (!empty($row['notes'])) : ?>
                                    <div class="mt-2 ml-1 p-2 bg-yellow-50 text-yellow-800 text-xs rounded border border-yellow-200 shadow-sm dark:bg-yellow-900 dark:text-yellow-200 dark:border-yellow-700">
                                        <span class="font-bold"><i class="fa-regular fa-note-sticky mr-1"></i>Note:</span> 
                                        <span class="italic">"<?= esc($row['notes']) ?>"</span>
                                    </div>
                                <?php endif; ?>
                            </td>

                            <td class="px-6 py-4 font-bold text-gray-900 dark:text-white">
                                Rp <?= number_format($row['total_price'], 0, ',', '.') ?>
                            </td>

                            <td class="px-6 py-4 text-xs">
                                <div class="text-gray-900 dark:text-white font-medium"><?= date('H:i', strtotime($row['created_at'])) ?> WIB</div>
                                <div class="text-gray-500"><?= date('d M Y', strtotime($row['created_at'])) ?></div>
                            </td>

                            <td class="px-6 py-4 text-center">
                                <?php 
                                    $rawStatus = strtolower(trim($row['status'] ?? ''));
                                    $displayStatus = match($rawStatus) {
                                        'pending', 'menunggu', '', '0', null => ['text' => 'Menunggu', 'class' => 'bg-yellow-100 text-yellow-800 border-yellow-300 dark:bg-yellow-900 dark:text-yellow-300'],
                                        'cooking', 'diproses' => ['text' => 'Diproses', 'class' => 'bg-blue-100 text-blue-800 border-blue-300 dark:bg-blue-900 dark:text-blue-300 animate-pulse'],
                                        'served', 'selesai' => ['text' => 'Selesai', 'class' => 'bg-gray-100 text-gray-800 border-gray-300 dark:bg-gray-700 dark:text-gray-300'],
                                        default => ['text' => ucfirst($rawStatus), 'class' => 'bg-gray-100 text-gray-800 border-gray-500 dark:bg-gray-700 dark:text-gray-300']
                                    };
                                ?>
                                <span class="text-xs font-bold px-2.5 py-1 rounded border <?= $displayStatus['class'] ?>">
                                    <?= $displayStatus['text'] ?>
                                </span>
                            </td>
                            
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center space-x-2">
                                    
                                    <?php 
                                        $currentStatus = strtolower(trim($row['status'] ?? '')); 
                                        $isAwaitingAction = ($currentStatus == 'pending' || $currentStatus == 'menunggu' || empty($currentStatus) || $currentStatus == '0');
                                        $isCooking = ($currentStatus == 'cooking' || $currentStatus == 'diproses');
                                    ?>

                                    <?php if ($isAwaitingAction) : ?>
                                        <a href="<?= base_url('admin/food-order/status/' . $row['id'] . '/cooking') ?>" 
                                            class="text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-xs px-3 py-2 shadow-sm"
                                            title="Proses Pesanan">
                                            <i class="fa-solid fa-fire-burner mr-1"></i> Proses
                                        </a>
                                    <?php elseif ($isCooking) : ?>
                                        <a href="<?= base_url('admin/food-order/status/' . $row['id'] . '/served') ?>" 
                                            class="text-white bg-green-600 hover:bg-green-700 focus:ring-4 focus:ring-green-300 font-medium rounded-lg text-xs px-3 py-2 shadow-sm"
                                            title="Pesanan Selesai Diantar">
                                            <i class="fa-solid fa-check-double mr-1"></i> Selesai
                                        </a>
                                    <?php endif; ?>

                                    <button onclick="confirmDelete('<?= base_url('admin/food-order/delete/' . $row['id']) ?>')" 
                                            class="text-gray-500 bg-gray-100 hover:bg-red-600 hover:text-white focus:ring-4 focus:ring-red-300 font-medium rounded-lg text-xs px-3 py-2 transition-colors"
                                            title="Hapus Pesanan">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                            </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    function confirmDelete(url) {
        Swal.fire({
            title: 'Batalkan Pesanan?',
            text: "Data pesanan ini akan dihapus dan tidak bisa dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = url;
            }
        })
    }
</script>

<?= $this->endSection() ?>