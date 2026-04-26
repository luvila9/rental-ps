<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class AdminPartnership extends BaseController
{
    public function index()
    {
        if (session()->get('role') != 'admin') return redirect()->to('/login');
        $db = \Config\Database::connect();
        $data['partnerships'] = $db->table('partnerships')->orderBy('created_at', 'DESC')->get()->getResultArray();
        return view('backend/admin/partnerships/index', $data);
    }

    public function updateStatus($id, $status)
    {
        if (session()->get('role') != 'admin') return redirect()->to('/login');

        $db = \Config\Database::connect();
        $db->table('partnerships')->where('id', $id)->update(['status' => $status]);
        
        if ($status == 'approved') {
            $mitra = $db->table('partnerships')->where('id', $id)->get()->getRowArray();
            
            $namaDepan = strtolower(explode(' ', trim($mitra['name']))[0]);
            $username = $namaDepan . rand(100, 999);
            $passwordPlain = 'mitra123';
            $passwordHash = password_hash($passwordPlain, PASSWORD_DEFAULT);
            $emailDummy = $mitra['whatsapp'] . '@mitra.warda.com';

            $cekUser = $db->table('users')->where('email', $emailDummy)->countAllResults();

            if ($cekUser == 0) {
                // Insert ke tabel users
                $db->table('users')->insert([
                    'username'       => $username,
                    'email'          => $emailDummy, 
                    'password'       => $passwordHash,
                    'role'           => 'mitra',        
                    'partnership_id' => $id, // <-- INI YANG MEMPERBAIKI MASALAH
                    'status'         => 'active',
                    'created_at'     => date('Y-m-d H:i:s')
                ]);

                $pesanAkun = "Status Mitra disetujui!<br><br>" .
                             "Sistem telah membuatkan akun untuk mitra ini:<br>" .
                             "Username: <b>{$username}</b><br>" .
                             "Password: <b>{$passwordPlain}</b><br><br>" .
                             "<i>Silakan copy dan kirimkan info login di atas melalui WhatsApp Mitra.</i>";

                return redirect()->back()->with('success', $pesanAkun);
            }
        }
        
        return redirect()->back()->with('success', 'Status pengajuan mitra berhasil diubah!');
    }

    public function delete($id)
    {
        if (session()->get('role') != 'admin') return redirect()->to('/login');
        $db = \Config\Database::connect();
        $db->table('partnerships')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Data pengajuan berhasil dihapus!');
    }
}