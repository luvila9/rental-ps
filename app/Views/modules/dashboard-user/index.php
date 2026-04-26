<?php
date_default_timezone_set('Asia/Jakarta');

$user = $user ?? [];
$bookings = $bookings ?? [];
$available_tournaments = $available_tournaments ?? [];
$my_tournaments = $my_tournaments ?? [];
$order_history = $order_history ?? [];
$products = $products ?? [];

$rawLastLogin = $user['last_login'] ?? null;
$safeTimestamp = time(); 
if (!empty($rawLastLogin)) {
    try {
        $dateTimeUtc = new DateTime($rawLastLogin, new DateTimeZone('UTC'));
        $dateTimeUtc->setTimezone(new DateTimeZone('Asia/Jakarta'));
        $lastLoginTs = $dateTimeUtc->getTimestamp();
        $safeTimestamp = ($lastLoginTs > 0) ? $lastLoginTs : time();
    } catch (Exception $e) { $safeTimestamp = time(); }
}

function getPackageDetails($row) {
    $packageName = ucfirst($row['package'] ?? 'N/A');
    $packageClass = 'text-white font-semibold';
    $isPsRental = false;
    $detailText = '';
    $icon = '';

    if ($row['package'] == 'ps5') { $packageName = 'PlayStation 5'; $packageClass = 'text-blue-400 font-semibold'; $isPsRental = true; } 
    elseif ($row['package'] == 'ps4') { $packageName = 'PlayStation 4'; $packageClass = 'text-indigo-400 font-semibold'; $isPsRental = true; } 
    elseif ($row['package'] == 'ps3') { $packageName = 'PlayStation 3'; $packageClass = 'text-purple-400 font-semibold'; $isPsRental = true; } 

    if ($isPsRental) {
        $rentalType = $row['rental_type'] ?? null;
        if ($rentalType === 'in_place') { $detailText = $row['pc_number'] ?? 'On Site'; $icon = '<i class="fa-solid fa-desktop text-slate-500"></i>'; } 
        else { $detailText = 'Home Rental'; $icon = '<i class="fa-solid fa-house text-slate-500"></i>'; }
    } else { $detailText = $row['pc_number'] ?? 'PC/Lama'; }

    $extraStatus = $row['sewa_ps'] ?? 0;
    $extraLabel = ''; $extraBadgeClass = '';
    if ($extraStatus == 1) {
        $extraLabel = $isPsRental ? '+ Stick Extra' : '+ Sewa PS';
        $extraBadgeClass = $isPsRental ? 'bg-slate-800 text-blue-400 border border-slate-700' : 'bg-slate-800 text-purple-400 border border-slate-700';
    }
    return ['packageName' => $packageName, 'packageClass' => $packageClass, 'detailText' => $detailText, 'icon' => $icon, 'extraLabel' => $extraLabel, 'extraBadgeClass' => $extraBadgeClass];
}

function getStatusClass($status) {
    return match(strtolower(trim($status))) {
        'pending', 'menunggu', 'unpaid' => 'bg-amber-500/10 text-amber-500 border border-amber-500/20',
        'confirmed', 'paid', 'served', 'cooking', 'diproses' => 'bg-emerald-500/10 text-emerald-500 border border-emerald-500/20',
        'completed', 'expired', 'finished' => 'bg-blue-500/10 text-blue-400 border border-blue-500/20', 
        'cancelled', 'dibatalkan' => 'bg-rose-500/10 text-rose-500 border border-rose-500/20',
        default => 'bg-slate-800 text-slate-400 border border-slate-700'
    };
}
?>

