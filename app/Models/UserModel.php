<?php 

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    
    // KOLOM YANG DIIZINKAN
    // PENTING: Saya menambahkan 'status' di sini agar error "There is no data to update" hilang.
    protected $allowedFields    = [
        'username', 
        'email', 
        'password', 
        'phone',
        'role', 
        'last_login',
        'status' // <--- WAJIB ADA untuk fitur verifikasi akun admin
    ];

    // MENGAKTIFKAN TIMESTAMPS SECARA BENAR
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime'; // Format yang sesuai dengan DATETIME di DB
    protected $createdField  = 'created_at'; // Nama kolom created_at
    protected $updatedField  = 'updated_at'; // Nama kolom updated_at

    // Opsi tambahan untuk memastikan data terisi sebelum INSERT/UPDATE
    // protected $skipValidation = false; 
    
    // --- AKTIFKAN HASHING DI MODEL ---
    // Callback ini akan otomatis berjalan sebelum data disimpan (Register)
   // protected $beforeInsert = ['hashPassword'];

    protected function hashPassword(array $data)
    {
        if (isset($data['data']['password'])) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
        }
        return $data;
    }
}