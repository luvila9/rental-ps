<?php
// ==========================================================
// --- LOGIKA PHP PEMROSESAN DATA & PREPARASI VARIABEL ---
// ==========================================================

// 1. Ambil status, default ke 'invalid' jika $booking kosong (ID tidak valid)
$currentStatus = strtolower($booking['status'] ?? 'invalid');

// 2. Tentukan apakah perlu menampilkan FORM PILIH PEMBAYARAN
$showPaymentForm = ($currentStatus == 'pending');

// Ambil detail yang dibutuhkan dari array $booking
$bookingCode = $booking['booking_code'] ?? 'N/A';
$status = $booking['status'] ?? 'invalid';

$pageTitle = $showPaymentForm ? 'Pilih Pembayaran' : 'Status Transaksi';

$totalPrice = $booking['total_price'] ?? 0;
$totalPriceFormatted = number_format($totalPrice, 0, ',', '.');

// Ambil data untuk display
$rentalType = $booking['rental_type'] ?? '';
$duration = $booking['duration'] ?? 'N/A';
$package = $booking['package'] ?? 'N/A';

// Tentukan detail lokasi berdasarkan tipe rental
$pcNumber = $booking['pc_number'] ?? ($booking['table_number'] ?? 'N/A');
$addressDetail = $booking['address'] ?? 'Tidak ada detail alamat'; 

$rentalTypeLabel = $rentalType === 'in_place' ? 'Di Tempat (On Site)' : 'Dibawa Pulang (Home Rental)';
$psLocationDetail = $rentalType === 'in_place' ? $pcNumber : $addressDetail;

// Tentukan tema warna notifikasi untuk status non-pending/invalid
$notificationClass = match ($currentStatus) {
    'paid', 'confirmed' => 'bg-green-800/50 border-green-700 text-green-300',
    'canceled', 'failed' => 'bg-red-800/50 border-red-700 text-red-300',
    default => 'bg-yellow-800/50 border-yellow-700 text-yellow-300',
};

// Tentukan teks judul notifikasi status
$notificationTitle = match ($currentStatus) {
    'paid' => 'Pembayaran Sudah Diterima',
    'confirmed' => 'Reservasi Anda Telah Dikonfirmasi!',
    'canceled' => 'Transaksi Dibatalkan',
    default => 'Pembayaran Sedang Diproses Admin'
};
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?> - <?= esc($bookingCode) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            background-color: #0f172a; 
        } 

        /* CSS KHUSUS UNTUK RADIO BUTTON KUSTOM */
        .ring-circle { 
            border: 2px solid #64748b; /* slate-500 */
            transition: all 150ms ease-in-out;
        }
        .dot-circle {
            background-color: white;
            transition: all 150ms ease-in-out;
            opacity: 0;
            width: 10px;
            height: 10px;
            border-radius: 9999px;
        }

        /* Menggunakan variable CSS di label untuk kontrol warna saat checked */
        .peer:checked ~ .payment-option-card {
            border-color: var(--checked-color);
            background-color: #334155; /* slate-700 */
        }
        .peer:checked ~ .payment-option-card .ring-circle {
            border-color: var(--checked-color);
            background-color: var(--checked-color);
        }
        .peer:checked ~ .payment-option-card .dot-circle {
            opacity: 1;
        }
    </style>
