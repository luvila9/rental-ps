<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\BookingModel; 

class Payment extends BaseController
{
    protected $bookingModel;

    public function __construct()
    {
        // INISIASI BOOKING MODEL
        $this->bookingModel = new BookingModel();
    }

    // Halaman 1: FORMULIR PILIH METODE PEMBAYARAN (Memakai payment-view)
    public function index($bookingId = null) 
    {
        // 1. Ambil data booking
        $booking = $this->bookingModel->find($bookingId);

        if ($booking === null) {
            // 2. Jika data tidak ditemukan, lakukan redirect atau tampilkan 404
            session()->setFlashdata('error', 'Transaksi tidak ditemukan atau sudah selesai.');
            return redirect()->to(base_url('/dashboard')); 
        }

        // 3. Jika ditemukan, kirim data ke view
        $data = [
            'booking' => $booking,
            // Anda dapat menambahkan data lain yang diperlukan di sini
        ];

        // Memastikan field 'pc_number' (Nomor Meja) terbawa ke View
        return view('modules/payment-view/index', $data);
    }

    // Halaman 2: PROSES & INSTRUKSI PEMBAYARAN (Memakai payment-instruction)
    public function process()
    {
        $bookingId = $this->request->getPost('booking_id');
        $method    = $this->request->getPost('payment_method');
        
        // Ambil data booking lagi untuk mendapatkan detail lengkap
        $booking = $this->bookingModel->find($bookingId);

        if (!$booking) {
             return redirect()->back()->with('error', 'Data transaksi tidak ditemukan.');
        }

        $data = [
            'booking_id'     => $bookingId,
            'amount'         => $booking['total_price'], // MENGGUNAKAN HARGA DARI DB
            'payment_method' => $method,
            'booking'        => $booking // Kirim data booking lengkap (termasuk pc_number/table_number)
        ];

        // Jangan panggil 'payment-view', tapi panggil 'payment-instruction'
        return view('modules/payment-instruction/index', $data);
    }
}