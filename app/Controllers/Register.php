<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Register extends BaseController
{
    public function index()
    {
        helper(['form']);
        // Pastikan nama file view ini sesuai dengan folder Anda
        return view('backend/register/index'); 
    }

    public function process()
    {
        helper(['form']);
        
        $rules = [
            'username' => [
                'rules' => 'required|min_length[3]|max_length[20]|is_unique[users.username]',
                'errors' => [
                    'required' => 'Username wajib diisi.',
                    'min_length' => 'Username minimal 3 karakter.',
                    'is_unique' => 'Username ini sudah dipakai.'
                ]
            ],
            'email' => [
                'rules' => 'required|min_length[6]|max_length[50]|valid_email|is_unique[users.email]',
                'errors' => [
                    'valid_email' => 'Format email tidak valid.',
                    'is_unique' => 'Email ini sudah terdaftar.'
                ]
            ],
            'password' => [
                'rules' => 'required|min_length[6]|max_length[255]',
                'errors' => [
                    'min_length' => 'Password minimal 6 karakter.'
                ]
            ],
            'confpassword' => [
                'rules' => 'matches[password]',
                'errors' => [
                    'matches' => 'Konfirmasi password tidak cocok.'
                ]
            ]
        ];

        if (! $this->validate($rules)) {
            // Kembalikan ke halaman register dengan error
            return view('backend/register/index', [
                'validation' => $this->validator
            ]);
        }

        $userModel = new UserModel();

        // Ambil input username untuk keperluan pesan WA
        $username = $this->request->getVar('username');

        // Data yang akan disimpan
        $data = [
            'username' => $username,
            'email'    => $this->request->getVar('email'),
            'password' => password_hash($this->request->getVar('password'), PASSWORD_DEFAULT), 
            'role'     => 'user',
            'status'   => 'pending' // Akun tidak langsung aktif untuk mencegah spam
        ];

        $userModel->save($data);

        // =====================================================================
        // LOGIKA LINK WHATSAPP UNTUK AKTIVASI (OPSI B)
        // =====================================================================
        
        // Ganti nomor di bawah dengan nomor WhatsApp Admin Anda (Gunakan kode negara 62)
        $noWaAdmin = "6281234567890"; 
        
        $pesanWa = "Halo Admin WARDA, saya baru saja mendaftar dengan username: *" . $username . "*. Tolong tinjau dan aktifkan akun saya ya agar bisa mulai booking!";
        $linkWa = "https://wa.me/" . $noWaAdmin . "?text=" . urlencode($pesanWa);

        // Buat pesan sukses yang mengandung tombol/link ke WhatsApp
        $pesanSukses = "Pendaftaran berhasil! Akun Anda sedang menunggu persetujuan Admin.<br><br>" . 
                       "Agar bisa segera digunakan, silakan <a href='" . $linkWa . "' target='_blank' class='font-bold text-green-500 hover:underline'><i class='fa-brands fa-whatsapp'></i> Chat Admin Sekarang</a> untuk aktivasi instan.";

        // Set pesan ke Flashdata
        session()->setFlashdata('success', $pesanSukses);

        return redirect()->to('/login');
    }
}