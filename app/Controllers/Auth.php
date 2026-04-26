<?php

namespace App\Controllers;

use App\Models\UserModel; // Pastikan Model User Anda sudah ada

class Auth extends BaseController
{
    public function loginApi()
    {
        // 1. Terima data JSON dari Flutter
        // Kita gunakan getJSON(true) agar jadi array, lebih aman
        $input = $this->request->getJSON(true); 
        $email = $input['email'] ?? '';
        $password = $input['password'] ?? '';

        // 2. Cari User di Database
        $userModel = new UserModel();
        $user = $userModel->where('email', $email)->first();

        // 3. Logika Pengecekan (PINTAR)
        if ($user) {
            // Cek 1: Apakah password di DB adalah HASH (Enkripsi)?
            $cekHash = password_verify($password, $user['password']);
            
            // Cek 2: Apakah password di DB adalah Tulisan BIASA? (Untuk data dummy/tes)
            $cekBiasa = ($password === $user['password']);

            // Jika SALAH SATU benar, maka izinkan masuk
            if ($cekHash || $cekBiasa) {
                return response()->setJSON([
                    'status' => 200,
                    'error' => false,
                    'message' => 'Login Berhasil',
                    'data' => [
                        'id' => $user['id'],
                        'nama' => $user['nama'] ?? $user['username'], // Jaga-jaga nama kolom beda
                        'email' => $user['email'],
                        'role' => $user['role']
                    ]
                ]);
            }
        }

        // 4. Jika Gagal (Tampilkan Info Debugging agar kita tahu salahnya dimana)
        return response()->setJSON([
            'status' => 401,
            'error' => true,
            'message' => 'Login Gagal! Cek Debug.',
            'debug' => [
                'email_diterima' => $email,
                'password_diterima' => $password,
                'user_ditemukan' => $user ? 'YA (ID: '.$user['id'].')' : 'TIDAK',
                'password_db_hash' => $user ? substr($user['password'], 0, 10).'...' : '-',
            ]
        ]);
    }
}