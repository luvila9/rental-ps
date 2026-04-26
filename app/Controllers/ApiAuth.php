<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\API\ResponseTrait;

class ApiAuth extends BaseController
{
    use ResponseTrait;

    // 1. REGISTER
    public function register()
    {
        $json = $this->request->getJSON();
        $model = new UserModel();

        // 1. Validasi Data Masuk (Cek nama, email, password, phone)
        if (!isset($json->nama) || !isset($json->email) || !isset($json->password)) {
            return response()->setJSON(['status' => 400, 'message' => 'Data JSON tidak lengkap']);
        }

        // 2. Cek Email Kembar
        $existingUser = $model->where('email', $json->email)->first();
        if ($existingUser) {
            return response()->setJSON(['status' => 400, 'message' => 'Email sudah terdaftar!']);
        }

        // 3. Mapping Data (Flutter -> Database)
        $data = [
            // Flutter kirim 'nama', kita simpan ke kolom 'username'
            'username' => $json->nama,  
            'email'    => $json->email,
            'password' => password_hash($json->password, PASSWORD_DEFAULT),
            // Flutter kirim 'phone', kita simpan ke kolom 'phone'
            'phone'    => isset($json->phone) ? $json->phone : '-', 
            'role'     => 'user',
            'status'   => 'active',
        ];

        // 4. Simpan
        try {
            if ($model->insert($data)) {
                return response()->setJSON(['status' => 200, 'message' => 'Registrasi Berhasil!']);
            } else {
                return response()->setJSON(['status' => 500, 'message' => 'Gagal insert database']);
            }
        } catch (\Exception $e) {
            // Ini akan memberitahu error aslinya (misal kolom tidak ditemukan)
            return response()->setJSON(['status' => 500, 'message' => 'Server Error: ' . $e->getMessage()]);
        }
    }

    // 2. LOGIN (Update juga fungsi login agar seragam)
    // ... code register di atas ...

    // UPDATE BAGIAN LOGIN INI
    public function login()
    {
        $json = $this->request->getJSON();
        $model = new UserModel();

        // 1. Cari Email
        $user = $model->where('email', $json->email)->first();

        if (!$user) {
            return response()->setJSON(['status' => 401, 'message' => 'Email tidak terdaftar!']);
        }

        // 2. Cek Password
        if (!password_verify($json->password, $user['password'])) {
            return response()->setJSON(['status' => 401, 'message' => 'Password Salah!']);
        }

        // 3. CEK STATUS (PERBAIKAN DISINI)
        // Ambil status, hapus spasi (trim), dan ubah ke huruf kecil (strtolower)
        $statusAkun = strtolower(trim($user['status'])); 
        
        // Logika: Jika status BUKAN active, maka tolak.
        if ($statusAkun !== 'active') {
            return response()->setJSON([
                'status' => 403, 
                'message' => 'Akun belum disetujui Admin! Status saat ini: ' . $user['status']
            ]);
        }

        // 4. Jika Lolos (Status Active)
        return response()->setJSON([
            'status' => 200, 
            'message' => 'Login Berhasil', 
            'data' => $user
        ]);
    }
}