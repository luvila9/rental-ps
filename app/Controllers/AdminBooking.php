<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\BookingModel;

class AdminBooking extends BaseController
{
    protected $bookingModel;

    public function __construct()
    {
        $this->bookingModel = new BookingModel();
    }

    public function index()
    {
        if (!in_array(session()->get('role'), ['admin', 'mitra'])) return redirect()->to('/login');

        if (session()->get('role') == 'mitra') {
            $db = \Config\Database::connect();
            
            // 1. Ambil ID Akun yang sedang login
            $userId = session()->get('id_user') ?? session()->get('id');
            
            // 2. Ambil data user dari DB untuk memastikan partnership_id terbaca
            $userDb = $db->table('users')->where('id', $userId)->get()->getRowArray();
            $partnershipId = $userDb['partnership_id'] ?? null;
            
            // 3. Cari nama cabangnya
            $lokasiMitra = 'UNKNOWN';
            if ($partnershipId) {
                $mitra = $db->table('partnerships')->where('id', $partnershipId)->get()->getRowArray();
                $lokasiMitra = $mitra['name'] ?? 'UNKNOWN';
            }

            // 4. Tampilkan pesanan yang masuk ke cabang tersebut
            $data['bookings'] = $this->bookingModel->like('pc_number', $lokasiMitra)->orderBy('created_at', 'DESC')->findAll();
        } else {
            // Admin melihat semua pesanan
            $data['bookings'] = $this->bookingModel->orderBy('created_at', 'DESC')->findAll();
        }
        
        return view('backend/admin/bookings/index', $data);
    }

    public function updateStatus($id, $status)
    {
        if (!in_array(session()->get('role'), ['admin', 'mitra'])) return redirect()->to('/login');
        $this->bookingModel->update($id, ['status' => $status]);
        return redirect()->back()->with('success', 'Status berhasil diperbarui.');
    }

    public function delete($id)
    {
        if (!in_array(session()->get('role'), ['admin', 'mitra'])) return redirect()->to('/login');
        $this->bookingModel->delete($id);
        return redirect()->back()->with('success', 'Data booking berhasil dihapus.');
    }
}