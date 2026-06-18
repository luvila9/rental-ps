<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\ProductModel;
use App\Models\BookingModel; 
use App\Models\OrderModel;   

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
        if (session()->get('isLoggedIn')) {
            if (session()->get('role') == 'admin') {
                return redirect()->to('/dashboard_admin');
            } elseif (session()->get('role') == 'mitra') {
                return redirect()->to('/dashboard_mitra'); 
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
                
                // CEK STATUS AKUN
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

                $model->update($data['id'], ['last_login' => date('Y-m-d H:i:s')]);
                
                $ses_data = [
                    'id_user'        => $data['id'], 
                    'id'             => $data['id'], 
                    'username'       => $data['username'],
                    'email'          => $data['email'],
                    'role'           => $data['role'],
                    'partnership_id' => $data['partnership_id'] ?? null, 
                    'created_at'     => $data['created_at'],
                    'isLoggedIn'     => TRUE
                ];
                $session->set($ses_data);

                if ($data['role'] == 'admin') {
                    $this->_cleanupInactiveAccounts(); 
                    return redirect()->to('/dashboard_admin');
                } elseif ($data['role'] == 'mitra') {
                    return redirect()->to('/dashboard_mitra'); 
                } else {
                    return redirect()->to('/dashboard'); 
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
    // 2. DASHBOARD ADMIN 
    // =========================================================================
    public function dashboard_admin()
    {
        if (session()->get('role') != 'admin') return redirect()->to('/login');
        date_default_timezone_set('Asia/Jakarta');
        $db = \Config\Database::connect();
        
        $bulan_ini = date('m');
        $tahun_ini = date('Y');
        $bulan_lalu = date('m', strtotime('-1 month'));
        $tahun_lalu = date('Y', strtotime('-1 month'));

        $revBookingNow = $db->table('bookings')->selectSum('total_price')->where('MONTH(booking_date)', $bulan_ini)->where('YEAR(booking_date)', $tahun_ini)->whereIn('status', ['confirmed', 'completed'])->get()->getRow()->total_price ?? 0;
        $revOrderNow = $db->table('orders')->selectSum('total_price')->where('MONTH(created_at)', $bulan_ini)->where('YEAR(created_at)', $tahun_ini)->whereIn('status', ['paid', 'completed', 'served'])->get()->getRow()->total_price ?? 0;
        $totalRevenue = $revBookingNow + $revOrderNow;

        $revBookingLast = $db->table('bookings')->selectSum('total_price')->where('MONTH(booking_date)', $bulan_lalu)->where('YEAR(booking_date)', $tahun_lalu)->whereIn('status', ['confirmed', 'completed'])->get()->getRow()->total_price ?? 0;
        $revOrderLast = $db->table('orders')->selectSum('total_price')->where('MONTH(created_at)', $bulan_lalu)->where('YEAR(created_at)', $tahun_lalu)->whereIn('status', ['paid', 'completed', 'served'])->get()->getRow()->total_price ?? 0;
        $totalRevenueLast = $revBookingLast + $revOrderLast;

        $totalUsers = $db->table('users')->where('role', 'user')->countAllResults();
        $newUsersNow = $db->table('users')->where('role', 'user')->where('MONTH(created_at)', $bulan_ini)->where('YEAR(created_at)', $tahun_ini)->countAllResults();
        $newUsersLast = $db->table('users')->where('role', 'user')->where('MONTH(created_at)', $bulan_lalu)->where('YEAR(created_at)', $tahun_lalu)->countAllResults();

        $soldNow = $db->table('orders')->where('MONTH(created_at)', $bulan_ini)->where('YEAR(created_at)', $tahun_ini)->whereIn('status', ['paid', 'completed', 'served'])->countAllResults();
        $soldLast = $db->table('orders')->where('MONTH(created_at)', $bulan_lalu)->where('YEAR(created_at)', $tahun_lalu)->whereIn('status', ['paid', 'completed', 'served'])->countAllResults();

        $currentTime = date('Y-m-d H:i:s');
        $sql = "SELECT COUNT(id) as active_count FROM bookings WHERE status = 'confirmed' AND CONCAT(booking_date, ' ', start_time) <= '{$currentTime}' AND end_time > '{$currentTime}';";
        $activeSessions = $db->query($sql)->getRow()->active_count ?? 0;

        $chartData = [];
        for ($i = 1; $i <= 12; $i++) {
            $b = $db->table('bookings')->selectSum('total_price')->where('YEAR(booking_date)', $tahun_ini)->where('MONTH(booking_date)', $i)->whereIn('status', ['confirmed', 'completed'])->get()->getRow()->total_price ?? 0;
            $o = $db->table('orders')->selectSum('total_price')->where('YEAR(created_at)', $tahun_ini)->where('MONTH(created_at)', $i)->whereIn('status', ['paid', 'completed', 'served'])->get()->getRow()->total_price ?? 0;
            $chartData[] = (int)($b + $o);
        }

        $latestBookings = $db->table('bookings')->select('bookings.id, users.username as name, users.email, booking_code as code, total_price, bookings.status, bookings.created_at as date, "booking" as type')->join('users', 'users.id = bookings.user_id')->orderBy('bookings.created_at', 'DESC')->limit(5)->get()->getResultArray();
        $latestOrders = $db->table('orders')->select('orders.id, users.username as name, users.email, order_code as code, total_price, orders.status, orders.created_at as date, "order" as type')->join('users', 'users.id = orders.user_id')->orderBy('orders.created_at', 'DESC')->limit(5)->get()->getResultArray();

        $transactions = array_merge($latestBookings, $latestOrders);
        usort($transactions, function($a, $b) { return strtotime($b['date']) - strtotime($a['date']); });
        $transactions = array_slice($transactions, 0, 6); 

        $data = [
            'title'           => 'Dashboard Admin',
            'total_revenue'   => $totalRevenue,
            'total_users'     => $totalUsers, 
            'new_users'       => $newUsersNow, 
            'products_sold'   => $soldNow, 
            'active_sessions' => $activeSessions,
            'perc_revenue'    => $this->hitung_persentase($totalRevenue, $totalRevenueLast),
            'perc_users'      => $this->hitung_persentase($newUsersNow, $newUsersLast),
            'perc_sold'       => $this->hitung_persentase($soldNow, $soldLast),
            'chart_data'      => json_encode($chartData),
            'transactions'    => $transactions
        ];

        return view('backend/admin/dashboard/index', $data);
    }

    private function hitung_persentase($current, $previous) {
        if ($previous == 0) $val = ($current > 0) ? 100 : 0;
        else $val = (($current - $previous) / $previous) * 100;
        $val = round($val, 1);
        return ['value' => ($val > 0 ? '+' : '') . $val, 'is_positive' => ($val >= 0)];
    }

    // =========================================================================
    // 3. PRODUCT MANAGEMENT 
    // =========================================================================
    public function products() {
        if (session()->get('role') != 'admin') return redirect()->to('/login');
        $productModel = new ProductModel();
        $data['products'] = $productModel->findAll();
        return view('backend/products/index', $data); 
    }

    public function product_create() {
        if (session()->get('role') != 'admin') return redirect()->to('/login');
        return view('backend/products/create');
    }

    public function product_store() {
        if (session()->get('role') != 'admin') return redirect()->to('/login');
        $productModel = new ProductModel();

        if (!$this->validate([
            'name'  => 'required', 'price' => 'required|numeric', 'stock' => 'required|numeric',
            'image' => ['rules' => 'is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png]']
        ])) { return redirect()->back()->withInput()->with('errors', $this->validator->getErrors()); }

        $fileGambar = $this->request->getFile('image');
        $namaFileGambar = ($fileGambar->getError() == 4) ? 'default.png' : $fileGambar->getRandomName();
        if ($namaFileGambar != 'default.png') {
            if(!$fileGambar->move('uploads', $namaFileGambar)) {
                 session()->setFlashdata('error', 'Gagal menyimpan gambar.'); return redirect()->back()->withInput();
            }
        }

        $productModel->save([
            'name' => $this->request->getPost('name'), 'category' => $this->request->getPost('category'),
            'brand' => $this->request->getPost('brand'), 'price' => $this->request->getPost('price'),
            'stock' => $this->request->getPost('stock'), 'description' => $this->request->getPost('description'),
            'image' => $namaFileGambar,
        ]);
        session()->setFlashdata('success', 'Produk berhasil ditambahkan.');
        return redirect()->to('/product');
    }

    public function product_update($id) {
        if (session()->get('role') != 'admin') return redirect()->to('/login');
        $productModel = new ProductModel();
        
        if (!$this->validate([
            'name'  => 'required', 'price' => 'required|numeric', 'stock' => 'required|numeric',
            'image' => ['rules' => 'mime_in[image,image/jpg,image/jpeg,image/png]|max_size[image,2048]']
        ])) { return redirect()->back()->withInput()->with('errors', $this->validator->getErrors()); }

        $fileGambar = $this->request->getFile('image');
        $namaFileLama = $this->request->getPost('image_lama'); 

        if ($fileGambar->getError() == 4) {
            $namaFileGambar = $namaFileLama;
        } else {
            $namaFileGambar = $fileGambar->getRandomName();
            if(!$fileGambar->move('uploads', $namaFileGambar)) {
                session()->setFlashdata('error', 'Gagal menyimpan gambar baru.'); return redirect()->back()->withInput();
            }
            if ($namaFileLama != 'default.png' && file_exists('uploads/' . $namaFileLama)) { unlink('uploads/' . $namaFileLama); }
        }

        $productModel->update($id, [
            'name' => $this->request->getPost('name'), 'category' => $this->request->getPost('category'),
            'brand' => $this->request->getPost('brand'), 'price' => $this->request->getPost('price'),
            'stock' => $this->request->getPost('stock'), 'description' => $this->request->getPost('description'),
            'image' => $namaFileGambar, 
        ]);
        session()->setFlashdata('success', 'Produk berhasil diupdate.');
        return redirect()->to('/product');
    }

    public function product_delete($id) {
        if (session()->get('role') != 'admin') return redirect()->to('/login');
        $productModel = new ProductModel();
        $product = $productModel->find($id);
        if ($product['image'] && $product['image'] != 'default.png' && file_exists('uploads/' . $product['image'])) { unlink('uploads/' . $product['image']); }
        $productModel->delete($id);
        session()->setFlashdata('success', 'Produk berhasil dihapus.');
        return redirect()->to('/product');
    }

    // =========================================================================
    // 4. FITUR PENGELOLAAN AKUN & ACC
    // =========================================================================
    public function acc_account_list()
    {
        if (session()->get('role') != 'admin') return redirect()->to('/login');
        
        $db = \Config\Database::connect();
        
        // QUERY BARU: Menarik total transaksi, tgl terakhir, dan MURNI HANYA ROLE = 'user'
        $sql = "SELECT u.*, 
                (SELECT COUNT(id) FROM bookings WHERE user_id = u.id) as total_bookings,
                (SELECT COUNT(id) FROM orders WHERE user_id = u.id) as total_orders,
                GREATEST(
                    COALESCE((SELECT MAX(created_at) FROM bookings WHERE user_id = u.id), '2000-01-01 00:00:00'),
                    COALESCE((SELECT MAX(created_at) FROM orders WHERE user_id = u.id), '2000-01-01 00:00:00')
                ) AS last_transaction
                FROM users u
                WHERE u.role = 'user' 
                ORDER BY u.created_at DESC";
                
        $users = $db->query($sql)->getResultArray();

        $data = [
            'title' => 'Pengelolaan Akun',
            'users' => $users
        ];
        
        return view('backend/admin/acc_account/index', $data); 
    }

    public function verify_account($id, $status)
    {
        if (session()->get('role') != 'admin') return redirect()->to('/login');
        
        $userModel = new UserModel();
        $userModel->update($id, ['status' => $status]);

        $pesan = $status == 'active' ? 'Akun telah DITERIMA dan diaktifkan.' : 'Akun telah DITOLAK.';
        session()->setFlashdata('success', $pesan);
        
        return redirect()->to('/admin/acc-account');
    }

    public function delete_user($id)
    {
        if (session()->get('role') != 'admin') return redirect()->to('/login');
        
        $userModel = new UserModel();
        $userModel->delete($id);
        
        session()->setFlashdata('success', 'Akun berhasil dihapus permanen.');
        return redirect()->to('/admin/acc-account');
    }

    // =========================================================================
    // 5. FITUR AUTO-DELETE AKUN TIDAK AKTIF (1 BULAN)
    // =========================================================================
    private function _cleanupInactiveAccounts()
    {
        $db = \Config\Database::connect();
        $oneMonthAgo = date('Y-m-d H:i:s', strtotime('-30 days'));

        $sql = "DELETE FROM users 
                WHERE role = 'user' 
                AND created_at < ?
                AND id NOT IN (SELECT DISTINCT user_id FROM bookings WHERE created_at >= ?)
                AND id NOT IN (SELECT DISTINCT user_id FROM orders WHERE created_at >= ?)";

        $db->query($sql, [$oneMonthAgo, $oneMonthAgo, $oneMonthAgo]);
    }
}