</head>
<body class="text-slate-200 min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-2xl bg-[#111827] rounded-2xl shadow-2xl border border-slate-800 overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-blue-800 h-2 w-full"></div>

        <div class="p-8 md:p-10">

            <?php if ($currentStatus == 'invalid'): ?>
                <h1 class="text-3xl font-bold text-white mb-2">Metode Pembayaran ❌</h1>
                <p class="text-slate-400 mb-8">Silakan pilih cara Anda ingin membayar.</p>
                <div class="p-6 bg-red-800/50 border border-red-700 rounded-lg text-center">
                    <p class="text-xl font-bold text-red-300 mb-2">Data Transaksi Tidak Ditemukan!</p>
                    <p class="text-red-400">Pastikan Anda mengakses tautan yang benar atau buat pemesanan baru.</p>
                    <a href="<?= base_url('/dashboard') ?>" class="mt-4 inline-block text-white bg-red-600 hover:bg-red-500 py-2 px-4 rounded-lg transition">Kembali ke Dashboard</a>
                </div>

            <?php elseif ($showPaymentForm): ?>
                <h1 class="text-3xl font-bold text-white mb-2">Pilih Pembayaran 💳</h1>
                <p class="text-slate-400 mb-8">Silakan pilih cara Anda ingin membayar total tagihan.</p>

                <form action="<?= base_url('payment/process') ?>" method="POST">

                    <input type="hidden" name="booking_id" value="<?= esc($booking['id']) ?>">
                    <input type="hidden" name="amount" value="<?= esc($totalPrice) ?>">

                    <div class="p-4 rounded-lg border border-slate-700 mb-4 bg-slate-800/50">
                        <h2 class="text-lg font-bold text-white mb-2">Detail Pemesanan #<?= esc($bookingCode) ?></h2>
                        
                        <p class="text-sm text-slate-400">
                            Tipe Rental: 
                            <span class="text-white font-medium"><?= $rentalTypeLabel ?></span>
                        </p>

                        <?php if ($rentalType === 'in_place'): ?>
                            <p class="text-sm text-slate-400">
                                Lokasi Bermain: <span class="text-yellow-400 whitespace-normal"> <?= esc($booking['pc_number']) ?> </span>
                            </p>
                        <?php else: ?>
                            <p class="text-sm text-slate-400">
                                Alamat Kirim: 
                                <span class="text-white"><?= esc($psLocationDetail) ?></span>
                            </p>
                        <?php endif; ?>
                        
                        <p class="text-sm text-slate-400 mt-2">
                            Durasi: <?= esc($duration) ?> jam | PS: <?= strtoupper(esc($package)) ?>
                        </p>
                    </div>

                    <div class="bg-slate-800/50 p-4 rounded-lg border border-slate-700 mb-8 flex justify-between items-center">
                        <span class="text-slate-400">Total Tagihan</span>
                        <span class="text-2xl font-bold text-green-400">Rp<?= $totalPriceFormatted ?></span>
                    </div>

                    <div class="mb-8 space-y-4">
                        
                        <label class="cursor-pointer relative block" style="--checked-color: #10b981;">
                            <input type="radio" name="payment_method" value="qris" class="peer sr-only" required>
                            <div class="payment-option-card rounded-xl border-2 border-slate-700 bg-slate-800 p-5 hover:bg-slate-700 transition-all flex items-center gap-4">
                                <div class="bg-white p-2 rounded-lg shrink-0">
                                    <svg class="w-8 h-8 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4h2v-4zM5 19h6m-6 0a3 3 0 100-6 3 3 0 000 6zM5 12V7m0 0a2 2 0 012-2h12a2 2 0 012 2v5m-2 0h-2m-2 0H7"></path></svg>
                                </div>
                                <div class="flex-1">
                                    <span class="block text-lg font-bold text-white">QRIS (Scan Barcode)</span>
                                    <span class="text-sm text-slate-400">GoPay, OVO, Dana, ShopeePay, LinkAja</span>
                                </div>
                                <div class="ring-circle w-6 h-6 rounded-full flex items-center justify-center">
                                    <div class="dot-circle"></div>
                                </div>
                            </div>
                        </label>

                        <label class="cursor-pointer relative block" style="--checked-color: #3b82f6;">
                            <input type="radio" name="payment_method" value="bank_transfer" class="peer sr-only" required>
                            <div class="payment-option-card rounded-xl border-2 border-slate-700 bg-slate-800 p-5 hover:bg-slate-700 transition-all flex items-center gap-4">
                                <div class="bg-white p-2 rounded-lg shrink-0">
                                    <svg class="w-8 h-8 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                                </div>
                                <div class="flex-1">
                                    <span class="block text-lg font-bold text-white">Transfer Bank Manual</span>
                                    <span class="text-sm text-slate-400">BCA, BNI, Mandiri (Cek Manual Admin)</span>
                                </div>
                                <div class="ring-circle w-6 h-6 rounded-full flex items-center justify-center">
                                    <div class="dot-circle"></div>
                                </div>
                            </div>
                        </label>
                    </div>

                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-lg transition duration-200 transform hover:scale-[1.01]">
                        Lanjut Pembayaran
                    </button>

                    <div class="mt-4 text-center">
                        <a href="<?= base_url('/booking') ?>" class="text-slate-400 hover:text-white text-sm">Batalkan Transaksi</a>
                    </div>
                </form>

            <?php else: ?>
                <h1 class="text-3xl font-bold text-white mb-2">Status Transaksi ⏳</h1>
                <p class="text-slate-400 mb-8">Status transaksi Anda saat ini:</p>

                <div class="p-6 border rounded-lg text-center <?= $notificationClass ?>">
                    <p class="text-xl font-bold mb-2">
                        <?= $notificationTitle ?>
                    </p>
                    <p class="text-sm opacity-80">
                        Status transaksi #<?= esc($bookingCode) ?> saat ini:
                        <span class="font-bold uppercase text-white"><?= esc($status) ?></span>.
                    </p>
                    <a href="<?= base_url('/dashboard') ?>" class="mt-4 inline-block text-white bg-blue-600 hover:bg-blue-500 py-2 px-4 rounded-lg transition">Lihat Status Terbaru di Dashboard</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>