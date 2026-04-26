<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingModel extends Model
{
    protected $table              = 'bookings';
    protected $primaryKey         = 'id';
    protected $useAutoIncrement   = true;
    protected $returnType         = 'array';
    protected $useSoftDeletes     = false;
    protected $protectFields      = true;

    // UPDATE: Tambahkan kolom-kolom baru agar diizinkan masuk database
    protected $allowedFields      = [
        'booking_code', 'pc_number', 'total_price', 'status', 
        'name', 'email', 'phone', 'booking_date', 'notes', 'payment_method',
        'package',
        'start_time',
        'end_time',        // FIX: Kolom end_time harus diizinkan
        'duration', 
        'voucher_code', 
        
        'rental_type',
        'table_number',    // ✅ BARU: Kolom table_number (digunakan jika rental_type = in_place)
        
        'organization', 'province', 'city', 'district', 'subdistrict' , 'user_id', 'sewa_ps',
        'address'          // Kolom 'address' yang menyimpan detail lokasi/konfirmasi

    ];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    // ... (Aturan validasi lainnya jika ada)

    // Callbacks
    // ... (Callbacks lainnya jika ada)
    
    // =================================================================
    // ✅ FUNGSI BARU: LOGIKA CEK KETERSEDIAAN MEJA
    // =================================================================

    /**
     * Memeriksa apakah meja tertentu sudah terisi (diproses atau dikonfirmasi) 
     * dalam rentang waktu yang diminta.
     * * @param string $tableNumber Nomor meja yang dicek (misal: "Meja 1")
     * @param string $bookingDate Tanggal booking (Y-m-d)
     * @param string $startTime Jam mulai booking (H:i:s)
     * @param int $duration Durasi booking (jam)
     * @return bool True jika meja terisi (occupied), False jika tersedia (available).
     */
    public function isTableOccupied(string $tableNumber, string $bookingDate, string $startTime, int $duration = 1): bool
    {
        // 1. Hitung Waktu Mulai dan Waktu Selesai dari pesanan baru
        // Kita gabungkan tanggal dan jam dari input untuk mendapatkan format DATETIME penuh (Y-m-d H:i:s)
        $newStartDateTime = $bookingDate . ' ' . $startTime . ':00'; // Tambahkan detik, untuk amannya
        $newEndDateTime = date('Y-m-d H:i:s', strtotime($newStartDateTime . " +{$duration} hours"));
        
        // 2. Query Database: Cari pesanan yang tumpang tindih
        $query = $this->db->table($this->table)
            // Kriteria 1: Meja dan Tipe Rental harus sama (Hanya cek On Site)
            ->where('table_number', $tableNumber)
            ->where('rental_type', 'in_place')
            
            // Kriteria 2: Status pesanan harus Aktif (misalnya sudah dikonfirmasi, sedang berjalan)
            ->whereIn('status', ['confirmed', 'paid', 'in_progress']) 
            
            // Kriteria 3: Pengecekan Overlap Waktu
            // Overlap terjadi jika:
            // (Pesanan yang ada mulai SEBELUM pesanan baru selesai)
            // AND
            // (Pesanan yang ada selesai SETELAH pesanan baru mulai)
            
            ->groupStart()
                // Cek tumpang tindih dengan menggunakan kolom DATETIME di database
                ->where('start_time <', $newEndDateTime) // Pesanan yang ada MULAI sebelum pesanan baru SELESAI
                ->where('end_time >', $newStartDateTime) // Pesanan yang ada SELESAI setelah pesanan baru MULAI
            ->groupEnd()
            
            ->get();
            
        // Jika ada baris yang ditemukan, berarti ada pesanan yang tumpang tindih (meja terisi)
        return $query->getNumRows() > 0;
    }
}