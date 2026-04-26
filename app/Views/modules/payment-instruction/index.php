<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instruksi Pembayaran</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #0f172a; }
        /* Animasi untuk notifikasi copy */
        .copy-feedback { transition: opacity 0.3s ease; opacity: 0; }
        .copy-feedback.show { opacity: 1; }
    </style>
</head>
<body class="text-slate-200 min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-xl bg-[#111827] rounded-2xl shadow-2xl border border-slate-800 text-center overflow-hidden">
        
        <div class="bg-yellow-600 p-4">
            <h2 class="text-white font-bold text-lg">Menunggu Pembayaran</h2>
            <p class="text-yellow-100 text-sm">Selesaikan pembayaran sebelum batas waktu habis.</p>
        </div>

        <div class="p-8">
            <p class="text-slate-400 text-sm mb-2">Total yang harus dibayar:</p>
            <h1 class="text-4xl font-bold text-white mb-8">Rp<?= number_format($amount, 0, ',', '.') ?></h1>

            <div class="bg-slate-800 rounded-xl p-6 border border-slate-700 mb-8">
                
                <?php if($payment_method == 'qris'): ?>
                    
                    <h3 class="text-lg font-semibold text-white mb-4">Scan QRIS Berikut</h3>
                    <div class="bg-white p-4 inline-block rounded-lg mb-4">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/d/d0/QR_code_for_mobile_English_Wikipedia.svg" alt="QR Code" class="w-48 h-48 mx-auto">
                    </div>
                    <p class="text-sm text-slate-400">Buka aplikasi e-wallet (GoPay/Dana/OVO) atau Mobile Banking, lalu scan kode di atas.</p>
                
                <?php else: ?>
                    
                    <h3 class="text-lg font-semibold text-white mb-4">Transfer ke Rekening Berikut</h3>
                    
                    <div class="text-left space-y-4">
                        
                        <div class="bg-slate-900 p-4 rounded-lg flex items-center justify-between group">
                            <div>
                                <p class="text-xs text-slate-400 uppercase">Bank BCA</p>
                                <p class="text-xl font-mono font-bold text-white tracking-wider" id="rek-bca">1234567890</p>
                                <p class="text-sm text-slate-300">a.n Ubaidullah</p>
                            </div>
                            <div class="flex flex-col items-end">
                                <button onclick="copyToClipboard('rek-bca', this)" class="text-blue-400 hover:text-blue-300 text-sm font-semibold py-1 px-3 rounded hover:bg-blue-900/30 transition">
                                    Salin
                                </button>
                                <span class="text-[10px] text-green-400 copy-feedback">Tersalin!</span>
                            </div>
                        </div>
                        
                        <div class="bg-slate-900 p-4 rounded-lg flex items-center justify-between group">
                            <div>
                                <p class="text-xs text-slate-400 uppercase">Bank BRI</p>
                                <p class="text-xl font-mono font-bold text-white tracking-wider" id="rek-bri">000012345678</p>
                                <p class="text-sm text-slate-300">a.n Ubaidullah</p>
                            </div>
                            <div class="flex flex-col items-end">
                                <button onclick="copyToClipboard('rek-bri', this)" class="text-blue-400 hover:text-blue-300 text-sm font-semibold py-1 px-3 rounded hover:bg-blue-900/30 transition">
                                    Salin
                                </button>
                                <span class="text-[10px] text-green-400 copy-feedback">Tersalin!</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-4 p-3 bg-blue-900/30 rounded border border-blue-800 text-left">
                        <p class="text-sm text-blue-200">
                            <strong>Penting:</strong> Masukkan Kode Booking 
                            <span class="font-mono bg-blue-900 px-1 rounded select-all">#ORDER-<?= $booking_id ?></span> 
                            pada berita transfer.
                        </p>
                    </div>

                <?php endif; ?>

            </div>

            <form action="<?= base_url('dashboard') ?>" method="get">
                <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 rounded-lg transition shadow-lg mb-4 transform active:scale-95">
                    Saya Sudah Membayar
                </button>
            </form>
            
            <a href="<?= base_url('payment/index/'.$booking_id) ?>" class="text-slate-500 hover:text-slate-300 text-sm underline decoration-slate-600 underline-offset-4">
                Ganti Metode Pembayaran
            </a>
        </div>
    </div>

    <script>
        function copyToClipboard(elementId, btnElement) {
            // Ambil teks dari elemen ID
            const textToCopy = document.getElementById(elementId).innerText;
            
            // Lakukan copy
            navigator.clipboard.writeText(textToCopy).then(() => {
                // Tampilkan feedback visual
                const feedback = btnElement.nextElementSibling; // Mencari span.copy-feedback
                if (feedback) {
                    feedback.classList.add('show');
                    
                    // Hilangkan tulisan "Tersalin!" setelah 2 detik
                    setTimeout(() => {
                        feedback.classList.remove('show');
                    }, 2000);
                }
            }).catch(err => {
                console.error('Gagal menyalin: ', err);
            });
        }
    </script>

</body>
</html>