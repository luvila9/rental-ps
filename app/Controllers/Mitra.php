<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Mitra extends BaseController
{
    public function index()
    {
        if (!session()->get('isLoggedIn') || session()->get('role') != 'mitra') {
            return redirect()->to('/login');
        }

        $db = \Config\Database::connect();
        $emailUser = session()->get('email');
        $whatsapp = str_replace('@mitra.warda.com', '', $emailUser);
        
        $data['mitra_info'] = $db->table('partnerships')->where('whatsapp', $whatsapp)->get()->getRowArray();

        if (!$data['mitra_info']) {
            session()->destroy();
            return redirect()->to('/login')->with('error', 'Data kemitraan tidak ditemukan.');
        }

        $lokasiMitra = $data['mitra_info']['name'];

        // 1. DATA TRANSAKSI
        $data['transactions'] = $db->table('bookings')
            ->whereIn('status', ['paid', 'completed', 'confirmed', 'served'])
            ->like('table_number', $lokasiMitra)
            ->orderBy('created_at', 'DESC')
            ->get()->getResultArray();

        $totalPendapatanKotor = 0;
        foreach ($data['transactions'] as $trx) {
            $totalPendapatanKotor += $trx['total_price'];
        }

        $data['total_revenue'] = $totalPendapatanKotor;
        $data['mitra_share'] = $totalPendapatanKotor * 0.40; // 40% Bagi Hasil
        $data['total_transactions'] = count($data['transactions']);

        // 2. DATA ACTIVE SESSIONS (PC SEDANG JALAN)
        $currentTime = date('Y-m-d H:i:s');
        $sql = "SELECT COUNT(id) as active_count FROM bookings 
                WHERE status = 'confirmed' 
                AND CONCAT(booking_date, ' ', start_time) <= '{$currentTime}' 
                AND end_time > '{$currentTime}' 
                AND table_number LIKE '%{$lokasiMitra}%'";
        $data['active_sessions'] = $db->query($sql)->getRow()->active_count ?? 0;

        // 3. DATA CHART (GRAFIK PENDAPATAN PER BULAN TAHUN INI)
        $tahun_ini = date('Y');
        $chartData = [];
        for ($i = 1; $i <= 12; $i++) {
            $b = $db->table('bookings')->selectSum('total_price')
                ->where('YEAR(booking_date)', $tahun_ini)->where('MONTH(booking_date)', $i)
                ->whereIn('status', ['confirmed', 'completed', 'paid'])
                ->like('table_number', $lokasiMitra)
                ->get()->getRow()->total_price ?? 0;
            $chartData[] = (int)$b;
        }
        $data['chart_data'] = json_encode($chartData);

        return view('modules/dashboard-mitra/index', $data);
    }

    public function updateProfile()
    {
        if (!in_array(session()->get('role'), ['admin', 'mitra'])) return redirect()->to('/login');

        $db = \Config\Database::connect();
        $id = $this->request->getPost('id');
        
        $mitra = $db->table('partnerships')->where('id', $id)->get()->getRowArray();
        
        // 1. PASTIKAN FOLDER UPLOADS/MITRA ADA
        $uploadPath = 'uploads/mitra';
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }

        // 2. Ambil file
        $files = $this->request->getFileMultiple('photo');
        $uploadedFiles = [];
        $hasNewFiles = false;

        // Cek file valid
        if ($files) {
            foreach ($files as $file) {
                if ($file->isValid() && !$file->hasMoved()) {
                    $hasNewFiles = true;
                    break;
                }
            }
        }

        if ($hasNewFiles) {
            // Hapus foto lama
            $oldPhotos = json_decode($mitra['photo'] ?? '[]');
            if (is_array($oldPhotos)) {
                foreach ($oldPhotos as $oldPhoto) {
                    if (file_exists($uploadPath . '/' . $oldPhoto)) unlink($uploadPath . '/' . $oldPhoto);
                }
            } elseif (!empty($mitra['photo']) && file_exists($uploadPath . '/' . $mitra['photo'])) {
                unlink($uploadPath . '/' . $mitra['photo']); 
            }

            // Simpan foto baru ke folder mitra
            foreach ($files as $file) {
                if ($file->isValid() && !$file->hasMoved()) {
                    $newName = $file->getRandomName();
                    $file->move($uploadPath, $newName);
                    $uploadedFiles[] = $newName;
                }
            }
            $fotoToSave = json_encode($uploadedFiles); 
        } else {
            $fotoToSave = $mitra['photo'];
            if(!empty($fotoToSave) && !is_array(json_decode($fotoToSave))) {
                $fotoToSave = json_encode([$fotoToSave]);
            }
        }

        // 3. Update Database & Cek Publikasi
        $isPublished = (!empty($fotoToSave) && $fotoToSave != '[]' && !empty($this->request->getPost('description')) && !empty($this->request->getPost('ps_available'))) ? 1 : 0;

        $db->table('partnerships')->where('id', $id)->update([
            'address'             => $this->request->getPost('address'),
            'description'         => $this->request->getPost('description'),
            'ps_available'        => implode(', ', $this->request->getPost('ps_available') ?? []),
            'gmaps_link'          => $this->request->getPost('gmaps_link'),
            
            // --- INI PENAMBAHAN 3 KOLOM REKENING ---
            'bank_name'           => $this->request->getPost('bank_name'),
            'bank_account_number' => $this->request->getPost('bank_account_number'),
            'bank_account_name'   => $this->request->getPost('bank_account_name'),
            // ---------------------------------------

            'photo'               => $fotoToSave,
            'is_published'        => $isPublished
        ]);

        return redirect()->back()->with('success', 'Profil cabang dan informasi rekening berhasil diperbarui!');
    }
}