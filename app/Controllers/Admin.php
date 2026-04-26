<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\ProductModel;
use App\Models\BookingModel; // Diperlukan untuk dashboard
use App\Models\OrderModel;   // Diperlukan untuk dashboard

class Admin extends BaseController
{
    public function __construct()
    {
        // Load helper standar
        helper(['form', 'url', 'session', 'number']);
    }

    // =========================================================================
    // 1. AUTHENTICATION (LOGIN & LOGOUT)
    // =========================================================================
    public function login()
    {
        // Jika sudah login, redirect sesuai role
        if (session()->get('isLoggedIn')) {
            if (session()->get('role') == 'admin') {
                return redirect()->to('/dashboard_admin');
            } elseif (session()->get('role') == 'mitra') {
                return redirect()->to('/dashboard_mitra'); // Arahkan mitra ke dashboardnya
            } else {
                return redirect()->to('/dashboard');
            }
        }
        return view('backend/login/index');
    }

    public function process_login()
    {
        $session = session();
        $model = new UserModel();
        
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');
        
        $data = $model->where('username', $username)->first();

        if ($data) {
            $pass = $data['password'];
            
            if (password_verify($password, $pass)) {
                
                // [LOGIKA BARU] CEK STATUS AKUN
                if (isset($data['status'])) {
                    if ($data['status'] == 'pending') {
                        $session->setFlashdata('error', 'Akun Anda sedang menunggu persetujuan Admin.');
                        return redirect()->to('/login');
                    }
                    if ($data['status'] == 'rejected') {
                        $session->setFlashdata('error', 'Maaf, pendaftaran akun Anda ditolak.');
                        return redirect()->to('/login');
                    }
                }

                // LOGIN SUKSES
                $model->update($data['id'], ['last_login' => date('Y-m-d H:i:s')]);
                
                $ses_data = [
                    'id_user'        => $data['id'], 
                    'id'             => $data['id'], 
                    'username'       => $data['username'],
                    'email'          => $data['email'],
                    'role'           => $data['role'],
                    'partnership_id' => $data['partnership_id'] ?? null, // [PENTING] Tambahan ID Kemitraan untuk role Mitra
                    'created_at'     => $data['created_at'],
                    'isLoggedIn'     => TRUE
                ];
                $session->set($ses_data);

                // Redirect berdasarkan role
                if ($data['role'] == 'admin') {
                    return redirect()->to('/dashboard_admin');
                } elseif ($data['role'] == 'mitra') {
                    return redirect()->to('/dashboard_mitra'); // [PENTING] Redirect khusus Mitra
                } else {
                    return redirect()->to('/dashboard'); // Role user biasa
                }
            } else {
                $session->setFlashdata('error', 'Password Salah.');
                return redirect()->to('/login');
            }
        } else {
            $session->setFlashdata('error', 'Username tidak ditemukan.');
            return redirect()->to('/login');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }

    // =========================================================================
    // 2. DASHBOARD ADMIN (LOGIC UTAMA)
    // =========================================================================
    public function dashboard_admin()
    {
        if (session()->get('role') != 'admin') return redirect()->to('/login');
        date_default_timezone_set('Asia/Jakarta');
        $db = \Config\Database::connect();
        
        // Setup Tanggal
        $bulan_ini = date('m');
        $tahun_ini = date('Y');
        $bulan_lalu = date('m', strtotime('-1 month'));
        $tahun_lalu = date('Y', strtotime('-1 month'));

        // ---------------------------------------------------------------------
        // A. REVENUE CALCULATION (BOOKING + ORDER)
        // ---------------------------------------------------------------------
        // Revenue Bulan Ini
        $revBookingNow = $db->table('bookings')->selectSum('total_price')
            ->where('MONTH(booking_date)', $bulan_ini)->where('YEAR(booking_date)', $tahun_ini)
            ->whereIn('status', ['confirmed', 'completed'])->get()->getRow()->total_price ?? 0;
            
        $revOrderNow = $db->table('orders')->selectSum('total_price')
            ->where('MONTH(created_at)', $bulan_ini)->where('YEAR(created_at)', $tahun_ini)
            ->whereIn('status', ['paid', 'completed', 'served'])->get()->getRow()->total_price ?? 0;
        
        $totalRevenue = $revBookingNow + $revOrderNow;

        // Revenue Bulan Lalu (Untuk Persentase)
        $revBookingLast = $db->table('bookings')->selectSum('total_price')
            ->where('MONTH(booking_date)', $bulan_lalu)->where('YEAR(booking_date)', $tahun_lalu)
            ->whereIn('status', ['confirmed', 'completed'])->get()->getRow()->total_price ?? 0;
            
        $revOrderLast = $db->table('orders')->selectSum('total_price')
            ->where('MONTH(created_at)', $bulan_lalu)->where('YEAR(created_at)', $tahun_lalu)
            ->whereIn('status', ['paid', 'completed', 'served'])->get()->getRow()->total_price ?? 0;
            
        $totalRevenueLast = $revBookingLast + $revOrderLast;

        // ---------------------------------------------------------------------
        // B. USERS CALCULATION
        // ---------------------------------------------------------------------
        $totalUsers = $db->table('users')->where('role', 'user')->countAllResults();
        
        $newUsersNow = $db->table('users')->where('role', 'user')
            ->where('MONTH(created_at)', $bulan_ini)->where('YEAR(created_at)', $tahun_ini)
            ->countAllResults();
            
        $newUsersLast = $db->table('users')->where('role', 'user')
            ->where('MONTH(created_at)', $bulan_lalu)->where('YEAR(created_at)', $tahun_lalu)
            ->countAllResults();

        // ---------------------------------------------------------------------
        // C. TRANSAKSI SUKSES CALCULATION (Diambil dari Orders F&B saja)
        // ---------------------------------------------------------------------
        $soldNow = $db->table('orders')
            ->where('MONTH(created_at)', $bulan_ini)->where('YEAR(created_at)', $tahun_ini)
            ->whereIn('status', ['paid', 'completed', 'served'])->countAllResults();
            
        $soldLast = $db->table('orders')
            ->where('MONTH(created_at)', $bulan_lalu)->where('YEAR(created_at)', $tahun_lalu)
            ->whereIn('status', ['paid', 'completed', 'served'])->countAllResults();
        
        // Catatan: Jika ingin menghitung total semua transaksi (Booking PC + Order F&B), ganti soldNow/Last dengan:
        // $totalTransactionsNow = $revBookingNow + $revOrderNow;

        // ---------------------------------------------------------------------
        // D. ACTIVE SESSIONS
        // ---------------------------------------------------------------------
        $currentTime = date('Y-m-d H:i:s');
        $db = \Config\Database::connect(); 
        $sql = "SELECT COUNT(id) as active_count 
        FROM bookings
        WHERE status = 'confirmed'
        AND CONCAT(booking_date, ' ', start_time) <= '{$currentTime}'
        AND end_time > '{$currentTime}';";
        $result = $db->query($sql)->getRow();
        $activeSessions = $result->active_count ?? 0;

        // ---------------------------------------------------------------------
        // E. CHART DATA (REVENUE PER BULAN TAHUN INI)
        // ---------------------------------------------------------------------
        $chartData = [];
        for ($i = 1; $i <= 12; $i++) {
            $b = $db->table('bookings')->selectSum('total_price')
                ->where('YEAR(booking_date)', $tahun_ini)->where('MONTH(booking_date)', $i)
                ->whereIn('status', ['confirmed', 'completed'])->get()->getRow()->total_price ?? 0;
            $o = $db->table('orders')->selectSum('total_price')
                ->where('YEAR(created_at)', $tahun_ini)->where('MONTH(created_at)', $i)
                ->whereIn('status', ['paid', 'completed', 'served'])->get()->getRow()->total_price ?? 0;
            $chartData[] = (int)($b + $o);
        }

        // ---------------------------------------------------------------------
        // F. LATEST TRANSACTIONS (MERGE BOOKING + ORDER)
        // ---------------------------------------------------------------------
        // Ambil 5 Booking Terakhir
        $latestBookings = $db->table('bookings')
            ->select('bookings.id, users.username as name, users.email, booking_code as code, total_price, bookings.status, bookings.created_at as date, "booking" as type')
            ->join('users', 'users.id = bookings.user_id')
            ->orderBy('bookings.created_at', 'DESC')->limit(5)->get()->getResultArray();

        // Ambil 5 Order Terakhir
        $latestOrders = $db->table('orders')
            ->select('orders.id, users.username as name, users.email, order_code as code, total_price, orders.status, orders.created_at as date, "order" as type')
            ->join('users', 'users.id = orders.user_id')
            ->orderBy('orders.created_at', 'DESC')->limit(5)->get()->getResultArray();

        // Gabung dan Sortir
        $transactions = array_merge($latestBookings, $latestOrders);
        usort($transactions, function($a, $b) {
            return strtotime($b['date']) - strtotime($a['date']);
        });
        $transactions = array_slice($transactions, 0, 6); // Ambil 6 teratas

        // ---------------------------------------------------------------------
        // G. PASS DATA TO VIEW
        // ---------------------------------------------------------------------
        $data = [
            'title'           => 'Dashboard Admin',
            'total_revenue'   => $totalRevenue,
            'total_users'     => $totalUsers, // Akumulasi total user
            'new_users'       => $newUsersNow, // User baru bulan ini
            'products_sold'   => $soldNow, // Transaksi sukses F&B bulan ini (sebagai indikator 'Products Sold')
            'active_sessions' => $activeSessions,
            
            // Logika Persentase
            'perc_revenue'    => $this->hitung_persentase($totalRevenue, $totalRevenueLast),
            'perc_users'      => $this->hitung_persentase($newUsersNow, $newUsersLast),
            'perc_sold'       => $this->hitung_persentase($soldNow, $soldLast),
            
            'chart_data'      => json_encode($chartData),
            'transactions'    => $transactions
        ];

        return view('backend/admin/dashboard/index', $data);
    }

    // Helper Persentase
    private function hitung_persentase($current, $previous)
    {
        if ($previous == 0) {
            $val = ($current > 0) ? 100 : 0;
        } else {
            $val = (($current - $previous) / $previous) * 100;
        }
        $val = round($val, 1);
        return [
            'value' => ($val > 0 ? '+' : '') . $val,
            'is_positive' => ($val >= 0)
        ];
    }

    // =========================================================================
    // 3. PRODUCT MANAGEMENT (DITAMBAHKAN UPDATE & DEBUGGING)
    // =========================================================================
    public function products() {
        if (session()->get('role') != 'admin') return redirect()->to('/login');
        $productModel = new ProductModel();
        $data['products'] = $productModel->findAll();
        // Pastikan view ini ada, atau sesuaikan path-nya
        return view('backend/products/index', $data); 
    }

    // Method ini tidak selalu dibutuhkan jika pakai modal, tapi biar lengkap
    public function product_create() {
        if (session()->get('role') != 'admin') return redirect()->to('/login');
        return view('backend/products/create');
    }

    public function product_store() {
        if (session()->get('role') != 'admin') return redirect()->to('/login');
        $productModel = new ProductModel();

        // --- KODE DEBUGGING TEMPORARY DIMASUKKAN DI SINI ---
        $fileGambar = $this->request->getFile('image');
        
        // dd digunakan untuk mematikan proses dan melihat nilai variabel
        if ($fileGambar->getError() != 4) {
             // Jika file terdeteksi
             $error = $fileGambar->getError();
             $errorString = $fileGambar->getErrorString();
             
             // Coba Move File ke folder uploads
             if (!$fileGambar->move('uploads', $fileGambar->getRandomName())) {
                 // Jika move GAGAL (karena izin folder/server), tampilkan detail error
                 dd('Move File GAGAL!', [
                     'System Error Code' => $error,
                     'System Error Message' => $errorString,
                     'Izin Folder Public/uploads' => 'Mungkin 755/775. Coba 777.',
                     'File Detail' => $fileGambar // Cek status file sebelum save
                 ]);
             }
             // Jika move berhasil, hapus file yang barusan dipindahkan
             // Note: Di kode selanjutnya akan dipindahkan lagi. Ini hanya untuk tes.
             
             // Karena move berhasil, lanjutkan kode normal
             $namaFileGambar = $fileGambar->getName(); // Ambil nama file hasil move (sudah di-rename)
             
             // HAPUS SEMENTARA: Kita biarkan saja kode store di bawah yang melanjutkan.
             // Kita hanya ingin memastikan proses move() berhasil atau gagal
             
             // **KODE DEBUGGING JIKA MOVE BERHASIL:**
             $namaFileGambar = $fileGambar->getName(); // Ambil nama file temporary
             if (!$fileGambar->isValid() || $fileGambar->hasMoved()) {
                 // Jika sudah dipindahkan, ambil nama file yang sudah di-random
                 $namaFileGambar = $fileGambar->getName();
             } else {
                 $namaFileGambar = $fileGambar->getRandomName(); // Generate nama baru
                 if(!$fileGambar->move('uploads', $namaFileGambar)) {
                     dd('FINAL MOVE GAGAL!', $fileGambar->getErrorString());
                 }
             }

        } else {
            // Jika file tidak diterima
            // dd('File TIDAK DITERIMA oleh PHP!', [
            //     'PHP FILES ARRAY' => $_FILES,
            //     'Error Code' => '4 (NO FILE UPLOADED) - Cek PHP.INI atau ukuran file'
            // ]);
            // Kita lanjut ke logika store normal (yang akan menyimpan default.png)
            $namaFileGambar = 'default.png'; // Fallback normal
        }
        // --- AKHIR KODE DEBUGGING TEMPORARY ---

        // =============================================================
        // Lanjutkan Logic STORE NORMAL (Setelah Kode Debugging Dihapus)
        // =============================================================
        if (!$this->validate([
            'name'  => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|numeric',
            'image' => ['rules' => 'is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png]']
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // --- KODE ASLI UNTUK PROSES UPLOAD ---
        $fileGambar = $this->request->getFile('image');
        $namaFileGambar = ($fileGambar->getError() == 4) ? 'default.png' : $fileGambar->getRandomName();
        if ($namaFileGambar != 'default.png') {
            // Kita harus pastikan move berhasil sebelum save
            if(!$fileGambar->move('uploads', $namaFileGambar)) {
                 // JIKA GAGAL PINDAH, TAMPILKAN ERROR KE USER BUKAN KE DEBUGGER
                 session()->setFlashdata('error', 'Gagal menyimpan gambar. Periksa izin folder "uploads" (777).');
                 return redirect()->back()->withInput();
            }
        }
        // --- AKHIR KODE ASLI UPLOAD ---

        $productModel->save([
            'name'        => $this->request->getPost('name'),
            'category'    => $this->request->getPost('category'),
            'brand'       => $this->request->getPost('brand'),
            'price'       => $this->request->getPost('price'),
            'stock'       => $this->request->getPost('stock'),
            'description' => $this->request->getPost('description'),
            'image'       => $namaFileGambar,
        ]);

        session()->setFlashdata('success', 'Produk berhasil ditambahkan.');
        return redirect()->to('/product');
    }

    /**
     * Method untuk menangani proses Update data produk termasuk gambar
     */
    public function product_update($id) {
        if (session()->get('role') != 'admin') return redirect()->to('/login');
        
        $productModel = new ProductModel();
        $productLama = $productModel->find($id); // Ambil data lama
        
        // 1. Validasi
        if (!$this->validate([
            'name'  => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|numeric',
            // Validasi file hanya jika ada file baru yang diupload
            'image' => ['rules' => 'mime_in[image,image/jpg,image/jpeg,image/png]|max_size[image,2048]']
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $fileGambar = $this->request->getFile('image');
        $namaFileLama = $this->request->getPost('image_lama'); // Dari input hidden di view

        // 2. Logic Penggantian Gambar
        if ($fileGambar->getError() == 4) {
            // TIDAK ADA file baru diupload, pakai nama file lama
            $namaFileGambar = $namaFileLama;
        } else {
            // ADA file baru diupload
            $namaFileGambar = $fileGambar->getRandomName();
            
            // Lakukan pemindahan file
            if(!$fileGambar->move('uploads', $namaFileGambar)) {
                // JIKA MOVE GAGAL, KEMBALIKAN ERROR
                session()->setFlashdata('error', 'Gagal menyimpan gambar baru. Periksa izin folder "uploads" (777).');
                return redirect()->back()->withInput();
            }

            // Hapus file lama jika ada dan bukan default.png
            if ($namaFileLama != 'default.png' && file_exists('uploads/' . $namaFileLama)) {
                unlink('uploads/' . $namaFileLama);
            }
        }

        // 3. Simpan Perubahan
        $productModel->update($id, [
            'name'        => $this->request->getPost('name'),
            'category'    => $this->request->getPost('category'),
            'brand'       => $this->request->getPost('brand'),
            'price'       => $this->request->getPost('price'),
            'stock'       => $this->request->getPost('stock'),
            'description' => $this->request->getPost('description'),
            'image'       => $namaFileGambar, // Update nama file
        ]);

        session()->setFlashdata('success', 'Produk berhasil diupdate.');
        return redirect()->to('/product');
    }

    public function product_delete($id) {
        if (session()->get('role') != 'admin') return redirect()->to('/login');
        $productModel = new ProductModel();
        $product = $productModel->find($id);
        
        if ($product['image'] && $product['image'] != 'default.png' && file_exists('uploads/' . $product['image'])) {
            unlink('uploads/' . $product['image']);
        }
        
        $productModel->delete($id);
        session()->setFlashdata('success', 'Produk berhasil dihapus.');
        return redirect()->to('/product');
    }
}