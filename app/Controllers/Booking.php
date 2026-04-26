<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\BookingModel;

class Booking extends BaseController
{
    protected $bookingModel;

    public function __construct()
    {
        $this->bookingModel = new BookingModel();
    }

    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'Silakan login untuk melakukan booking.');
        }
        return view('modules/booking-form/index');
    }

    // =================================================================
    // AJAX REAL-TIME CHECKER MEJA 
    // =================================================================
    public function checkAvailability()
    {
        $json = $this->request->getJSON();
        
        $date = $json->date ?? '';
        $start = $json->start ?? '';
        $duration = (int)($json->duration ?? 0);

        if (empty($date) || empty($start) || $duration <= 0) {
            return $this->response->setJSON([
                'status' => 'error', 
                'message' => 'Data tidak lengkap',
                'csrfHash' => csrf_hash()
            ]);
        }

        $startTime = strtotime($date . ' ' . $start . ':00');
        $endTime = $startTime + ($duration * 3600);
        
        $startDb = date('Y-m-d H:i:s', $startTime);
        $endDb = date('Y-m-d H:i:s', $endTime);

        $db = \Config\Database::connect();
        
        $activeLocation = session()->get('active_location') ?? 'pusat';
        $prefix = '';
        if ($activeLocation != 'pusat') {
            $mitra = $db->table('partnerships')->where('id', $activeLocation)->get()->getRowArray();
            if ($mitra) {
                $prefix = $mitra['name'] . ' - ';
            }
        }

        $conflicts = $db->table('bookings')
            ->where('booking_date', $date)
            ->whereIn('status', ['pending', 'confirmed']) 
            ->where('start_time <', $endDb)
            ->where('end_time >', $startDb)
            ->get()->getResultArray();

        $occupiedTables = [];
        foreach ($conflicts as $c) {
            $rawTable = trim(str_replace($prefix, '', $c['pc_number'] ?? ''));
            if (!empty($rawTable)) {
                $occupiedTables[] = $rawTable;
            }
        }

        return $this->response->setJSON([
            'status' => 'success',
            'occupied' => array_unique($occupiedTables),
            'csrfHash' => csrf_hash()
        ]);
    }

    // =================================================================
    // FUNGSI STORE (100% JSON RESPONSE UNTUK MODAL)
    // =================================================================
    public function store()
    {
        // 1. Amankan Sesi User ID (Ambil dari id_user atau id)
        $userId = session()->get('id_user') ?? session()->get('id');
        
        if (!$userId) {
            return $this->response->setJSON([
                'status' => 'error', 
                'message' => 'Sesi habis, silakan muat ulang halaman dan login kembali.', 
                'csrfHash' => csrf_hash()
            ]);
        }
        
        $rentalType  = $this->request->getPost('rental_type'); 
        $duration    = (int) $this->request->getPost('duration'); 
        $startTime   = $this->request->getPost('start_time');
        $bookingDate = $this->request->getPost('booking_date');
        $package     = $this->request->getPost('package');
        
        $validationRules = [
            'name'          => 'required',
            'package'       => 'required|in_list[ps3,ps5,ps4]', 
            'booking_date'  => 'required',
            'start_time'    => 'required', 
            'duration'      => 'required|numeric|greater_than_equal_to[1]',
            'email'         => 'required|valid_email',
            'phone'         => 'required|min_length[10]'
        ];

        if ($rentalType === 'home_rental') {
            $validationRules['province']            = 'required';
            $validationRules['city']                = 'required';
            $validationRules['district']            = 'required';
            $validationRules['address_detail']      = 'required';
        } else {
            $validationRules['pc_number'] = 'required';
        }

        // 2. Berikan pesan error spesifik jika validasi gagal
        if (!$this->validate($validationRules)) {
            $errors = $this->validator->getErrors();
            $firstError = reset($errors); // Ambil pesan error pertama
            return $this->response->setJSON([
                'status' => 'error', 
                'message' => 'Validasi Gagal: ' . $firstError, 
                'csrfHash' => csrf_hash()
            ]);
        }

        $priceHourly = [ 'ps5' => 14000, 'ps4' => 7000, 'ps3' => 5000 ];
        $extraStickHourly = 2000;
        $priceDaily = [ 'ps5' => 150000, 'ps4' => 80000, 'ps3' => 50000 ];
        $extraStickDaily = 15000;
        
        $extraStickInput = $this->request->getPost('extra_stick'); 
        $isExtraStick = ($extraStickInput) ? 1 : 0; 
        
        $startDateTimeDB = $bookingDate . ' ' . $startTime . ':00';

        if ($rentalType === 'home_rental') {
            $endTimeTimestamp = strtotime('+' . $duration . ' days', strtotime($startDateTimeDB));
            $basePrice = $priceDaily[$package] ?? 0;
            $subtotalPS = $basePrice * $duration;
            $subtotalExtra = $extraStickDaily * $duration * $isExtraStick;
        } else {
            $endTimeTimestamp = strtotime('+' . $duration . ' hours', strtotime($startDateTimeDB));
            $basePrice = $priceHourly[$package] ?? 0;
            $subtotalPS = $basePrice * $duration;
            $subtotalExtra = $extraStickHourly * $duration * $isExtraStick;
        }

        $endTimeDB = date('Y-m-d H:i:s', $endTimeTimestamp);
        $totalPrice = $subtotalPS + $subtotalExtra;

        $bookingCode = strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 9)); 
        
        if ($rentalType === 'in_place') {
            $basePcNumber = $this->request->getPost('pc_number'); 
            $addressToSave = 'Di Tempat (On Site)'; 
        } else {
            $basePcNumber = 'N/A';
            $addressToSave = $this->request->getPost('address_detail'); 
        }

        $activeLocation = session()->get('active_location') ?? 'pusat';
        $pcNumberToSave = $basePcNumber;

        if ($activeLocation != 'pusat' && $rentalType === 'in_place') {
            $db = \Config\Database::connect();
            $mitra = $db->table('partnerships')->where('id', $activeLocation)->get()->getRowArray();
            if ($mitra) {
                $pcNumberToSave = $mitra['name'] . ' - ' . $basePcNumber; 
            }
        }
        
        $data = [
            'user_id'       => $userId, // <-- Disimpan menggunakan ID aman
            'booking_code'  => $bookingCode,
            'pc_number'     => $pcNumberToSave, 
            'name'          => $this->request->getPost('name'),
            'email'         => $this->request->getPost('email'),
            'phone'         => $this->request->getPost('phone'),
            'booking_date'  => $bookingDate,
            'start_time'    => $startDateTimeDB, 
            'end_time'      => $endTimeDB,       
            'duration'      => $duration,
            'package'       => $package, 
            'sewa_ps'       => $isExtraStick, 
            'notes'         => $this->request->getPost('notes'),
            'organization'  => $this->request->getPost('organization'), 
            'province'      => $this->request->getPost('province'), 
            'city'          => $this->request->getPost('city'), 
            'district'      => $this->request->getPost('district'),
            'subdistrict'   => $this->request->getPost('subdistrict'), 
            'address'       => $addressToSave, 
            'rental_type'   => $rentalType, 
            'total_price'   => $totalPrice, 
            'status'        => 'pending'
        ];
        
        $this->bookingModel->save($data);
        $newID = $this->bookingModel->getInsertID();

        // 3. KEMBALIKAN JSON UNTUK MODAL JAVASCRIPT
        return $this->response->setJSON([
            'status' => 'success',
            'data' => [
                'id' => $newID,
                'booking_code' => $bookingCode,
                'total_price' => $totalPrice,
                'rental_type' => $rentalType,
                'duration' => $duration,
                'package' => $package,
                'location' => ($rentalType === 'in_place') ? $pcNumberToSave : $addressToSave,
            ],
            'csrfHash' => csrf_hash()
        ]);
    }
    
    // ... Fungsi confirm() & confirmWithTable() Anda di bawahnya ...
    public function confirm($id)
    {
        if (session()->get('role') != 'admin') return redirect()->to('/login')->with('error', 'Akses ditolak.');
        $booking = $this->bookingModel->find($id);
        if (!$booking) return redirect()->back()->with('error', 'Booking tidak ditemukan.');

        if ($booking['status'] == 'pending') {
            $this->bookingModel->update($id, ['status' => 'confirmed']);
            session()->setFlashdata('success', 'Booking berhasil dikonfirmasi.');
        } else {
            session()->setFlashdata('error', 'Status booking sudah ' . $booking['status']);
        }
        return redirect()->to('/admin/bookings'); 
    }
    
    public function confirmWithTable($id, $tableNumber)
    {
        if (!in_array(session()->get('role'), ['admin', 'mitra'])) return redirect()->to('/login');
        $booking = $this->bookingModel->find($id);
        if (!$booking) return redirect()->back();
        if (empty($tableNumber)) return redirect()->back();
        
        $decodedTableNumber = urldecode($tableNumber);

        $db = \Config\Database::connect();
        $conflict = $db->table('bookings')
            ->where('id !=', $id)
            ->where('pc_number', $decodedTableNumber)
            ->where('booking_date', $booking['booking_date'])
            ->whereIn('status', ['confirmed', 'cooking', 'served']) 
            ->where('start_time <', $booking['end_time'])
            ->where('end_time >', $booking['start_time'])
            ->countAllResults();

        if ($conflict > 0) {
            return redirect()->back()->with('error', 'GAGAL: Meja/PC "' . $decodedTableNumber . '" sudah dibooking pada jam tersebut!');
        }

        if ($booking['status'] == 'pending' || $booking['status'] == 'confirmed') {
            $this->bookingModel->update($id, ['status' => 'confirmed', 'pc_number' => $decodedTableNumber]);
            session()->setFlashdata('success', 'Data diupdate.');
        }
        return redirect()->to('/admin/bookings'); 
    }
}