<?php

namespace App\Controllers;

use App\Models\ProductModel; // 1. Import Model

class Home extends BaseController
{
    public function index(): string
    {
        $db = \Config\Database::connect();
        
        // 1. Ambil data turnamen aktif untuk ditampilkan di Landing Page
        $tournaments = $db->table('tournaments')
                          ->where('is_active', 1)
                          ->orderBy('event_date', 'ASC')
                          ->get()->getResultArray();

        // 2. Ambil data pertandingan (Bagan/Skor) untuk masing-masing turnamen
        foreach ($tournaments as &$t) {
            $t['matches'] = $db->table('tournament_matches tm')
                ->select('tm.*, p1.team_name as team1, p2.team_name as team2')
                ->join('tournament_participants p1', 'p1.id = tm.player1_id', 'left')
                ->join('tournament_participants p2', 'p2.id = tm.player2_id', 'left')
                ->where('tm.tournament_id', $t['id'])
                ->orderBy('tm.round', 'ASC')
                ->orderBy('tm.match_number', 'ASC')
                ->get()->getResultArray();
        }

        $data['tournaments'] = $tournaments;

        // ====================================================================
        // 3. TAMBAHAN BARU: Ambil data Mitra untuk ditampilkan di Pop-up Modal
        // ====================================================================
        $data['mitra_list'] = $db->table('partnerships')
                                 ->where('status', 'approved')
                                 ->where('is_published', 1)
                                 ->orderBy('created_at', 'DESC')
                                 ->get()->getResultArray();

        // Kirim data ke View utama
        return view('modules/home/index', $data);
    }

    public function TentangKami(): string
    {
        return view('modules/home/tentang-kami');
    }

    public function harga(): string
    {
        return view('modules/home/harga');
    }

    public function FiturUnggulan(): string
    {
        return view('modules/home/fitur-unggulan');
    }

    public function marketplace(): string
    {
        // 2. Ambil data dari database
        $productModel = new ProductModel();
        $data = [
            // Mengambil semua produk, diurutkan dari yang terbaru
            'products' => $productModel->orderBy('id', 'DESC')->findAll()
        ];

        // 3. Kirim $data ke view
        return view('modules/home/marketplace', $data);
    }
    // =================================================================
    // FUNGSI HALAMAN LOKASI CABANG
    // =================================================================
    public function lokasiCabang()
    {
        $db = \Config\Database::connect();
        
        // Ambil data mitra yang sudah di-ACC Admin dan sudah melengkapi profil (Publish)
        $data['mitra_list'] = $db->table('partnerships')
                                 ->where('status', 'approved')
                                 ->where('is_published', 1)
                                 ->orderBy('created_at', 'DESC')
                                 ->get()->getResultArray();

        $data['title'] = 'Lokasi Cabang | WARDA Playstation';
        
        return view('modules/home/lokasi-cabang', $data);
    }

    // =================================================================
    // FUNGSI GABUNG MITRA
    // =================================================================
    public function applyMitra()
    {
        // Validasi input
        $rules = [
            'nama'         => 'required|min_length[3]',
            'whatsapp'     => 'required|numeric|min_length[10]',
            'alamat'       => 'required',
            'jenis_tempat' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Simpan ke database
        $db = \Config\Database::connect();
        $db->table('partnerships')->insert([
            'name'          => $this->request->getPost('nama'),
            'whatsapp'      => $this->request->getPost('whatsapp'),
            'address'       => $this->request->getPost('alamat'),
            'location_type' => $this->request->getPost('jenis_tempat'),
            'room_size'     => $this->request->getPost('luas'),
            'status'        => 'pending', // Status otomatis pending untuk ditinjau admin
            'created_at'    => date('Y-m-d H:i:s')
        ]);

        // Set pesan sukses sesuai yang Anda inginkan
        session()->setFlashdata('success', 'Pengajuan kemitraan berhasil dikirim dan sedang ditinjau oleh Admin.');
        
        return redirect()->to(base_url('/#mitra'));
    }
}