<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-950">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Dashboard Player - WARDA' ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Inter', sans-serif; scroll-behavior: smooth; }
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
        
        /* Clean Form Inputs */
        .input-solid { 
            background-color: #0f172a; 
            border: 1px solid #334155; 
            color: #f8fafc; 
            transition: all 0.2s; 
            color-scheme: dark; /* KUNCI UTAMA: Mengubah icon native (kalender/jam) menjadi putih/terang */
        }
        .input-solid:focus { border-color: #3b82f6; outline: none; box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1); }
        
        /* Efek hover pada icon kalender/jam */
        .input-solid::-webkit-calendar-picker-indicator {
            cursor: pointer;
            opacity: 0.6;
            transition: 0.2s;
        }
        .input-solid::-webkit-calendar-picker-indicator:hover {
            opacity: 1;
        }

        option { background-color: #0f172a; color: #f8fafc; }
        option:disabled { color: #ef4444; font-style: italic; }

        /* Custom Clean Radio */
        .payment-card { border: 1px solid #334155; background: #1e293b; transition: all 0.2s ease; cursor: pointer; }
        .payment-card:hover { border-color: #475569; }
        .peer:checked ~ .payment-card { border-color: #3b82f6; background-color: #1e293b; }
        .peer:checked ~ .payment-card .radio-indicator { border-color: #3b82f6; background-color: #3b82f6; }
        .peer:checked ~ .payment-card .radio-dot { opacity: 1; }
        .radio-indicator { border: 2px solid #475569; width: 20px; height: 20px; border-radius: 50%; display: flex; align-items: center; justify-content: center; transition: all 0.2s; }
        .radio-dot { background-color: white; opacity: 0; width: 8px; height: 8px; border-radius: 50%; transition: all 0.2s; }
    </style>
</head>

<body class="h-full text-slate-300">

    <div class="min-h-full pb-12">
        <nav class="bg-slate-900 border-b border-slate-800 sticky top-0 z-40">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex h-16 items-center justify-between">
                    <div class="flex items-center">
                        <div class="shrink-0 font-bold text-xl text-white flex items-center gap-3">
                            <img class="w-8 h-8" src="<?= base_url('img/6.png'); ?>" alt="logo" onerror="this.style.display='none'">
                            WARDA <span class="text-blue-500">PS</span>
                        </div>
                        <div class="hidden lg:block ml-10">
                            <div class="flex items-baseline space-x-2">
                                <a href="#" class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white">Dashboard</a>
                                <button onclick="openBookingModal()" class="rounded-lg px-4 py-2 text-sm font-medium text-slate-400 hover:bg-slate-800 hover:text-white transition">Buat Booking</button>
                                <a href="#marketplace-section" class="flex items-center gap-2 rounded-lg bg-slate-800 border border-slate-700 px-4 py-2 text-sm font-medium text-orange-500 hover:bg-slate-700 transition">
                                    <i class="fa-solid fa-utensils"></i> Food & Drink
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="hidden lg:flex items-center gap-6">
                        <div class="bg-slate-950 border border-slate-800 rounded-lg p-1 flex items-center gap-2 pr-3">
                            <div class="w-7 h-7 rounded bg-slate-800 flex justify-center items-center text-slate-400">
                                <i class="fa-solid fa-location-dot text-xs"></i>
                            </div>
                            <form action="<?= base_url('user/set_location') ?>" method="POST" class="m-0" id="form-location">
                                <?= csrf_field() ?>
                                <select name="location_id" onchange="confirmLocationChange(this)" class="bg-transparent text-slate-200 text-sm font-medium focus:ring-0 border-none outline-none cursor-pointer appearance-none">
                                    <option value="pusat" <?= $active_location == 'pusat' ? 'selected' : '' ?>>Pusat</option>
                                    <?php foreach($branches as $b): ?>
                                        <option value="<?= $b['id'] ?>" <?= $active_location == $b['id'] ? 'selected' : '' ?>>Cabang <?= esc($b['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </form>
                            <i class="fa-solid fa-chevron-down text-[10px] text-slate-600 pointer-events-none"></i>
                        </div>

                        <div class="flex items-center gap-4 pl-6 border-l border-slate-800">
                            <div class="text-right">
                                <div class="text-sm font-medium text-slate-200"><?= session()->get('username') ?></div>
                                <div class="text-[10px] text-slate-500"><?= session()->get('email') ?></div>
                            </div>
                            <a href="<?= base_url('/logout') ?>" class="tombol-logout w-9 h-9 rounded-lg bg-slate-800 flex items-center justify-center text-slate-400 hover:bg-rose-500/10 hover:text-rose-500 transition border border-slate-700">
                                <i class="fa-solid fa-power-off"></i>
                            </a>
                        </div>
                    </div>

                    <div class="-mr-2 flex lg:hidden">
                        <button type="button" onclick="toggleMobileMenu()" class="inline-flex items-center justify-center rounded-lg bg-slate-900 p-2 text-slate-400 hover:bg-slate-800 border border-slate-800">
                            <i class="fa-solid fa-bars text-lg"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="hidden lg:hidden bg-slate-950 border-t border-slate-800" id="mobile-menu">
                <div class="space-y-1 px-4 pb-4 pt-4">
                    <form action="<?= base_url('user/set_location') ?>" method="POST" class="mb-4">
                        <?= csrf_field() ?>
                        <label class="text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1 block">Lokasi Aktif</label>
                        <select name="location_id" onchange="confirmLocationChange(this)" class="w-full bg-slate-900 text-slate-200 text-sm rounded-lg border border-slate-800 p-3 outline-none focus:border-blue-500">
                            <option value="pusat" <?= $active_location == 'pusat' ? 'selected' : '' ?>>Pusat</option>
                            <?php foreach($branches as $b): ?><option value="<?= $b['id'] ?>" <?= $active_location == $b['id'] ? 'selected' : '' ?>>Cabang <?= esc($b['name']) ?></option><?php endforeach; ?>
                        </select>
                    </form>
                    <a href="#" class="block rounded-lg bg-slate-800 px-4 py-3 text-sm font-medium text-white border border-slate-700">Dashboard</a>
                    <button onclick="openBookingModal()" class="w-full text-left block rounded-lg px-4 py-3 text-sm font-medium text-slate-400 hover:bg-slate-800 transition">Buat Booking</button>
                    <a href="#marketplace-section" class="block rounded-lg px-4 py-3 text-sm font-medium text-orange-500 hover:bg-slate-800 transition">Food & Drink</a>
                    <div class="pt-4 mt-2 border-t border-slate-800">
                        <a href="<?= base_url('/logout') ?>" class="tombol-logout block rounded-lg px-4 py-3 text-sm font-medium text-rose-500 bg-slate-900 text-center border border-slate-800 transition">Sign Out</a>
                    </div>
                </div>
            </div>
        </nav>
        
        <header class="py-8">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row sm:justify-between sm:items-end gap-4">
                <div>
                    <h1 class="text-3xl font-semibold text-white tracking-tight">Halo, <?= explode(' ', session()->get('username'))[0] ?>.</h1>
                    <p class="text-sm text-slate-500 mt-1">Ini adalah ringkasan aktivitas rental Anda.</p>
                </div>
                <div class="text-right">
                    <div id="clock" class="text-2xl font-mono font-bold text-slate-300">00:00:00</div>
                    <div class="text-xs text-slate-500 mt-1"><?= date('l, d M Y') ?></div>
                </div>
            </div>
        </header>

        <main>
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3 mb-10">
                    <div class="bg-slate-900 rounded-xl border border-slate-800 p-5 flex items-center">
                        <div class="w-12 h-12 rounded-lg bg-slate-800 flex justify-center items-center shrink-0 border border-slate-700">
                            <i class="fa-solid fa-calendar text-slate-400"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-xs font-medium text-slate-500">Bergabung Sejak</p>
                            <p class="text-base font-semibold text-slate-200"><?= date('d M Y', strtotime($user['created_at'] ?? 'now')) ?></p>
                        </div>
                    </div>
                    
                    <div class="bg-slate-900 rounded-xl border border-slate-800 p-5 flex items-center">
                        <div class="w-12 h-12 rounded-lg bg-slate-800 flex justify-center items-center shrink-0 border border-slate-700">
                            <i class="fa-solid fa-clock-rotate-left text-slate-400"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-xs font-medium text-slate-500">Terakhir Login</p>
                            <p class="text-base font-semibold text-slate-200" id="last-login-time" data-timestamp="<?= $safeTimestamp ?>">Loading...</p>
                        </div>
                    </div>
                    
                    <div class="bg-slate-900 rounded-xl border border-slate-800 p-5 flex items-center">
                        <div class="w-12 h-12 rounded-lg bg-amber-500/10 flex justify-center items-center shrink-0 border border-amber-500/20">
                            <i class="fa-solid fa-crown text-amber-500"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-xs font-medium text-slate-500">Status Member</p>
                            <p class="text-base font-semibold text-amber-500">VIP Player</p>
                        </div>
                    </div>
                </div>
                
                <div class="mb-10">
                    <div class="flex justify-between items-end mb-4">
                        <h2 class="text-lg font-semibold text-white flex items-center gap-2">
                            <i class="fa-solid fa-desktop text-blue-500"></i> Riwayat Reservasi PC/PS
                        </h2>
                    </div>

                    <div class="overflow-hidden rounded-xl border border-slate-800 bg-slate-900">
                        <div class="overflow-x-auto scrollbar-hide"> 
                            <table class="min-w-full divide-y divide-slate-800">
                                <thead class="bg-slate-950">
                                    <tr>
                                        <th class="py-4 pl-6 pr-3 text-left text-xs font-medium text-slate-400 uppercase tracking-wider">Kode</th>
                                        <th class="px-3 py-4 text-left text-xs font-medium text-slate-400 uppercase tracking-wider">Detail</th>
                                        <th class="px-3 py-4 text-left text-xs font-medium text-slate-400 uppercase tracking-wider">Jadwal & Waktu</th>
                                        <th class="px-3 py-4 text-left text-xs font-medium text-slate-400 uppercase tracking-wider">Total</th>
                                        <th class="px-3 py-4 text-left text-xs font-medium text-slate-400 uppercase tracking-wider">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-800 bg-slate-900">
                                    <?php if(empty($bookings)): ?>
                                        <tr><td colspan="5" class="py-10 text-center text-sm text-slate-500">Belum ada riwayat reservasi.</td></tr>
                                    <?php else: foreach($bookings as $row): ?>
                                        <?php 
                                            $details = getPackageDetails($row); 
                                            $statusClass = getStatusClass($row['status']);
                                            $bookingDateTime = $row['start_time'] ?? ($row['booking_date'] . ' ' . $row['start_time'] ?? 'now'); 
                                            
                                            $isConfirmed = strtolower($row['status']) === 'confirmed';
                                            $startTimestamp = strtotime($bookingDateTime);
                                            $multiplier = ($row['rental_type'] == 'home_rental') ? 86400 : 3600;
                                            $endTimestamp = $startTimestamp + (($row['duration'] ?? 0) * $multiplier);
                                            $secondsRemaining = $endTimestamp - time();
                                            
                                            $displayTimeStatus = '';
                                            $isExpired = false;

                                            if ($isConfirmed) {
                                                if ($secondsRemaining <= 0) {
                                                    $isExpired = true; $statusClass = getStatusClass('expired'); 
                                                    $displayTimeStatus = '<span class="inline-flex items-center gap-1 text-rose-400 text-xs font-medium mt-1"><i class="fa-solid fa-clock-rotate-left text-[10px]"></i> Habis</span>';
                                                } else {
                                                    $displayTimeStatus = '<span class="countdown-timer-user inline-flex items-center gap-1 text-emerald-400 text-xs font-medium mt-1" data-seconds="' . $secondsRemaining . '"><i class="fa-solid fa-stopwatch"></i> <span class="timer-text-user">--:--:--</span></span>';
                                                }
                                            }
                                        ?>
                                        <tr class="hover:bg-slate-800/50 transition-colors">
                                            <td class="py-4 pl-6 pr-3 text-sm text-slate-300 font-mono">
                                                <?= esc($row['booking_code']) ?>
                                            </td>
                                            <td class="px-3 py-4">
                                                <div class="<?= $details['packageClass'] ?> text-sm"><?= $details['packageName'] ?></div>
                                                <div class="flex items-center gap-2 mt-1 flex-wrap">
                                                    <span class="text-xs text-slate-500">
                                                        <?= $details['icon'] ?> <?= esc($details['detailText']) ?>
                                                    </span>
                                                    <?php if (!empty($details['extraLabel'])): ?>
                                                        <span class="inline-flex items-center gap-1 <?= $details['extraBadgeClass'] ?> px-2 py-0.5 text-[10px] font-medium rounded">
                                                            <?= $details['extraLabel'] ?>
                                                        </span>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                            <td class="px-3 py-4 text-sm text-slate-300">
                                                <div><?= date('d M Y', strtotime($bookingDateTime)) ?></div>
                                                <div class="text-xs text-slate-500 mt-0.5">
                                                    Jam <?= date('H:i', strtotime($bookingDateTime)) ?> • <?= esc($row['duration']) ?> <?= ($row['rental_type'] == 'home_rental') ? 'Hari' : 'Jam' ?>
                                                </div>
                                                <?= $displayTimeStatus; ?>
                                            </td>
                                            <td class="px-3 py-4 text-sm font-semibold text-slate-200">
                                                Rp <?= number_format($row['total_price'] ?? 0, 0, ',', '.') ?>
                                            </td>
                                            <td class="px-3 py-4">
                                                <span class="inline-flex items-center rounded-md px-2.5 py-1 text-xs font-medium <?= $statusClass ?>">
                                                    <?= $isExpired ? 'Expired' : ucfirst($row['status'] ?? 'N/A') ?>
                                                </span>
                                            </td>
                                        </tr>
                                <?php endforeach; endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mb-10">
                    <div class="flex justify-between items-end mb-4">
                        <h2 class="text-lg font-semibold text-white flex items-center gap-2">
                            <i class="fa-solid fa-burger text-orange-500"></i> Pemesanan F&B
                        </h2>
                    </div>

                    <div class="overflow-hidden rounded-xl border border-slate-800 bg-slate-900 riwayat-fnb-table">
                        <div class="overflow-x-auto scrollbar-hide">
                            <table class="min-w-full divide-y divide-slate-800">
                                <thead class="bg-slate-950">
                                    <tr>
                                        <th class="py-4 pl-6 pr-3 text-left text-xs font-medium text-slate-400 uppercase tracking-wider whitespace-nowrap">Order ID</th>
                                        <th class="px-3 py-4 text-left text-xs font-medium text-slate-400 uppercase tracking-wider whitespace-nowrap">Tanggal</th>
                                        <th class="px-3 py-4 text-left text-xs font-medium text-slate-400 uppercase tracking-wider whitespace-nowrap">Metode</th>
                                        <th class="px-3 py-4 text-left text-xs font-medium text-slate-400 uppercase tracking-wider whitespace-nowrap">Total</th>
                                        <th class="px-3 py-4 text-left text-xs font-medium text-slate-400 uppercase tracking-wider whitespace-nowrap">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-800 bg-slate-900">
                                    <?php if(empty($order_history)): ?>
                                        <tr><td colspan="5" class="py-10 text-center text-sm text-slate-500">Belum ada pesanan F&B.</td></tr>
                                    <?php else: foreach($order_history as $order): 
                                            $rawStatus = strtolower(trim($order['status'] ?? ''));
                                            $displayStatus = $rawStatus === '-' || $rawStatus === '0' || empty($rawStatus) ? 'pending' : str_replace(['qris/', '/transfer'], '', $rawStatus);
                                            $statusColor = getStatusClass($displayStatus);
                                            $orderCode = esc($order['order_code'] ?? 'N/A');
                                            $createdAt = date('d M Y, H:i', strtotime($order['created_at'] ?? 'now'));
                                            $paymentMethod = esc($order['payment_method'] ?? '-');
                                            $totalPrice = number_format($order['total_price'] ?? 0, 0, ',', '.');
                                            $location = esc($order['pc_number'] ?? 'N/A');
                                            $detailsJson = json_encode($order['details'] ?? []);
                                            
                                            $onClickEvent = "showInvoiceDetails('#{$orderCode}', '{$createdAt}', '{$paymentMethod}', 'Rp {$totalPrice}', '".ucfirst($displayStatus)."','{$location}',{$detailsJson})";
                                        ?>
                                            <tr class="hover:bg-slate-800/50 transition-colors cursor-pointer group" onclick="<?= $onClickEvent ?>">
                                                <td class="py-4 pl-6 pr-3 text-sm text-slate-300 font-mono flex items-center gap-2">
                                                    #<?= $orderCode ?>
                                                    <i class="fa-solid fa-up-right-from-square text-[10px] text-slate-600 group-hover:text-blue-400 transition-colors"></i>
                                                </td>
                                                <td class="px-3 py-4 text-sm text-slate-400"><?= $createdAt ?></td>
                                                <td class="px-3 py-4 text-sm text-slate-400"><?= $paymentMethod ?></td>
                                                <td class="px-3 py-4 text-sm font-semibold text-slate-200">Rp <?= $totalPrice ?></td>
                                                <td class="px-3 py-4">
                                                    <span class="status-badge inline-flex items-center rounded-md px-2.5 py-1 text-xs font-medium <?= $statusColor ?>">
                                                        <?= ucfirst($displayStatus) ?>
                                                    </span>
                                                </td>
                                            </tr>
                                    <?php endforeach; endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <div id="marketplace-section" class="pt-8 pb-6 border-t border-slate-800">
                    <div class="mb-6">
                        <h2 class="text-xl font-semibold text-white flex items-center gap-2">
                            <i class="fa-solid fa-store text-orange-500"></i> Jajan Corner
                        </h2>
                        <p class="text-slate-500 text-sm mt-1">Pesan cemilan & minuman favoritmu ke meja.</p>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                        <?php if(!empty($products) && is_array($products)): ?>
                            <?php foreach($products as $item): 
                                $namaFileGambar = $item['image'] ?? null; 
                                $imageUrl = !empty($namaFileGambar) ? base_url('uploads/' . $namaFileGambar) : 'https://via.placeholder.com/300?text=No+Image';
                            ?>
                            <div class="rounded-xl border border-slate-800 bg-slate-900 overflow-hidden hover:border-slate-600 transition-colors flex flex-col">
                                <div class="aspect-[4/3] w-full bg-slate-800 relative">
                                    <div class="absolute top-2 left-2 z-10 bg-slate-900/80 backdrop-blur border border-slate-700 rounded px-2 py-1 text-[10px] font-medium text-slate-300 uppercase">
                                        <?= esc($item['category'] ?? 'Snack') ?>
                                    </div>
                                    <img src="<?= $imageUrl ?>" onerror="this.onerror=null;this.src='https://via.placeholder.com/300?text=Error';" alt="Produk" class="h-full w-full object-cover object-center">
                                </div>

                                <div class="p-4 flex-1 flex flex-col justify-between">
                                    <div>
                                        <h3 class="text-base font-semibold text-slate-200 leading-tight mb-1"><?= esc($item['name'] ?? 'Nama Produk') ?></h3>
                                        <p class="text-xs text-slate-500">Brand: <?= esc($item['brand'] ?? '-') ?></p>
                                    </div>
                                    
                                    <div class="mt-4 flex items-center justify-between">
                                        <p class="text-lg font-semibold text-white">Rp <?= number_format($item['price'] ?? 0, 0, ',', '.') ?></p>
                                        <button 
                                            onclick="addToCart(
                                                '<?= esc(addslashes($item['id'])) ?>', 
                                                '<?= esc(addslashes($item['name'] ?? '')) ?>', 
                                                <?= $item['price'] ?? 0 ?>, 
                                                '<?= esc(addslashes($imageUrl)) ?>',
                                                '<?= esc(addslashes($item['category'] ?? '')) ?>'
                                            )"
                                            type="button"
                                            class="w-9 h-9 flex items-center justify-center rounded-lg bg-blue-600 text-white hover:bg-blue-500 transition-colors">
                                            <i class="fa-solid fa-plus text-sm"></i>
                                        </button>
                                        <span id="stock-qty-<?= esc($item['id']) ?>" class="hidden"><?= esc($item['stock'] ?? 0) ?></span>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="col-span-full py-12 flex flex-col items-center justify-center rounded-xl border border-slate-800 bg-slate-900 text-slate-500">
                                <i class="fa-solid fa-box-open text-3xl mb-3"></i>
                                <p class="text-sm">Marketplace sedang disiapkan.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div id="tournament-section" class="pt-8 pb-10 border-t border-slate-800">
                    <div class="mb-6">
                        <h2 class="text-xl font-semibold text-white flex items-center gap-2">
                            <i class="fa-solid fa-trophy text-amber-400"></i> Turnamen E-Sports
                        </h2>
                    </div>
                    
                    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4 mb-8">
                        <?php if(!empty($available_tournaments)): foreach($available_tournaments as $t): ?>
                            <div class="bg-slate-900 rounded-xl border border-slate-800 p-5 flex flex-col justify-between">
                                <div>
                                    <div class="flex justify-between items-start mb-4">
                                        <span class="bg-slate-800 text-indigo-400 text-[10px] font-semibold px-2 py-1 rounded border border-slate-700 uppercase">
                                            <?= esc($t['game_title']) ?>
                                        </span>
                                        <span class="text-xs text-slate-500"><i class="fa-regular fa-calendar mr-1"></i> <?= date('d M Y', strtotime($t['event_date'])) ?></span>
                                    </div>
                                    <h4 class="text-white font-semibold mb-2 text-lg leading-tight"><?= esc($t['title']) ?></h4>
                                    <p class="text-xs text-slate-400 mb-4"><i class="fa-solid fa-location-dot"></i> <?= empty($t['cabang_name']) ? 'WARDA Pusat' : 'Cabang ' . esc($t['cabang_name']) ?></p>
                                    
                                    <div class="flex justify-between items-end border-t border-slate-800 pt-3">
                                        <div>
                                            <p class="text-[10px] text-slate-500 mb-0.5">Prize Pool</p>
                                            <div class="text-amber-500 font-semibold text-sm">Rp <?= number_format($t['prize_pool'], 0, ',', '.') ?></div>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-[10px] text-slate-500 mb-0.5">Slot</p>
                                            <div class="text-slate-300 text-sm"><?= $t['current_slots'] ?> / <?= $t['max_slots'] ?></div>
                                        </div>
                                    </div>
                                </div>
                                <button onclick="openTournamentModal('<?= $t['id'] ?>', '<?= esc(addslashes($t['title'])) ?>')" class="w-full mt-4 bg-slate-800 text-slate-300 border border-slate-700 hover:bg-slate-700 hover:text-white py-2 rounded-lg text-sm transition-colors font-medium">
                                    Daftar Turnamen
                                </button>
                            </div>
                        <?php endforeach; else: ?>
                            <div class="col-span-full py-8 text-center rounded-xl border border-slate-800 bg-slate-900 text-slate-500">
                                <p class="text-sm">Belum ada turnamen yang tersedia.</p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <h3 class="text-sm font-semibold text-slate-400 mb-3">Riwayat Pendaftaran Turnamen</h3>
                    <div class="overflow-hidden rounded-xl border border-slate-800 bg-slate-900">
                        <div class="overflow-x-auto scrollbar-hide">
                            <table class="min-w-full divide-y divide-slate-800">
                                <thead class="bg-slate-950">
                                    <tr>
                                        <th class="py-3 pl-6 pr-3 text-left text-xs font-medium text-slate-400 uppercase tracking-wider">Turnamen</th>
                                        <th class="px-3 py-3 text-left text-xs font-medium text-slate-400 uppercase tracking-wider">Tim / IGN</th>
                                        <th class="px-3 py-3 text-left text-xs font-medium text-slate-400 uppercase tracking-wider">Tanggal Event</th>
                                        <th class="px-3 py-3 text-left text-xs font-medium text-slate-400 uppercase tracking-wider">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-800">
                                    <?php if(empty($my_tournaments)): ?>
                                        <tr><td colspan="4" class="py-6 text-center text-sm text-slate-500">Belum ada pendaftaran turnamen.</td></tr>
                                    <?php else: foreach($my_tournaments as $mt): ?>
                                        <tr class="hover:bg-slate-800/30">
                                            <td class="py-3 pl-6 pr-3 text-sm font-medium text-slate-200">
                                                <?= esc($mt['title']) ?> <span class="text-xs text-slate-500 ml-1">(<?= esc($mt['game_title']) ?>)</span>
                                            </td>
                                            <td class="px-3 py-3 text-sm text-slate-300">
                                                <?= esc($mt['team_name']) ?> <span class="text-xs text-slate-500 ml-1">(<?= esc($mt['in_game_name']) ?>)</span>
                                            </td>
                                            <td class="px-3 py-3 text-sm text-slate-400"><?= date('d M Y', strtotime($mt['event_date'])) ?></td>
                                            <td class="px-3 py-3">
                                                <?php 
                                                    $colorClass = match($mt['status']) { 'approved' => 'text-emerald-500', 'rejected' => 'text-rose-500', default => 'text-amber-500' };
                                                    $statusText = match($mt['status']) { 'approved' => 'Disetujui', 'rejected' => 'Ditolak', default => 'Menunggu' };
                                                ?>
                                                <span class="text-xs font-semibold <?= $colorClass ?>"><?= $statusText ?></span>
                                            </td>
                                        </tr>
                                    <?php endforeach; endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div> 
        </main>
    </div> 
    
    <button onclick="toggleCart()" class="fixed bottom-6 right-6 z-40 w-14 h-14 bg-blue-600 hover:bg-blue-500 text-white rounded-full shadow-lg flex items-center justify-center transition-colors">
        <div class="relative">
            <i class="fa-solid fa-basket-shopping text-xl"></i>
            <span id="cart-count" class="absolute -top-2 -right-3 bg-rose-500 text-white text-[10px] font-bold rounded-full min-w-[20px] h-5 flex items-center justify-center px-1 border border-rose-600 transform scale-0 transition-transform duration-300">0</span>
        </div>
    </button>

    <div id="cart-modal" class="fixed inset-0 z-50 hidden">
        <div class="absolute inset-0 bg-slate-950/80 backdrop-blur-sm transition-opacity opacity-0" id="cart-backdrop" onclick="toggleCart()"></div>
        <div class="absolute right-0 top-0 h-full w-full max-w-md bg-slate-900 border-l border-slate-800 shadow-2xl transform translate-x-full transition-transform duration-300 flex flex-col" id="cart-panel">
            
            <div class="flex items-center justify-between p-5 border-b border-slate-800 bg-slate-950 shrink-0">
                <h2 class="text-base font-semibold text-white flex items-center gap-2">
                    <i class="fa-solid fa-shopping-basket text-orange-500"></i> Keranjang
                </h2>
                <button onclick="toggleCart()" class="text-slate-400 hover:text-white transition-colors">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div class="flex-1 overflow-y-auto p-4 space-y-3 scrollbar-hide" id="cart-items-container">
                <div class="h-full flex flex-col items-center justify-center text-center opacity-50">
                    <i class="fa-solid fa-bag-shopping text-4xl text-slate-600 mb-3"></i>
                    <p class="text-sm font-medium text-slate-400">Keranjang masih kosong.</p>
                </div>
            </div>

            <div class="p-5 border-t border-slate-800 bg-slate-950 shrink-0">
                <div class="mb-4">
                    <label class="text-[10px] font-semibold text-slate-500 uppercase tracking-widest mb-2 block">Lokasi Pengantaran</label>
                    <?php if(!empty($active_table)): ?>
                        <div class="bg-slate-800 border border-slate-700 p-3 rounded-lg flex justify-between items-center">
                            <span class="text-white font-semibold text-sm"><?= esc($active_table) ?></span>
                            <span class="text-[10px] text-emerald-500 font-medium">Terkonfirmasi</span>
                        </div>
                        <input type="hidden" id="table_number_delivery" value="<?= esc($active_table) ?>">
                    <?php else: ?>
                        <div class="bg-rose-500/10 border border-rose-500/20 p-3 rounded-lg">
                            <p class="text-rose-400 font-medium text-xs">Belum Ada Meja Aktif</p>
                            <p class="text-[10px] text-rose-400/70 mt-0.5">Tunggu admin konfirmasi pesanan PS.</p>
                        </div>
                        <input type="hidden" id="table_number_delivery" value="">
                    <?php endif; ?>
                </div>

                <div class="mb-5">
                    <label class="text-[10px] font-semibold text-slate-500 uppercase tracking-widest mb-2 block">Metode Pembayaran</label>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="cursor-pointer block relative" style="--checked-color: #3b82f6;">
                            <input type="radio" name="payment_method" value="QRIS" class="peer sr-only" onchange="updateCheckoutButtonState()">
                            <div class="payment-card rounded-lg p-2.5 flex items-center justify-between">
                                <span class="text-slate-300 text-xs font-medium">QRIS</span>
                                <div class="radio-indicator"><div class="radio-dot"></div></div>
                            </div>
                        </label>
                        <label class="cursor-pointer block relative" style="--checked-color: #3b82f6;">
                            <input type="radio" name="payment_method" value="Transfer" class="peer sr-only" onchange="updateCheckoutButtonState()">
                            <div class="payment-card rounded-lg p-2.5 flex items-center justify-between">
                                <span class="text-slate-300 text-xs font-medium">Transfer</span>
                                <div class="radio-indicator"><div class="radio-dot"></div></div>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="flex justify-between items-center mb-4 border-t border-slate-800 pt-4">
                    <span class="text-sm font-medium text-slate-400">Total Bayar</span>
                    <span class="text-xl font-bold text-white" id="cart-total">Rp 0</span>
                </div>
                
                <button onclick="checkout()" id="btn-checkout" class="w-full bg-blue-600 text-white font-medium py-3 rounded-lg hover:bg-blue-500 transition-colors disabled:opacity-50 disabled:bg-slate-800 disabled:text-slate-500 disabled:cursor-not-allowed" disabled>
                    Pilih Pembayaran
                </button>
            </div>
        </div>
    </div>

    <div id="payment-modal" class="fixed inset-0 z-[70] hidden items-center justify-center bg-slate-950/80 backdrop-blur-sm p-4">
        <div class="bg-slate-900 rounded-2xl w-full max-w-sm border border-slate-800 p-6 shadow-xl">
            <h3 class="text-lg font-semibold text-white mb-5 text-center" id="payment-title">Pembayaran F&B</h3>
            
            <div id="view-qris" class="hidden text-center">
                <div class="bg-white p-2 rounded-xl inline-block mb-3">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/d/d0/QR_code_for_mobile_English_Wikipedia.svg" class="w-40 mx-auto rounded">
                </div>
                <p class="text-slate-400 text-xs mb-4">Scan menggunakan e-Wallet / M-Banking.</p>
                <div class="bg-slate-950 rounded-lg p-3 border border-slate-800">
                    <p class="text-[10px] uppercase font-medium text-slate-500 mb-0.5">Total</p>
                    <p class="text-xl font-bold text-emerald-400" id="qris-amount">Rp 0</p>
                </div>
            </div>

            <div id="view-transfer" class="hidden">
                <div class="bg-slate-950 p-4 rounded-xl mb-4 border border-slate-800">
                    <div class="text-xs font-semibold text-slate-400 mb-2">BANK BCA</div>
                    <p class="text-2xl font-mono font-bold text-white tracking-wider mb-1">1234567890</p>
                    <p class="text-xs text-slate-500">a.n. PT WARDA SEJAHTERA</p>
                </div>
                <div class="bg-slate-950 rounded-xl p-3 border border-slate-800 text-center">
                    <p class="text-[10px] uppercase font-medium text-slate-500 mb-0.5">Total</p>
                    <p class="text-xl font-bold text-emerald-400" id="transfer-amount">Rp 0</p>
                </div>
            </div>

            <div class="mt-6 space-y-2">
                <button onclick="finishPayment()" class="w-full bg-blue-600 text-white hover:bg-blue-500 font-medium py-2.5 rounded-lg transition-colors">
                    Selesai & Proses
                </button>
                <button onclick="closePaymentModal()" class="w-full bg-transparent text-slate-400 hover:text-white font-medium py-2.5 rounded-lg transition-colors">
                    Batal
                </button>
            </div>
        </div>
    </div>

    <div id="tour-modal" class="fixed inset-0 z-[70] hidden items-center justify-center bg-slate-950/80 backdrop-blur-sm p-4 opacity-0 transition-opacity duration-300">
        <div class="bg-slate-900 rounded-2xl w-full max-w-md border border-slate-800 overflow-hidden shadow-xl transform scale-95 transition-transform duration-300" id="tour-content">
            <div class="bg-slate-800 p-5 border-b border-slate-700 flex justify-between items-center">
                <div>
                    <h3 class="text-base font-semibold text-white">Daftar Turnamen</h3>
                    <p class="text-slate-400 text-xs mt-0.5" id="modal_tour_title">-</p>
                </div>
                <button onclick="closeTournamentModal()" class="text-slate-500 hover:text-white"><i class="fa-solid fa-xmark"></i></button>
            </div>
            
            <form action="<?= base_url('turnamen/store-participant') ?>" method="POST" class="p-5 space-y-4">
                <?= csrf_field() ?>
                <input type="hidden" name="tournament_id" id="modal_tour_id">

                <div>
                    <label class="block text-[10px] font-semibold text-slate-400 uppercase mb-1.5">Nama Tim</label>
                    <input type="text" name="team_name" required class="input-solid w-full text-sm p-2.5 rounded-lg">
                </div>
                <div>
                    <label class="block text-[10px] font-semibold text-slate-400 uppercase mb-1.5">IGN Kapten</label>
                    <input type="text" name="in_game_name" required class="input-solid w-full text-sm p-2.5 rounded-lg">
                </div>
                <div>
                    <label class="block text-[10px] font-semibold text-slate-400 uppercase mb-1.5">WhatsApp</label>
                    <input type="number" name="whatsapp" required class="input-solid w-full text-sm p-2.5 rounded-lg">
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-500 text-white font-medium py-3 rounded-lg transition-colors">Kirim Pendaftaran</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modalBooking" class="fixed inset-0 z-[60] hidden items-center justify-center bg-slate-950/80 backdrop-blur-sm p-2 sm:p-4 overflow-y-auto">
        <div class="bg-slate-900 w-full max-w-2xl rounded-2xl border border-slate-800 shadow-2xl relative my-auto">
            
            <div class="flex justify-between items-center p-5 border-b border-slate-800 bg-slate-950 rounded-t-2xl sticky top-0 z-20">
                <h3 class="text-lg font-semibold text-white flex items-center gap-2">
                    <i class="fa-solid fa-gamepad text-blue-500"></i> Buat Reservasi
                </h3>
                <button onclick="closeBookingModal()" class="text-slate-500 hover:text-white transition"><i class="fa-solid fa-xmark"></i></button>
            </div>
            
            <div class="p-5 sm:p-6">
                <form id="bookingForm">
                    <input type="hidden" name="<?= csrf_token() ?>" id="booking_csrf" value="<?= csrf_hash() ?>">
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-2">
                        
                        <div class="col-span-1 sm:col-span-2">
                            <label class="block text-[10px] font-semibold text-slate-400 uppercase mb-1.5">Tipe Rental</label>
                            <div class="flex gap-3">
                                <label class="flex-1 cursor-pointer relative block" style="--checked-color: #3b82f6;">
                                    <input type="radio" name="rental_type" value="in_place" class="peer sr-only" checked>
                                    <div class="payment-card rounded-lg p-3 text-center">
                                        <span class="text-slate-300 text-sm font-medium">Di Tempat</span>
                                    </div>
                                </label>
                                <label class="flex-1 cursor-pointer relative block" style="--checked-color: #3b82f6;">
                                    <input type="radio" name="rental_type" value="home_rental" class="peer sr-only">
                                    <div class="payment-card rounded-lg p-3 text-center">
                                        <span class="text-slate-300 text-sm font-medium">Dibawa Pulang</span>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-[10px] font-semibold text-slate-400 uppercase mb-1.5">Tipe PlayStation</label>
                                <select name="package" id="selectPS" class="input-solid w-full text-sm rounded-lg p-3" required>
                                    <option value="">Pilih Tipe PS</option>
                                    <option value="ps3">PlayStation 3 (PS3)</option>
                                    <option value="ps4">PlayStation 4 (PS4)</option>
                                    <option value="ps5">PlayStation 5 (PS5)</option>
                                </select>
                                <p class="text-[10px] text-slate-500 mt-1" id="ps_price_info">-</p>
                            </div>

                            <label class="flex items-center bg-slate-950 p-3 rounded-lg border border-slate-800 cursor-pointer">
                                <input type="checkbox" name="extra_stick" id="checkExtra" value="1" class="w-4 h-4 rounded border-slate-600 text-blue-500 focus:ring-blue-500 bg-slate-800">
                                <div class="ml-3">
                                    <span class="block text-sm text-slate-300 font-medium">Tambah Stick Extra</span>
                                    <span id="labelExtraPrice" class="text-[10px] text-slate-500"></span>
                                </div>
                            </label>
                        </div>

                        <div class="space-y-4">
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-[10px] font-semibold text-slate-400 uppercase mb-1.5">Tgl Main</label>
                                    <input type="date" name="booking_date" id="inputBookingDate" class="input-solid w-full text-sm rounded-lg p-3 check-trigger" required>
                                </div>
                                <div>
                                    <label class="block text-[10px] font-semibold text-slate-400 uppercase mb-1.5">Jam</label>
                                    <input type="time" name="start_time" id="inputStartTime" class="input-solid w-full text-sm rounded-lg p-3 check-trigger" required>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-[10px] font-semibold text-slate-400 uppercase mb-1.5" id="labelDuration">Durasi (Jam)</label>
                                    <input type="number" name="duration" id="inputDuration" min="1" value="1" class="input-solid w-full text-sm rounded-lg p-3 check-trigger text-center" required>
                                </div>
                                <div id="tableFieldsGroup">
                                    <label class="block text-[10px] font-semibold text-slate-400 uppercase mb-1.5">Pilih Meja</label>
                                    <select name="pc_number" id="selectTable" class="input-solid w-full text-sm rounded-lg p-3" required>
                                        <option value="">Cek Jadwal</option>
                                    </select>
                                </div>
                            </div>
                            <p class="text-[10px] text-slate-500 mt-1" id="tableStatusInfo">Isi Tgl & Jam lengkap (termasuk AM/PM) untuk cek meja.</p>
                        </div>

                        <div class="col-span-1 sm:col-span-2">
                            <label class="block text-[10px] font-semibold text-slate-400 uppercase mb-1.5">Catatan Khusus (Opsional)</label>
                            <input type="text" name="notes" class="input-solid w-full text-sm rounded-lg p-3">
                        </div>

                        <div class="col-span-1 sm:col-span-2 bg-slate-950 border border-slate-800 p-4 rounded-xl mt-2 flex justify-between items-center">
                            <p class="text-xs font-semibold text-slate-400 uppercase">Estimasi Biaya</p>
                            <div id="summaryText" class="text-lg font-bold text-white">Rp 0</div>
                        </div>

                        <div class="col-span-1 sm:col-span-2 mt-4 mb-2"><hr class="border-slate-800"></div>

                        <div class="col-span-1 sm:col-span-2">
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <div>
                                    <label class="block text-[10px] font-semibold text-slate-400 uppercase mb-1.5">Nama</label>
                                    <input type="text" name="name" class="input-solid w-full text-sm rounded-lg p-2.5" value="<?= esc($user['username'] ?? '') ?>" required>
                                </div>
                                <div>
                                    <label class="block text-[10px] font-semibold text-slate-400 uppercase mb-1.5">No. WA</label>
                                    <input type="number" name="phone" class="input-solid w-full text-sm rounded-lg p-2.5" required>
                                </div>
                                <div>
                                    <label class="block text-[10px] font-semibold text-slate-400 uppercase mb-1.5">Email</label>
                                    <input type="email" name="email" class="input-solid w-full text-sm rounded-lg p-2.5" value="<?= esc($user['email'] ?? '') ?>" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="addressFieldsGroup" class="hidden mt-4 bg-slate-950 p-4 rounded-xl border border-slate-800">
                        <p class="text-[10px] font-semibold text-slate-400 uppercase mb-3">Detail Pengiriman</p>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-3">
                            <input type="text" name="province" class="input-solid w-full text-sm rounded-lg p-2.5" placeholder="Provinsi">
                            <input type="text" name="city" class="input-solid w-full text-sm rounded-lg p-2.5" placeholder="Kota/Kabupaten">
                            <input type="text" name="district" class="input-solid w-full text-sm rounded-lg p-2.5" placeholder="Kecamatan">
                        </div>
                        <textarea name="address_detail" class="input-solid w-full text-sm rounded-lg p-2.5 min-h-[60px]" placeholder="Alamat Lengkap"></textarea>
                    </div>

                    <div class="mt-6">
                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-500 text-white font-medium py-3 rounded-lg transition-colors">Proses Reservasi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div id="modalBookingPayment" class="fixed inset-0 z-[70] hidden items-center justify-center bg-slate-950/80 backdrop-blur-sm p-4 overflow-y-auto">
        <div class="bg-slate-900 w-full max-w-sm rounded-2xl border border-slate-800 shadow-2xl overflow-hidden my-auto relative">
            <div class="p-5 border-b border-slate-800 flex justify-between items-center">
                <h3 class="text-base font-semibold text-white">Metode Pembayaran</h3>
                <button onclick="closeBookingPaymentModal()" class="text-slate-500 hover:text-white"><i class="fa-solid fa-xmark"></i></button>
            </div>
            
            <div class="p-5">
                <form id="formBookingPayment">
                    <input type="hidden" name="booking_id" id="bp_booking_id">
                    <input type="hidden" name="amount" id="bp_amount"> 
                    
                    <div class="bg-slate-950 p-4 rounded-xl border border-slate-800 mb-4">
                        <div class="flex justify-between items-center mb-2">
                            <p class="text-xs text-slate-500">ID Pesanan</p>
                            <p class="text-sm font-mono font-semibold text-white">#<span id="bp_code"></span></p>
                        </div>
                        <div class="flex justify-between items-center mb-2">
                            <p class="text-xs text-slate-500" id="bp_location_label">Lokasi</p>
                            <p class="text-xs font-semibold text-slate-300" id="bp_location"></p>
                        </div>
                        <div class="flex justify-between items-center border-t border-slate-800 pt-2 mt-2">
                            <p class="text-xs text-slate-500">Total Tagihan</p>
                            <p class="text-base font-bold text-blue-400" id="bp_total"></p>
                        </div>
                    </div>

                    <div class="space-y-3 mb-6">
                        <label class="cursor-pointer block relative" style="--checked-color: #3b82f6;">
                            <input type="radio" name="payment_method" value="qris" class="peer sr-only" required>
                            <div class="payment-card rounded-xl p-3 flex items-center gap-3">
                                <div class="w-8 h-8 rounded bg-slate-800 flex items-center justify-center text-slate-400"><i class="fa-solid fa-qrcode"></i></div>
                                <div class="flex-1"><span class="block text-sm font-medium text-white">QRIS</span></div>
                                <div class="radio-indicator"><div class="radio-dot"></div></div>
                            </div>
                        </label>

                        <label class="cursor-pointer block relative" style="--checked-color: #3b82f6;">
                            <input type="radio" name="payment_method" value="bank_transfer" class="peer sr-only" required>
                            <div class="payment-card rounded-xl p-3 flex items-center gap-3">
                                <div class="w-8 h-8 rounded bg-slate-800 flex items-center justify-center text-slate-400"><i class="fa-solid fa-money-bill-transfer"></i></div>
                                <div class="flex-1"><span class="block text-sm font-medium text-white">Transfer Manual</span></div>
                                <div class="radio-indicator"><div class="radio-dot"></div></div>
                            </div>
                        </label>
                    </div>

                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-500 text-white font-medium py-3 rounded-lg transition-colors">Lanjut</button>
                </form>
            </div>
        </div>
    </div>

    <div id="modalPaymentInstruction" class="fixed inset-0 z-[80] hidden items-center justify-center bg-slate-950/80 backdrop-blur-sm p-4 overflow-y-auto">
        <div class="bg-slate-900 w-full max-w-sm rounded-2xl border border-slate-800 shadow-xl overflow-hidden my-auto">
            
            <div class="bg-amber-500/10 border-b border-amber-500/20 p-4 text-center">
                <h2 class="text-amber-500 font-semibold text-sm">Menunggu Pembayaran</h2>
            </div>
            
            <div class="p-6 text-center">
                <p class="text-xs text-slate-500 mb-1">Total Bayar</p>
                <h1 class="text-3xl font-bold text-white mb-5" id="instr_total">Rp0</h1>

                <div class="bg-slate-950 rounded-xl p-4 border border-slate-800 mb-5">
                    
                    <div id="instr_qris" class="hidden">
                        <div class="bg-white p-2 inline-block rounded-lg mb-3">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/d/d0/QR_code_for_mobile_English_Wikipedia.svg" class="w-32 h-32 object-contain">
                        </div>
                        <p class="text-[10px] text-slate-400">Scan melalui aplikasi e-Wallet / Banking.</p>
                    </div>
                    
                    <div id="instr_transfer" class="hidden text-left space-y-3">
                        <div class="bg-slate-900 p-3 rounded-lg border border-slate-800 flex justify-between items-center">
                            <div>
                                <p class="text-[10px] text-slate-500 font-semibold">BCA</p>
                                <p class="text-base font-mono font-bold text-white tracking-widest" id="rek-bca">1234567890</p>
                            </div>
                            <div>
                                <button type="button" onclick="copyToClipboard('rek-bca', this)" class="text-blue-400 text-xs font-medium py-1 px-2 rounded bg-blue-500/10 hover:bg-blue-500/20">Salin</button>
                                <span class="text-[9px] text-emerald-500 opacity-0 transition-opacity block text-center mt-1 copy-feedback">Tersalin!</span>
                            </div>
                        </div>
                        <div class="bg-slate-900 p-3 rounded-lg border border-slate-800 flex justify-between items-center">
                            <div>
                                <p class="text-[10px] text-slate-500 font-semibold">BRI</p>
                                <p class="text-base font-mono font-bold text-white tracking-widest" id="rek-bri">0000123456</p>
                            </div>
                            <div>
                                <button type="button" onclick="copyToClipboard('rek-bri', this)" class="text-blue-400 text-xs font-medium py-1 px-2 rounded bg-blue-500/10 hover:bg-blue-500/20">Salin</button>
                                <span class="text-[9px] text-emerald-500 opacity-0 transition-opacity block text-center mt-1 copy-feedback">Tersalin!</span>
                            </div>
                        </div>
                        <div class="p-2 bg-blue-500/10 rounded border border-blue-500/20">
                            <p class="text-[10px] text-blue-300">Wajib sertakan kode <span class="font-mono font-bold text-white" id="instr_kode"></span> di berita transfer.</p>
                        </div>
                    </div>
                </div>

                <button onclick="confirmDonePayment()" class="w-full bg-emerald-600 hover:bg-emerald-500 text-white font-medium py-2.5 rounded-lg mb-3 transition-colors">
                    Saya Sudah Membayar
                </button>
                <button onclick="backToPaymentSelection()" class="text-xs text-slate-500 hover:text-white transition-colors underline">
                    Ganti Metode
                </button>
            </div>
        </div>
    </div>


<script>
    let csrfName = '<?= csrf_token() ?>'; 
    let csrfHash = '<?= csrf_hash() ?>';
    const formatRupiah = (number) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);
    function updateClock() { 
        const clockElement = document.getElementById('clock');
        if (clockElement) {
            clockElement.textContent = new Date().toLocaleTimeString('id-ID', { hour12: false }); 
        }
    }
    setInterval(updateClock, 1000); 
    updateClock(); 
    
    function toggleMobileMenu() { 
        document.getElementById('mobile-menu').classList.toggle('hidden'); 
    }

    // =========================================================================
    // SWEET ALERT CONFIRMATIONS (Ganti Lokasi & Selesai Pembayaran)
    // =========================================================================
    function confirmLocationChange(selectElement) {
        Swal.fire({
            title: 'Ganti Lokasi?',
            text: 'Halaman akan dimuat ulang ke cabang pilihan.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3b82f6',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Ganti',
            background: '#1e293b', color: '#fff'
        }).then((result) => {
            if(result.isConfirmed) {
                selectElement.form.submit();
            } else {
                selectElement.value = "<?= $active_location ?>"; // Revert
            }
        });
    }

    function confirmDonePayment() {
        Swal.fire({
            title: 'Pembayaran Selesai?',
            text: 'Pastikan Anda sudah mentransfer sesuai nominal yang tertera.',
            icon: 'success',
            showCancelButton: true,
            confirmButtonColor: '#10b981',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Selesai',
            background: '#1e293b', color: '#fff'
        }).then((res) => {
            if(res.isConfirmed) window.location.reload();
        });
    }

    function copyToClipboard(elementId, btnElement) {
        const textToCopy = document.getElementById(elementId).innerText;
        navigator.clipboard.writeText(textToCopy).then(() => {
            const feedback = btnElement.nextElementSibling;
            if (feedback) {
                feedback.classList.remove('opacity-0');
                setTimeout(() => { feedback.classList.add('opacity-0'); }, 2000);
            }
        });
    }

    // =========================================================================
    // BOOKING FORM LOGIC
    // =========================================================================
    const PRICE_HOURLY = { 'ps3': 5000, 'ps4': 7000, 'ps5': 14000 };
    const PRICE_DAILY = { 'ps3': 50000, 'ps4': 80000, 'ps5': 150000 };
    const EXTRA_STICK_HOURLY = 2000;
    const EXTRA_STICK_DAILY = 15000;
    const TOTAL_TABLES = 10; 
    let checkTimeout; 

    const elBookingForm = document.getElementById('bookingForm');
    const elPS = document.getElementById('selectPS');
    const elDuration = document.getElementById('inputDuration');
    const elDate = document.getElementById('inputBookingDate');
    const elTime = document.getElementById('inputStartTime');
    const elCheckExtra = document.getElementById('checkExtra');
    const elSummary = document.getElementById('summaryText');
    const elPSInfo = document.getElementById('ps_price_info');
    const elLabelDuration = document.getElementById('labelDuration');
    const elTextDurationHelper = document.getElementById('textDurationHelper');
    const elLabelExtraPrice = document.getElementById('labelExtraPrice');
    const elAddressGroup = document.getElementById('addressFieldsGroup');
    const elTableGroup = document.getElementById('tableFieldsGroup');
    const elTableSelect = document.getElementById('selectTable');
    const elTableInfo = document.getElementById('tableStatusInfo');

    function openBookingModal() {
        document.getElementById('modalBooking').classList.remove('hidden');
        document.getElementById('modalBooking').classList.add('flex');
        handleRentalTypeChange();
    }
    function closeBookingModal() {
        document.getElementById('modalBooking').classList.add('hidden');
        document.getElementById('modalBooking').classList.remove('flex');
    }
    function closeBookingPaymentModal() {
        document.getElementById('modalBookingPayment').classList.add('hidden');
        document.getElementById('modalBookingPayment').classList.remove('flex');
        window.location.reload(); 
    }
    function backToPaymentSelection() {
        document.getElementById('modalPaymentInstruction').classList.add('hidden');
        document.getElementById('modalPaymentInstruction').classList.remove('flex');
        document.getElementById('modalBookingPayment').classList.remove('hidden');
        document.getElementById('modalBookingPayment').classList.add('flex');
    }

    function handleRentalTypeChange() {
        const selectedRadio = document.querySelector('input[name="rental_type"]:checked');
        const rentalType = selectedRadio ? selectedRadio.value : 'in_place';
        const isHomeRental = (rentalType === 'home_rental');

        elAddressGroup.style.display = isHomeRental ? 'block' : 'none';
        elTableGroup.style.display = isHomeRental ? 'none' : 'block';

        if (isHomeRental) {
            elTableSelect.removeAttribute('required');
            elAddressGroup.querySelectorAll('input[type="text"]').forEach(i => { if(i.name !== 'organization') i.setAttribute('required', 'required'); });
            elLabelDuration.innerHTML = "DURASI (HARI)";
            elLabelExtraPrice.innerHTML = `+${formatRupiah(EXTRA_STICK_DAILY)}/hr`;
        } else {
            elTableSelect.setAttribute('required', 'required');
            elAddressGroup.querySelectorAll('input[type="text"]').forEach(i => i.removeAttribute('required'));
            elLabelDuration.innerHTML = "DURASI (JAM)";
            elLabelExtraPrice.innerHTML = `+${formatRupiah(EXTRA_STICK_HOURLY)}/jam`;
        }
        calculateTotal();
        checkTableAvailability();
    }

    function calculateTotal() {
        const isHomeRental = document.querySelector('input[name="rental_type"]:checked').value === 'home_rental';
        const selectedPS = elPS.value;
        const duration = parseInt(elDuration.value) || 0;
        const isExtraAdded = elCheckExtra.checked;

        const currentPriceList = isHomeRental ? PRICE_DAILY : PRICE_HOURLY;
        const currentUnit = isHomeRental ? 'hari' : 'jam';

        if (selectedPS && currentPriceList[selectedPS]) elPSInfo.innerHTML = `${formatRupiah(currentPriceList[selectedPS])} / ${currentUnit}`;
        else elPSInfo.innerHTML = `-`;

        if (!selectedPS || duration === 0) { elSummary.innerHTML = 'Rp 0'; return; }

        let subtotalPS = currentPriceList[selectedPS] * duration;
        let subtotalExtra = isExtraAdded ? ((isHomeRental ? EXTRA_STICK_DAILY : EXTRA_STICK_HOURLY) * duration) : 0;
        elSummary.innerHTML = formatRupiah(subtotalPS + subtotalExtra);
    }

    function checkTableAvailability() {
        const isHomeRental = document.querySelector('input[name="rental_type"]:checked').value === 'home_rental';
        if (isHomeRental) return; 

        const date = elDate.value; const time = elTime.value; const dur = elDuration.value;
        
        // Cek jika jam belum lengkap terisi (HTML5 browser biasanya membuat field time menjadi null jika format AM/PM belum komplit)
        if (!date || !time || !dur) {
            elTableSelect.innerHTML = '<option value="">-- Cek Jadwal --</option>';
            elTableInfo.innerHTML = 'Isi Tgl & Jam lengkap (termasuk AM/PM) untuk cek meja.'; 
            elTableInfo.className = 'text-[10px] text-slate-500 mt-1';
            return;
        }

        elTableInfo.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-1"></i> Memindai meja...';
        elTableInfo.className = 'text-[10px] text-blue-400 mt-1';
        
        clearTimeout(checkTimeout);
        checkTimeout = setTimeout(() => {
            let payload = { date: date, start: time, duration: dur };
            payload[csrfName] = csrfHash;

            fetch('<?= base_url('/booking/checkAvailability') ?>', {
                method: 'POST', headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, body: JSON.stringify(payload)
            }).then(r => r.json()).then(data => {
                if (data.csrfHash) csrfHash = data.csrfHash;

                if (data.status === 'success') {
                    const occupied = data.occupied || [];
                    let optionsHtml = '<option value="" selected disabled>-- Pilih Meja Kosong --</option>';
                    let availableCount = 0;
                    for (let i = 1; i <= TOTAL_TABLES; i++) {
                        const tableName = `Meja ${i}`;
                        if (occupied.includes(tableName)) optionsHtml += `<option value="${tableName}" disabled>🚫 ${tableName} (Penuh)</option>`;
                        else { optionsHtml += `<option value="${tableName}">✅ ${tableName}</option>`; availableCount++; }
                    }
                    elTableSelect.innerHTML = optionsHtml;
                    if (availableCount > 0) { elTableInfo.innerHTML = `Tersedia ${availableCount} meja kosong.`; elTableInfo.className = 'text-[10px] text-emerald-400 mt-1'; } 
                    else { elTableInfo.innerHTML = `❌ PENUH! Geser jadwal.`; elTableInfo.className = 'text-[10px] text-rose-500 mt-1'; }
                } else { elTableInfo.innerHTML = '❌ Gagal memuat data.'; elTableInfo.className = 'text-[10px] text-rose-500 mt-1'; }
            }).catch(e => { elTableInfo.innerHTML = '❌ Error koneksi ke server.'; elTableInfo.className = 'text-[10px] text-rose-500 mt-1'; });
        }, 500); 
    }

    // Trigger ajax pada saat value berubah DAN pada saat mengetik (khusus durasi)
    document.querySelectorAll('.check-trigger').forEach(input => {
        input.addEventListener('change', checkTableAvailability);
        input.addEventListener('input', () => {
            calculateTotal();
            checkTableAvailability();
        });
    });

    elPS.addEventListener('change', calculateTotal);
    document.getElementById('checkExtra').addEventListener('change', calculateTotal);
    document.querySelectorAll('input[name="rental_type"]').forEach(radio => radio.addEventListener('change', handleRentalTypeChange));

    // SUBMIT BOOKING (AJAX)
    elBookingForm.addEventListener('submit', function(e) {
        e.preventDefault();
        if (!elPS.value) { Swal.fire({title: 'Oops!', text: 'Pilih Tipe PS dulu ya.', icon: 'warning', background: '#1e293b', color: '#fff'}); return false; }
        
        document.getElementById('booking_csrf').value = csrfHash;
        const formData = new FormData(this);

        Swal.fire({ title: 'Memproses...', didOpen: () => Swal.showLoading(), background: '#1e293b', color: '#fff', showConfirmButton: false, allowOutsideClick: false });

        fetch('<?= base_url('/booking/store') ?>', {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            body: formData
        }).then(async res => {
            if (!res.ok) throw new Error("Gagal menyimpan (HTTP " + res.status + ").");
            return res.json();
        }).then(data => {
            if (data.csrfHash) csrfHash = data.csrfHash;

            if (data.status === 'success') {
                Swal.close();
                closeBookingModal();
                
                document.getElementById('bp_booking_id').value = data.data.id;
                document.getElementById('bp_amount').value = data.data.total_price;
                document.getElementById('bp_code').innerText = data.data.booking_code;
                document.getElementById('bp_location').innerText = data.data.location;
                document.getElementById('bp_total').innerText = formatRupiah(data.data.total_price);

                document.getElementById('modalBookingPayment').classList.remove('hidden');
                document.getElementById('modalBookingPayment').classList.add('flex');
            } else {
                Swal.fire({title: 'Gagal', text: data.message, icon: 'error', background: '#1e293b', color: '#fff'});
            }
        }).catch(err => {
            Swal.fire({title: 'Error Koneksi', text: err.message, icon: 'error', background: '#1e293b', color: '#fff'});
        });
    });

    // SUBMIT PILIH PEMBAYARAN -> BUKA INSTRUKSI
    document.getElementById('formBookingPayment').addEventListener('submit', function(e) {
        e.preventDefault(); 
        const formData = new FormData(this);
        const method = formData.get('payment_method');
        
        document.getElementById('modalBookingPayment').classList.add('hidden');
        document.getElementById('modalBookingPayment').classList.remove('flex');
        
        document.getElementById('instr_total').innerText = document.getElementById('bp_total').innerText;
        document.getElementById('instr_kode').innerText = '#ORD-' + document.getElementById('bp_booking_id').value;

        document.getElementById('instr_qris').classList.toggle('hidden', method !== 'qris');
        document.getElementById('instr_transfer').classList.toggle('hidden', method !== 'bank_transfer');

        document.getElementById('modalPaymentInstruction').classList.remove('hidden');
        document.getElementById('modalPaymentInstruction').classList.add('flex');
    });

    // =========================================================================
    // F&B MARKETPLACE LOGIC
    // =========================================================================
    function showInvoiceDetails(orderId, date, method, total, status, location, details) {
        let subtotal = 0;
        let itemsHtml = details.map(item => {
            const itemTotal = item.price * item.qty; subtotal += itemTotal;
            return `<tr class="border-b border-slate-800 last:border-0">
                    <td class="py-2 text-sm text-white">${item.product_name} <span class="text-slate-500 font-mono ml-1 text-xs">x${item.qty}</span></td>
                    <td class="py-2 text-sm text-white font-medium text-right">${formatRupiah(itemTotal)}</td>
                </tr>`;
        }).join('');

        const totalNumeric = parseFloat(total.replace(/[^0-9,-]+/g, "").replace(",", "."));
        
        Swal.fire({ 
            title: `<div class="text-left"><p class="text-sm text-slate-400">INVOICE</p><p class="text-lg font-bold text-white">${orderId}</p></div>`, 
            html: `
            <div class="text-left space-y-4">
                <div class="grid grid-cols-2 gap-3 text-xs">
                    <div class="bg-slate-900 p-2 rounded"><p class="text-slate-500 mb-0.5">Tgl Pesanan</p><p class="text-white">${date}</p></div>
                    <div class="bg-slate-900 p-2 rounded"><p class="text-slate-500 mb-0.5">Lokasi</p><p class="text-orange-400 font-bold">${location}</p></div>
                </div>
                <table class="w-full mt-2"><tbody class="divide-y divide-slate-800">${itemsHtml}</tbody></table>
                <div class="bg-slate-900 p-3 rounded text-right"><span class="text-slate-400 text-xs">Total: </span><span class="font-bold text-orange-400 text-lg">${total}</span></div>
            </div>`, 
            showCloseButton: true, showConfirmButton: false, background: '#0f172a', color: '#fff'
        });
    }

    let cart = [];
    const FOOD_VARIANTS = ["Original", "Pedas"];
    const FOOD_TOPPINGS = [{name: "Telur", price: 3000}, {name: "Keju", price: 2000}];
    const DRINK_VARIANTS = ["Es", "Panas"];
    const DRINK_TOPPINGS = [{name: "Jelly", price: 2000}];

    function updateCheckoutButtonState() {
        const btn = document.getElementById('btn-checkout');
        const hasPaymentMethod = document.querySelector('input[name="payment_method"]:checked');
        const tableInput = document.getElementById('table_number_delivery');
        
        if (cart.length === 0) { btn.disabled = true; btn.innerText = 'Pilih Menu'; } 
        else if (!tableInput || tableInput.value === '') { btn.disabled = true; btn.innerText = 'Tunggu Meja Admin'; } 
        else if (!hasPaymentMethod) { btn.disabled = true; btn.innerText = 'Pilih Pembayaran'; } 
        else { btn.disabled = false; btn.innerText = 'Bayar Sekarang'; }
    }

    function toggleCart() {
        const m = document.getElementById('cart-modal'), b = document.getElementById('cart-backdrop'), p = document.getElementById('cart-panel');
        if (m.classList.contains('hidden')) { 
            m.classList.remove('hidden'); setTimeout(() => { b.classList.remove('opacity-0'); p.classList.remove('translate-x-full'); }, 10); 
            updateCheckoutButtonState(); 
        } else { 
            b.classList.add('opacity-0'); p.classList.add('translate-x-full'); setTimeout(() => { m.classList.add('hidden'); }, 300); 
        }
    }

    function isProductDrink(cat) { return cat && ['minuman','drink'].some(k => cat.toLowerCase().includes(k)); }

    function getItemPrice(item) {
        let bp = item.price; let tp = 0; let refs = isProductDrink(item.category) ? DRINK_TOPPINGS : FOOD_TOPPINGS;
        if (item.topping && item.topping.length > 0) item.topping.forEach(sn => { let f = refs.find(t => t.name === sn); if(f) tp += f.price; });
        return bp + tp;
    }
    
    function addToCart(id, name, price, img, category) {
        const el = document.getElementById(`stock-qty-${id}`);
        let stk = parseInt(el ? el.innerText : 99); 
        if (stk > 0) {
            if(el) { stk--; el.innerText = stk; }
            const item = cart.find(i => i.id === id); 
            if (item) { item.qty++; } else {
                let dVar = isProductDrink(category) ? 'Es' : 'Original';
                cart.push({ id, name, price, img, category, qty: 1, note: '', variant: dVar, topping: [] });
            }
            updateCartUI();
            Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 1500, background: '#1e293b', color: '#fff' }).fire({ icon: 'success', title: `<span class="text-sm">${name} masuk</span>` });
        } else { Swal.fire({ icon: 'error', title: 'Stok Habis', background: '#1e293b', color: '#fff', showConfirmButton:false, timer:1500 }); }
    }

    function updateCartData(id, field, value) { const i = cart.find(x => x.id === id); if(i) i[field] = value; updateCartUI(); }
    function updateCartNote(id, value) { const i = cart.find(x => x.id === id); if(i) i.note = value; }
    function updateTopping(id, tName, isChecked) {
        const i = cart.find(x => x.id === id);
        if(i) {
            if(isChecked) { if(!i.topping.includes(tName)) i.topping.push(tName); } 
            else i.topping = i.topping.filter(t => t !== tName);
            updateCartUI();
        }
    }

    function updateQty(id, change) {
        const idx = cart.findIndex(i => i.id === id); const el = document.getElementById(`stock-qty-${id}`);
        if (idx > -1) {
            if (change === -1) {
                cart[idx].qty--; if(el) el.innerText = parseInt(el.innerText) + 1;
                if(cart[idx].qty <= 0) cart.splice(idx, 1);
            } else {
                if(el && parseInt(el.innerText) > 0) { cart[idx].qty++; el.innerText = parseInt(el.innerText) - 1; } 
                else if(!el) cart[idx].qty++; 
            }
        }
        updateCartUI();
    }

    function updateCartUI() {
        const c = document.getElementById('cart-items-container'), b = document.getElementById('cart-count'), t = document.getElementById('cart-total'); 
        const qty = cart.reduce((s, i) => s + i.qty, 0); b.innerText = qty; qty > 0 ? b.classList.remove('scale-0') : b.classList.add('scale-0');
        const total = cart.reduce((s, i) => s + (getItemPrice(i) * i.qty), 0); t.innerText = formatRupiah(total);
        updateCheckoutButtonState(); 

        if (cart.length === 0) { c.innerHTML = '<div class="h-full flex flex-col items-center justify-center text-center opacity-50"><p class="text-sm font-medium text-slate-400">Keranjang kosong.</p></div>'; return; }

        c.innerHTML = cart.map(i => {
            let uPrice = getItemPrice(i);
            return `
            <div class="bg-slate-900 p-3 rounded-lg border border-slate-800 flex flex-col gap-2">
                <div class="flex gap-3">
                    <img src="${i.img}" class="h-12 w-12 rounded border border-slate-700 object-cover">
                    <div class="flex-1 flex justify-between items-center">
                        <div>
                            <h3 class="text-white text-xs font-semibold">${i.name}</h3>
                            <p class="text-[10px] text-slate-400">@ ${formatRupiah(uPrice)}</p>
                        </div>
                        <div class="flex items-center bg-slate-950 rounded border border-slate-700">
                            <button onclick="updateQty('${i.id}', -1)" class="w-6 h-6 text-slate-400"><i class="fa-solid fa-minus text-[10px]"></i></button>
                            <span class="w-6 text-center text-xs text-white">${i.qty}</span>
                            <button onclick="updateQty('${i.id}', 1)" class="w-6 h-6 text-blue-500"><i class="fa-solid fa-plus text-[10px]"></i></button>
                        </div>
                    </div>
                </div>
            </div>`;
        }).join('');
    }

    function checkout() {
        if (cart.length === 0) return;
        const method = document.querySelector('input[name="payment_method"]:checked').value;
        const total = document.getElementById('cart-total').innerText;
        document.getElementById('payment-title').innerText = `Bayar F&B (${method})`;
        document.getElementById('view-qris').classList.toggle('hidden', method !== 'QRIS');
        document.getElementById('view-transfer').classList.toggle('hidden', method !== 'Transfer');
        if(method === 'QRIS') document.getElementById('qris-amount').innerText = total; else document.getElementById('transfer-amount').innerText = total;
        document.getElementById('payment-modal').classList.remove('hidden'); document.getElementById('payment-modal').classList.add('flex');
        toggleCart(); 
    }

    function closePaymentModal() { document.getElementById('payment-modal').classList.add('hidden'); document.getElementById('payment-modal').classList.remove('flex'); }

    function finishPayment() {
        closePaymentModal();
        const totalNumeric = cart.reduce((s, i) => s + (getItemPrice(i) * i.qty), 0);
        const method = document.querySelector('input[name="payment_method"]:checked').value;
        const location = document.getElementById('table_number_delivery').value;

        Swal.fire({ title: 'Memproses...', didOpen: () => Swal.showLoading(), background: '#1e293b', color: '#fff', showConfirmButton:false });

        let payload = { cart_items: cart, total_price: totalNumeric, pc_number: location, payment_method: method };
        payload[csrfName] = csrfHash; 

        fetch('<?= base_url('user/process_order') ?>', {
            method: 'POST', headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, body: JSON.stringify(payload) 
        }).then(r => r.json()).then(data => {
            if(data.csrfHash) csrfHash = data.csrfHash;
            if (data.status === 'success') {
                Swal.fire({ title: 'Selesai!', text: data.message, icon: 'success', background: '#1e293b', color: '#fff', confirmButtonColor: '#ea580c' }).then(() => window.location.reload());
            } else { Swal.fire({ icon: 'error', title: 'Gagal', text: data.message, background: '#1e293b', color: '#fff' }); }
        });
    }

    // =========================================================================
    // TURNAMEN LOGIC
    // =========================================================================
    function openTournamentModal(id, title) {
        document.getElementById('modal_tour_id').value = id; document.getElementById('modal_tour_title').innerText = title;
        document.getElementById('tour-modal').classList.remove('hidden'); document.getElementById('tour-modal').classList.add('flex');
        setTimeout(() => document.getElementById('tour-modal').classList.remove('opacity-0'), 10);
    }
    function closeTournamentModal() {
        document.getElementById('tour-modal').classList.add('opacity-0');
        setTimeout(() => { document.getElementById('tour-modal').classList.add('hidden'); document.getElementById('tour-modal').classList.remove('flex'); }, 300);
    }

    // =========================================================================
    // ON PAGE LOAD LOGIC
    // =========================================================================
    window.addEventListener('load', function() {

        function updateLastLogin() {
            const el = document.getElementById('last-login-time'); if (!el) return;
            const ts = parseInt(el.getAttribute('data-timestamp'));
            if (isNaN(ts) || ts < 1000000) { el.textContent = '-'; return; }
            const seconds = Math.floor(Date.now() / 1000) - ts;
            if (seconds < 60) { el.textContent = "Baru saja"; return; }
            if (seconds < 3600) { el.textContent = `${Math.floor(seconds / 60)} m lalu`; return; }
            const d = new Date(ts * 1000); el.textContent = `${d.toLocaleDateString('id-ID', {day:'2-digit', month:'short', year:'numeric'})}, ${d.toLocaleTimeString('id-ID', {hour:'2-digit', minute:'2-digit'})}`; 
        }
        function updateRentalTimer() {
            document.querySelectorAll('.countdown-timer-user').forEach(timer => {
                let r = parseInt(timer.getAttribute('data-seconds'));
                if (r <= 0) {
                    timer.className = "inline-flex items-center gap-1 text-rose-400 text-xs font-medium mt-1";
                    timer.innerHTML = '<i class="fa-solid fa-clock-rotate-left"></i> Habis';
                } else {
                    r--; timer.setAttribute('data-seconds', r); 
                    const txt = `${Math.floor(r/3600).toString().padStart(2,'0')}:${Math.floor((r%3600)/60).toString().padStart(2,'0')}:${(r%60).toString().padStart(2,'0')}`;
                    const el = timer.querySelector('.timer-text-user'); if(el) el.innerText = txt; else timer.innerText = txt;
                }
            });
        }
        updateLastLogin(); setInterval(updateLastLogin, 30000);
        updateRentalTimer(); setInterval(updateRentalTimer, 1000); 
        handleRentalTypeChange(); 
    });
</script>
</body>
</html>