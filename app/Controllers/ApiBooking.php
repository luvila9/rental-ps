<?php

namespace App\Controllers;

use App\Models\BookingModel;
use CodeIgniter\API\ResponseTrait;

class ApiBooking extends BaseController
{
    use ResponseTrait;

    public function create()
    {
        // Ambil data JSON dari Flutter
        $json = $this->request->getJSON();
        
        if (!$json) {
            return $this->fail('Data JSON tidak ditemukan', 400);
        }
        
        // 1. Generate Kode Booking Unik (Contoh: BKG-123456)
        $bookingCode = 'BKG-' . strtoupper(substr(md5(time()), 0, 6));

        // 2. Siapkan Data Sesuai Tabel Database
        $data = [
            'user_id'      => $json->user_id,
            'booking_code' => $bookingCode,
            'pc_number'    => 'Auto',           // Default
            'rental_type'  => 'in_place',       // Default (bisa diupdate jika Flutter kirim rental_type)
            'name'         => $json->name,
            'email'        => $json->email,
            'phone'        => $json->phone,
            'package'      => $json->package,
            'booking_date' => $json->booking_date,
            'start_time'   => $json->start_time,
            'duration'     => $json->duration,
            'total_price'  => $json->total_price,
            'notes'        => $json->notes ?? '-',  // Tambahkan Notes agar catatan user masuk
            'status'       => 'pending',            // JANGAN LUPA KOMA DI SINI
            
            // PERBAIKAN DI SINI: Gunakan $json, bukan $data
            'payment_method' => $json->payment_method ?? 'Kasir' 
        ];

        $model = new BookingModel();
        
        // 3. Simpan ke Database
        if ($model->insert($data)) {
            return $this->respond([
                'status' => 200, 
                'message' => 'Booking Berhasil!',
                'booking_code' => $bookingCode
            ], 200);
        } else {
            return $this->respond([
                'status' => 400, 
                'message' => 'Gagal Booking', 
                'error' => $model->errors()
            ], 400);
        }
    }
}