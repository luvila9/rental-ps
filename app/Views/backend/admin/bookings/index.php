<?= $this->extend('backend/template/layout-admin') ?>
<?= $this->section('sidebar') ?>
<?= view('backend/template/sidebar') ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="p-4 bg-white border border-gray-200 rounded-lg shadow-sm dark:border-gray-700 sm:p-6 dark:bg-gray-800">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h3 class="text-xl font-bold text-gray-900 dark:text-white">Daftar Booking Masuk</h3>
            <p class="text-sm text-gray-500 dark:text-gray-400">Kelola semua reservasi PlayStation di sini.</p>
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
    <?php if (session()->getFlashdata('error')) : ?>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: '<?= session()->getFlashdata('error') ?>',
                timer: 3000,
                showConfirmButton: false
            });
        </script>
    <?php endif; ?>

    <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th scope="col" class="px-6 py-3">Pelanggan</th>
                    <th scope="col" class="px-6 py-3">Tipe Rental</th> 
                    <th scope="col" class="px-6 py-3">Paket Info</th>
                    <th scope="col" class="px-6 py-3">Meja / PS</th> 
                    <th scope="col" class="px-6 py-3">Jadwal & Sisa Waktu</th> 
                    <th scope="col" class="px-6 py-3">Total</th>
                    <th scope="col" class="px-6 py-3 text-center">Status</th>
                    <th scope="col" class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($bookings)) : ?>
                    <tr>
                        <td colspan="8" class="px-6 py-4 text-center">Belum ada data booking.</td>
                    </tr>
                <?php else : ?>
                    <?php foreach ($bookings as $row) : ?>
                        <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                            
                            <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                <div class="font-bold"><?= esc($row['name']) ?></div>
                                <div class="text-xs text-gray-500"><?= esc($row['phone']) ?></div>
                            </td>
                            
                            <td class="px-6 py-4">
                                <?php if (isset($row['rental_type']) && $row['rental_type'] == 'home_rental') : ?>
                                    <span class="bg-indigo-100 text-indigo-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-indigo-900 dark:text-indigo-300">
                                         Home Rental
                                    </span>
                                    <button type="button" onclick="showAddress(<?= esc(json_encode($row)) ?>)" class="text-xs text-blue-500 hover:underline mt-1 block">
                                        Lihat Alamat
                                    </button>
                                <?php else : ?>
                                    <span class="bg-lime-100 text-lime-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-lime-900 dark:text-lime-300">
                                         On Site
                                    </span>
                                <?php endif; ?>
                            </td>
                            
                            <td class="px-6 py-4">
                                <div class="flex flex-col items-start gap-1">
                                    <?php if (str_contains(strtolower($row['package']), 'war')) : ?>
                                        <span class="bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-red-900 dark:text-red-300">
                                            WAR (200Mbps)
                                        </span>
                                    <?php elseif (str_contains(strtolower($row['package']), 'ps')) : ?>
                                        <span class="bg-purple-100 text-purple-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-purple-900 dark:text-purple-300">
                                            <?= strtoupper($row['package']) ?>
                                        </span>
                                    <?php else : ?>
                                        <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-blue-900 dark:text-blue-300">
                                            Reguler
                                        </span>
                                    <?php endif; ?>

                                    <?php if (isset($row['sewa_ps']) && $row['sewa_ps'] == 1) : ?>
                                        <span class="mt-1 bg-purple-100 text-purple-800 text-xs font-bold px-2.5 py-0.5 rounded border border-purple-400 dark:bg-purple-900 dark:text-purple-300">
                                            <i class="fa-solid fa-gamepad mr-1"></i> + Stick Extra
                                        </span>
                                    <?php endif; ?>
                                    <div class="mt-1 text-xs text-gray-500">Durasi: <?= esc($row['duration']) ?> Jam</div>
                                </div>
                            </td>

                            <td class="px-6 py-4 font-bold text-gray-900 whitespace-nowrap dark:text-white">
                                <?php if ($row['rental_type'] == 'in_place') : ?>
                                    <span class="text-base text-green-600 dark:text-green-400">
                                        <?= str_ireplace(['pc-', 'pc '], '', esc($row['pc_number'])) ?>
                                    </span>
                                <?php else : ?>
                                    <span class="text-sm text-gray-500">N/A</span>
                                <?php endif; ?>
                            </td>

                            <td class="px-6 py-4">
                                <div class="font-medium text-gray-900 dark:text-white">
                                    <?= date('d M Y', strtotime($row['booking_date'])) ?>
                                </div>
                                <div class="text-xs text-gray-500 mb-2">
                                    Mulai: <?= esc($row['start_time']) ?>
                                </div>
                                
                                <?php if ($row['status'] == 'pending') : ?>
                                    <span class="bg-yellow-100 text-yellow-800 text-xs font-bold px-2 py-1 rounded border border-yellow-300">
                                        <i class="fa-solid fa-pause mr-1"></i> Menunggu Konfirmasi
                                    </span>
                                    <div class="text-[10px] text-gray-400 mt-1 italic">
                                        Waktu akan berjalan setelah dikonfirmasi
                                    </div>
                                <?php elseif ($row['status'] == 'confirmed') : 
                                        date_default_timezone_set('Asia/Jakarta');
                                        $endDateTime = $row['end_time'];
                                        $endTimestamp = strtotime($endDateTime);
                                        $now = time();
                                        $secondsRemaining = $endTimestamp - $now;
                                    ?>
                                    
                                    <?php if ($secondsRemaining <= 0) : ?>
                                        <span class="bg-red-100 text-red-800 text-xs font-bold px-2 py-0.5 rounded border border-red-400 dark:bg-red-900 dark:text-red-300 animate-pulse">
                                            <i class="fa-solid fa-clock-rotate-left mr-1"></i> Waktu Habis (Selesaikan!)
                                        </span>
                                    <?php else : ?>
                                        <span class="countdown-timer-user bg-green-100 text-green-800 text-xs font-bold px-2 py-0.5 rounded border border-green-400 dark:bg-green-900 dark:text-green-300"
                                            data-seconds="<?= $secondsRemaining ?>">
                                            <i class="fa-solid fa-stopwatch mr-1"></i>
                                            <span class="timer-text-user">Loading...</span> 
                                        </span>
                                    <?php endif; ?>
                                <?php else : ?>
                                    <span class="text-xs font-bold text-gray-400"><i class="fa-solid fa-flag-checkered"></i> Sesi Berakhir</span>
                                <?php endif; ?>
                            </td>

                            <td class="px-6 py-4 font-bold text-gray-900 dark:text-white">
                                Rp <?= number_format($row['total_price'], 0, ',', '.') ?>
                            </td>

                            <td class="px-6 py-4 text-center">
                                <?php if ($row['status'] == 'pending') : ?>
                                    <span class="bg-yellow-100 text-yellow-800 text-xs font-bold px-2.5 py-1 rounded dark:bg-yellow-900 dark:text-yellow-300">Menunggu</span>
                                <?php elseif ($row['status'] == 'confirmed') : ?>
                                    <span class="bg-blue-100 text-blue-800 text-xs font-bold px-2.5 py-1 rounded dark:bg-blue-900 dark:text-blue-300"><i class="fa-solid fa-play mr-1"></i> Berjalan</span>
                                <?php else : ?>
                                    <span class="bg-gray-100 text-gray-800 text-xs font-bold px-2.5 py-1 rounded border border-gray-300 dark:bg-gray-700 dark:text-gray-300">Selesai</span>
                                <?php endif; ?>
                            </td>

                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center space-x-2">
                                    <?php if ($row['status'] == 'pending') : ?>
                                        <button onclick="confirmBooking('<?= base_url('admin/booking/status/' . $row['id'] . '/confirmed') ?>')" 
                                                class="text-white bg-indigo-600 hover:bg-indigo-700 focus:ring-4 focus:ring-indigo-300 font-medium rounded-lg text-xs px-3 py-2 shadow-sm"
                                                title="Terima Booking">
                                            <i class="fa-solid fa-check mr-1"></i> Konfirmasi
                                        </button>
                                    <?php elseif ($row['status'] == 'confirmed') : ?>
                                        <a href="<?= base_url('admin/booking/status/' . $row['id'] . '/completed') ?>" 
                                            class="text-white bg-green-600 hover:bg-green-700 focus:ring-4 focus:ring-green-300 font-medium rounded-lg text-xs px-3 py-2 shadow-sm"
                                            title="Tandai Selesai">
                                            <i class="fa-solid fa-flag-checkered mr-1"></i> Selesai
                                        </a>
                                    <?php endif; ?>

                                    <button onclick="confirmDelete('<?= base_url('admin/booking/delete/' . $row['id']) ?>')" 
                                            class="text-gray-500 bg-gray-100 hover:bg-red-600 hover:text-white focus:ring-4 focus:ring-red-300 font-medium rounded-lg text-xs px-3 py-2 transition-colors"
                                            title="Hapus">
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
            title: 'Hapus Data?',
            text: "Data booking ini akan dihapus permanen!",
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

    function confirmBooking(url) {
        Swal.fire({
            title: 'Konfirmasi Reservasi?',
            text: "Apakah Anda yakin ingin menyetujui pesanan ini? Waktu akan otomatis berjalan.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#4f46e5', 
            cancelButtonColor: '#6B7280',  
            confirmButtonText: 'Ya, Konfirmasi!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = url;
            }
        });
    }
    
    function showAddress(booking) {
        const addressHtml = `
            <div class="text-left space-y-2 text-sm text-gray-700 dark:text-gray-300">
                <p><strong>Organisasi:</strong> ${booking.organization || '-'}</p>
                <hr style="border-top: 1px solid #ccc; margin: 8px 0;">
                <p><strong>Provinsi:</strong> ${booking.province || '-'}</p>
                <p><strong>Kota / Kabupaten:</strong> ${booking.city || '-'}</p>
                <p><strong>Kecamatan:</strong> ${booking.district || '-'}</p>
                <p><strong>Kelurahan:</strong> ${booking.subdistrict || '-'}</p>
                <hr style="border-top: 1px solid #ccc; margin: 8px 0;">
                <p><strong>Alamat Lengkap (Jalan/No.):</strong> ${booking.address || '-'}</p>
                <p><strong>Catatan:</strong> ${booking.notes || 'Tidak ada catatan khusus.'}</p>
            </div>
        `;
        Swal.fire({ title: 'Detail Pengiriman Home Rental', html: addressHtml, icon: 'info', confirmButtonText: 'Tutup' });
    }

    document.addEventListener("DOMContentLoaded", function() {
        setInterval(function() {
            const timers = document.querySelectorAll('.countdown-timer-user'); 
            timers.forEach(timer => {
                let remaining = parseInt(timer.getAttribute('data-seconds'));
                if (remaining <= 0) {
                    timer.classList.remove('bg-green-100', 'text-green-800', 'dark:bg-green-900', 'dark:text-green-300', 'border-green-400');
                    timer.classList.add('bg-red-100', 'text-red-800', 'dark:bg-red-900', 'dark:text-red-300', 'border-red-400', 'animate-pulse');
                    timer.innerHTML = '<i class="fa-solid fa-clock-rotate-left mr-1"></i> Waktu Habis (Selesaikan!)';
                } else {
                    remaining--;
                    timer.setAttribute('data-seconds', remaining); 
                    const hours = Math.floor(remaining / 3600);
                    const minutes = Math.floor((remaining % 3600) / 60);
                    const seconds = remaining % 60;
                    const hDisplay = hours.toString().padStart(2, '0');
                    const mDisplay = minutes.toString().padStart(2, '0');
                    const sDisplay = seconds.toString().padStart(2, '0');
                    const timerTextElement = timer.querySelector('.timer-text-user');
                    if (timerTextElement) timerTextElement.innerText = `${hDisplay}:${mDisplay}:${sDisplay}`;
                }
            });
        }, 1000); 
    });
</script>
<?= $this->endSection() ?>