<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Reservasi Rental PS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #0f172a; color: #ffffff; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .card { background-color: #1e293b; border: none; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); }
        .form-label { color: #ffffff !important; font-weight: 600; font-size: 0.9rem; }
        .form-control, .form-select { background-color: #0f172a; border: 1px solid #334155; color: #ffffff !important; padding: 10px; }
        .form-control::placeholder { color: #cbd5e1; opacity: 0.7; }
        .form-control:focus, .form-select:focus { background-color: #0f172a; border-color: #3b82f6; color: #ffffff; box-shadow: 0 0 0 0.25rem rgba(59, 130, 246, 0.25); }
        option { background-color: #1e293b; color: #ffffff; }
        .section-title { color: #ffffff; font-size: 1.25rem; font-weight: 700; margin-bottom: 1.5rem; border-bottom: 1px solid #334155; padding-bottom: 0.5rem; }
        .small-text { font-size: 0.8rem; color: #ffffff !important; opacity: 0.8; }
        .extra-stick-toggle { background-color: #253347; border: 1px solid #334155; cursor: pointer; user-select: none; padding: 1rem; border-radius: 0.25rem; display: flex; align-items: center; }
        .extra-stick-toggle:hover { background-color: #2e3e52; }
        .summary-box { background: #0f172a; border: 1px solid #334155; padding: 10px; border-radius: 6px; }
        .btn-primary { background-color: #3b82f6; border: none; padding: 10px 20px; font-weight: 600; color: #ffffff; }
        .btn-primary:hover { background-color: #2563eb; }
        .btn-secondary { background-color: #334155; border: none; padding: 10px 20px; color: #ffffff; }
        .btn-secondary:hover { background-color: #475569; }
        option:disabled { color: #ef4444; background-color: #451a29; font-style: italic; }
    </style>
</head>
<body>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <?php if (session()->getFlashdata('errors')) : ?>
                <div class="alert alert-danger">
                    <ul>
                    <?php foreach (session()->getFlashdata('errors') as $error) : ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('/booking/store') ?>" method="post" id="bookingForm">
                <?= csrf_field() ?>

                <div class="card p-4">
                    <h3 class="section-title"> Detail Reservasi</h3>

                    <div class="row g-3 mb-4">

                        <div class="col-12">
                            <label class="form-label">Tipe Rental</label>
                            <div class="d-flex gap-4">
                                <div class="form-check text-white form-check-inline">
                                    <input class="form-check-input" type="radio" name="rental_type" id="typeInPlace" value="in_place" checked>
                                    <label class="form-check-label" for="typeInPlace">Di Tempat (On Site)</label>
                                </div>
                                <div class="form-check text-white form-check-inline">
                                    <input class="form-check-input" type="radio" name="rental_type" id="typeHomeRental" value="home_rental">
                                    <label class="form-check-label" for="typeHomeRental">Dibawa Pulang (Home Rental)</label>
                                </div>
                            </div>
                            <div class="small-text mt-1 text-warning" id="rentalTypeNote">Pilih "Dibawa Pulang" jika Anda ingin PS diantar ke rumah.</div>
                        </div>

                        <div class="col-12 col-md-6"> 
                            <label class="form-label">Tipe PlayStation</label>
                            <select name="package" class="form-select" id="selectPS" required>
                                <option value="">Pilih Tipe PS</option>
                                <option value="ps3">PlayStation 3 (PS3)</option>
                                <option value="ps4">PlayStation 4 (PS4)</option>
                                <option value="ps5">PlayStation 5 (PS5)</option>
                            </select>
                            <div class="small-text mt-1" id="ps_price_info">Pilih tipe PS untuk melihat estimasi harga.</div>

                            <div class="extra-stick-toggle mt-3" onclick="toggleExtra(event)">
                                <input type="checkbox" name="extra_stick" value="1" id="checkExtra" class="me-3" style="transform: scale(1.2);">
                                <div class="text-white mb-0">
                                    <strong>Tambah Stick Extra</strong> (<span class="text-info" id="labelExtraPrice">+Rp 2.000/jam</span>)
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label">Catatan (opsional)</label>
                            <input type="text" name="notes" class="form-control" placeholder="Request game tertentu, dll." value="<?= old('notes') ?>">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Tanggal Main/Sewa</label>
                            <input type="date" name="booking_date" class="form-control check-trigger" id="inputBookingDate" value="<?= old('booking_date') ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Mulai (Jam Antar/Main)</label>
                            <input type="time" name="start_time" class="form-control check-trigger" id="inputStartTime" value="<?= old('start_time') ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" id="labelDuration">Durasi (Jam)</label>
                            <input type="number" name="duration" class="form-control check-trigger" placeholder="Minimal 1" min="1" id="inputDuration" value="<?= old('duration') ?? 1 ?>" required>
                            <div class="small-text mt-1" id="textDurationHelper">Durasi minimal adalah 1 jam.</div>
                        </div>

                        <div class="col-md-6" id="tableFieldsGroup">
                            <label class="form-label">Pilih Meja / PC</label>
                            <select name="pc_number" id="selectTable" class="form-select" required>
                                <option value="">-- Lengkapi Jadwal Dulu --</option>
                            </select>
                            <div class="small-text mt-1 text-info" id="tableStatusInfo">Isi tanggal, jam, dan durasi untuk mengecek ketersediaan meja.</div>
                        </div>

                        <div class="col-12 mt-3">
                            <label class="form-label">Ringkasan Estimasi</label>
                            <div class="summary-box text-white" id="summaryText">
                                • Tipe PS belum dipilih • Total: Rp0
                            </div>
                        </div>
                    </div>

                    <h3 class="section-title mt-4"> Data Pemesan</h3>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama sesuai Identitas</label>
                            <input type="text" name="name" class="form-control" value="<?= old('name') ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">No. WhatsApp</label>
                            <input type="text" name="phone" class="form-control" placeholder="Contoh: 6281234567890" value="<?= old('phone') ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="<?= old('email') ?>" required>
                        </div>
                        
                        <div class="col-md-6 d-none d-md-block"></div> 

                        <div class="col-12" id="addressFieldsGroup" style="display: none;">
                            <h3 class="section-title mt-4"> Detail Pengiriman (Home Rental)</h3>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Provinsi</label>
                                    <input type="text" name="province" class="form-control" value="<?= old('province') ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Kota / Kabupaten</label>
                                    <input type="text" name="city" class="form-control" value="<?= old('city') ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Kecamatan</label>
                                    <input type="text" name="district" class="form-control" value="<?= old('district') ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Alamat Lengkap</label>
                                    <input type="text" name="address_detail" class="form-control" value="<?= old('address_detail') ?>">
                                    <input type="hidden" name="subdistrict" value="<?= old('subdistrict') ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Organisasi (opsional)</label>
                                    <input type="text" name="organization" class="form-control" value="<?= old('organization') ?>">
                                </div>
                            </div>
                        </div>

                        <div class="col-12 mt-4 d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-4 py-2">Lanjut ke Pembayaran</button>
                            <a href="<?= base_url('/dashboard') ?>" class="btn btn-secondary px-4 py-2">Batal</a>
                        </div>
                    </div>

                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // --- DAFTAR HARGA PER JAM & PER HARI ---
    const PRICE_HOURLY = { 'ps3': 5000, 'ps4': 7000, 'ps5': 14000 };
    const PRICE_DAILY = { 'ps3': 50000, 'ps4': 80000, 'ps5': 150000 };
    
    const EXTRA_STICK_HOURLY = 2000;
    const EXTRA_STICK_DAILY = 15000;
    
    const TOTAL_TABLES = 10; 

    let csrfName = '<?= csrf_token() ?>';
    let csrfHash = '<?= csrf_hash() ?>';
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
    const elRentalTypeNote = document.getElementById('rentalTypeNote');

    const formatRupiah = (number) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);

    function handleRentalTypeChange() {
        const selectedRadio = document.querySelector('input[name="rental_type"]:checked');
        const rentalType = selectedRadio ? selectedRadio.value : 'in_place';
        const isHomeRental = (rentalType === 'home_rental');

        // Tampilkan Form yang Sesuai
        elAddressGroup.style.display = isHomeRental ? 'block' : 'none';
        elTableGroup.style.display = isHomeRental ? 'none' : 'block';

        if (isHomeRental) {
            elTableSelect.removeAttribute('required');
            elAddressGroup.querySelectorAll('input[type="text"]').forEach(i => { if(i.name !== 'organization') i.setAttribute('required', 'required'); });
            
            // Ubah Label menjadi Harian
            elLabelDuration.innerHTML = "Durasi (Hari)";
            elTextDurationHelper.innerHTML = "Durasi minimal adalah 1 hari (24 Jam).";
            elLabelExtraPrice.innerHTML = `+${formatRupiah(EXTRA_STICK_DAILY)}/hari`;
        } else {
            elTableSelect.setAttribute('required', 'required');
            elAddressGroup.querySelectorAll('input[type="text"]').forEach(i => i.removeAttribute('required'));
            
            // Ubah Label menjadi Jam
            elLabelDuration.innerHTML = "Durasi (Jam)";
            elTextDurationHelper.innerHTML = "Durasi minimal adalah 1 jam.";
            elLabelExtraPrice.innerHTML = `+${formatRupiah(EXTRA_STICK_HOURLY)}/jam`;
        }

        calculateTotal();
        checkTableAvailability();
    }

    function toggleExtra(e) {
        const checkbox = document.getElementById('checkExtra');
        if (e.target !== checkbox) checkbox.checked = !checkbox.checked;
        calculateTotal();
    }

    function calculateTotal() {
        const isHomeRental = document.querySelector('input[name="rental_type"]:checked').value === 'home_rental';
        const selectedPS = elPS.value;
        const duration = parseInt(elDuration.value) || 0;
        const isExtraAdded = elCheckExtra.checked;

        // Tentukan Array Harga yang Dipakai
        const currentPriceList = isHomeRental ? PRICE_DAILY : PRICE_HOURLY;
        const currentExtraStickPrice = isHomeRental ? EXTRA_STICK_DAILY : EXTRA_STICK_HOURLY;
        const currentUnit = isHomeRental ? 'hari' : 'jam';

        if (selectedPS && currentPriceList[selectedPS]) {
             elPSInfo.innerHTML = `Harga: ${formatRupiah(currentPriceList[selectedPS])} per ${currentUnit}.`;
        } else {
             elPSInfo.innerHTML = `Pilih tipe PS untuk melihat estimasi harga per ${currentUnit}.`;
        }

        if (!selectedPS || duration === 0) {
            elSummary.innerHTML = '• Tipe PS belum dipilih • Total: Rp0';
            return;
        }

        let subtotalPS = currentPriceList[selectedPS] * duration;
        let subtotalExtra = isExtraAdded ? (currentExtraStickPrice * duration) : 0;
        let total = subtotalPS + subtotalExtra;

        elSummary.innerHTML = `Sewa ${selectedPS.toUpperCase()} (${duration} ${currentUnit}): <span class="text-info">${formatRupiah(subtotalPS)}</span>
            ${isExtraAdded ? `<br><span class="text-success small"> + Stick Extra: ${formatRupiah(subtotalExtra)}</span>` : ''}
            <div class="mt-1 border-top pt-1" style="border-color: #334155 !important;">
                <strong>Total Estimasi: <span class="text-warning" style="font-size: 1.1em;">${formatRupiah(total)}</span></strong>
            </div>`;
    }

    function checkTableAvailability() {
        const isHomeRental = document.querySelector('input[name="rental_type"]:checked').value === 'home_rental';
        if (isHomeRental) return; 

        const date = elDate.value;
        const time = elTime.value;
        const dur = elDuration.value;

        if (!date || !time || !dur) {
            elTableSelect.innerHTML = '<option value="">-- Lengkapi Jadwal Dulu --</option>';
            elTableInfo.innerHTML = 'Isi tanggal, jam, dan durasi untuk mengecek ketersediaan meja.';
            elTableInfo.className = 'small-text mt-1 text-info';
            return;
        }

        elTableInfo.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-1"></i> Sedang memindai ketersediaan meja...';
        elTableInfo.className = 'small-text mt-1 text-warning';
        
        clearTimeout(checkTimeout);
        checkTimeout = setTimeout(() => {
            
            let payload = {
                date: date,
                start: time,
                duration: dur
            };
            payload[csrfName] = csrfHash;

            fetch('<?= base_url('booking/checkAvailability') ?>', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                body: JSON.stringify(payload)
            })
            .then(response => {
                if (!response.ok) throw new Error('Respon Jaringan Bermasalah');
                return response.json();
            })
            .then(data => {
                if (data.csrfHash) { csrfHash = data.csrfHash; }

                if (data.status === 'success') {
                    const occupied = data.occupied || [];
                    let optionsHtml = '<option value="" selected disabled>-- Pilih Meja Kosong --</option>';
                    let availableCount = 0;

                    for (let i = 1; i <= TOTAL_TABLES; i++) {
                        const tableName = `Meja ${i}`;
                        
                        if (occupied.includes(tableName)) {
                            optionsHtml += `<option value="${tableName}" disabled> ${tableName} (Sudah Dibooking / Penuh)</option>`;
                        } else {
                            optionsHtml += `<option value="${tableName}"> ${tableName} (Tersedia)</option>`;
                            availableCount++;
                        }
                    }

                    elTableSelect.innerHTML = optionsHtml;
                    
                    if (availableCount > 0) {
                        elTableInfo.innerHTML = `Tersedia <b>${availableCount} meja kosong</b> pada jadwal tersebut.`;
                        elTableInfo.className = 'small-text mt-1 text-success';
                    } else {
                        elTableInfo.innerHTML = ` Semua meja <b>PENUH</b> pada jam tersebut. Silakan geser jam main/tanggal.`;
                        elTableInfo.className = 'small-text mt-1 text-danger fw-bold';
                    }
                } else {
                    elTableInfo.innerHTML = ' Gagal memuat data: ' + data.message;
                    elTableInfo.className = 'small-text mt-1 text-danger';
                }
            })
            .catch(error => {
                elTableInfo.innerHTML = ' Terjadi kesalahan server. Pastikan baris Route sudah ditambahkan di app/Config/Routes.php';
                elTableInfo.className = 'small-text mt-1 text-danger';
            });

        }, 500); 
    }

    document.querySelectorAll('.check-trigger').forEach(input => {
        input.addEventListener('change', checkTableAvailability);
        input.addEventListener('input', calculateTotal);
        if(input.id === 'inputDuration') {
            input.addEventListener('keyup', checkTableAvailability);
        }
    });

    elPS.addEventListener('change', calculateTotal);
    elCheckExtra.addEventListener('change', calculateTotal);
    document.querySelectorAll('input[name="rental_type"]').forEach(radio => radio.addEventListener('change', handleRentalTypeChange));

    elBookingForm.addEventListener('submit', function(e) {
        if (!elPS.value) { e.preventDefault(); alert(' Mohon pilih Tipe PlayStation.'); return false; }
    });

    handleRentalTypeChange();
</script>

</body>
</html>