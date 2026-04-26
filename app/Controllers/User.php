<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\BookingModel;
use App\Models\ProductModel;
use App\Models\OrderModel;
use App\Models\UserModel;

class User extends BaseController
{
    public function __construct()
    {
        helper(['form', 'url', 'session']);
    }

    public function setLocation()
    {
        session()->set('active_location', $this->request->getPost('location_id'));
        return redirect()->back()->with('success', 'Lokasi bermain berhasil diubah!');
    }

    public function index()
    {
        if (!session()->get('isLoggedIn')) return redirect()->to('/login');
        if (session()->get('role') != 'user') return redirect()->to('/dashboard_admin');

        $userId = session()->get('id_user') ?? session()->get('id');
        $userModel    = new UserModel();
        $bookingModel = new BookingModel();
        $productModel = new ProductModel();
        $orderModel   = new OrderModel();

        $checkStatus = $userModel->find($userId);
        if ($checkStatus && isset($checkStatus['status']) && $checkStatus['status'] == 'pending') {
            session()->destroy();
            return redirect()->to('/login')->with('error', 'Akun Anda sedang menunggu persetujuan Admin.');
        }

        $currentUser = $userModel->find($userId);
        $db = \Config\Database::connect();

        // --- FILTER LOKASI & PRODUK MARKETPLACE ---
        $activeLocation = session()->get('active_location') ?? 'pusat';
        $data['active_location'] = $activeLocation;
        $data['branches'] = $db->table('partnerships')->where('status', 'approved')->get()->getResultArray();

        $lokasiMitraName = '';

        if ($activeLocation == 'pusat') {
            $data['location_name'] = 'WARDA Pusat';
            $data['products'] = $productModel->where('partnership_id', null)->findAll();
        } else {
            $mitra = $db->table('partnerships')->where('id', $activeLocation)->get()->getRowArray();
            $lokasiMitraName = $mitra['name'] ?? '';
            $data['location_name'] = 'WARDA - ' . ($lokasiMitraName ?: 'Cabang');
            $data['products'] = $productModel->where('partnership_id', $activeLocation)->findAll();
        }

        $data['title'] = 'Dashboard User';
        $data['user']  = $currentUser; 

        // --- AMBIL RIWAYAT LALU FILTER ---
        $allBookings = $bookingModel->where('user_id', $userId)->orderBy('created_at', 'DESC')->findAll();
        $allOrders   = $orderModel->where('user_id', $userId)->orderBy('created_at', 'DESC')->findAll();

        if (empty($allBookings)) {
            $db->query("UPDATE bookings SET user_id = ? WHERE user_id = 0 OR user_id IS NULL", [$userId]);
            $allBookings = $bookingModel->where('user_id', $userId)->orderBy('created_at', 'DESC')->findAll();
        }

        $filteredBookings = [];
        $filteredOrders   = [];
        $mitraNames = array_column($data['branches'], 'name');

        if ($activeLocation == 'pusat') {
            foreach ($allBookings as $b) {
                $isMitra = false;
                foreach ($mitraNames as $mName) {
                    if (stripos($b['pc_number'] ?? '', $mName) !== false) {
                        $isMitra = true; break;
                    }
                }
                if (!$isMitra) $filteredBookings[] = $b;
            }
            foreach ($allOrders as $o) {
                $isMitra = false;
                foreach ($mitraNames as $mName) {
                    if (stripos($o['pc_number'] ?? '', $mName) !== false) {
                        $isMitra = true; break;
                    }
                }
                if (!$isMitra) $filteredOrders[] = $o;
            }
        } else {
            foreach ($allBookings as $b) {
                if (stripos($b['pc_number'] ?? '', $lokasiMitraName) !== false) {
                    $filteredBookings[] = $b;
                }
            }
            foreach ($allOrders as $o) {
                if (stripos($o['pc_number'] ?? '', $lokasiMitraName) !== false) {
                    $filteredOrders[] = $o;
                }
            }
        }

        $data['bookings']      = $filteredBookings;
        $data['order_history'] = $filteredOrders;

        // --- DATA TURNAMEN ---
        $data['available_tournaments'] = $db->table('tournaments t')
            ->select('t.*, p.name as cabang_name')
            ->join('partnerships p', 'p.id = t.partnership_id', 'left')
            ->where('t.is_active', 1)
            ->orderBy('t.event_date', 'ASC')
            ->get()->getResultArray();

        $data['my_tournaments'] = $db->table('tournament_participants tp')
            ->select('tp.*, t.title, t.game_title, t.event_date')
            ->join('tournaments t', 't.id = tp.tournament_id')
            ->where('tp.user_id', $userId)
            ->orderBy('tp.created_at', 'DESC')
            ->get()->getResultArray();
            
        // =======================================================
        // FITUR BARU: AUTO-DETEKSI MEJA AKTIF (DIPERBAIKI)
        // =======================================================
        $today = date('Y-m-d');
        $active_table = null;
        
        // HANYA mencari meja aktif dari $filteredBookings (Sesuai Cabang yang Dilihat saja)
        foreach ($filteredBookings as $b) {
            if ($b['status'] === 'confirmed' && $b['booking_date'] === $today) {
                $rawPc = $b['pc_number'] ?? '';
                if (stripos($rawPc, 'Menunggu') === false && stripos($rawPc, 'Auto') === false && $rawPc !== 'N/A') {
                    $active_table = $rawPc;
                    break;
                }
            }
        }
            
        $data['active_table'] = $active_table;

        return view('modules/dashboard-user/index', $data); 
    }

    public function process_order()
    {
        if (!session()->get('isLoggedIn')) {
            return $this->response->setStatusCode(401)->setJSON(['status' => 'error', 'message' => 'Sesi habis, silakan login kembali.', 'csrfHash' => csrf_hash()]);
        }

        $userId = session()->get('id_user') ?? session()->get('id');
        $json = $this->request->getJSON();
        
        if (!$json) {
            return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'message' => 'Data pesanan tidak valid.', 'csrfHash' => csrf_hash()]);
        }

        $cartItems     = $json->cart_items ?? [];
        $totalPrice    = $json->total_price ?? 0;
        $paymentMethod = $json->payment_method ?? 'Transfer';
        $pcNumber      = $json->pc_number ?? null;

        // --- CEK PENEMPELAN NAMA CABANG AGAR TIDAK DOUBLE ---
        $activeLocation = session()->get('active_location') ?? 'pusat';
        if ($activeLocation != 'pusat') {
            $db = \Config\Database::connect();
            $mitra = $db->table('partnerships')->where('id', $activeLocation)->get()->getRowArray();
            if ($mitra && !empty($pcNumber)) {
                // Cek apakah nama cabang belum tertempel di $pcNumber
                if (stripos($pcNumber, $mitra['name']) === false) {
                    $pcNumber = $mitra['name'] . ' - ' . $pcNumber; 
                }
            }
        }

        if (empty($cartItems)) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Keranjang kosong.', 'csrfHash' => csrf_hash()]);
        }

        $orderModel   = new OrderModel();
        $productModel = new ProductModel();
        
        $db = \Config\Database::connect();
        $db->transStart(); 

        try {
            foreach ($cartItems as $item) {
                if (isset($item->id)) {
                    $product = $productModel->find($item->id);
                    if ($product && $product['stock'] < $item->qty) {
                        throw new \Exception("Stok '" . $product['name'] . "' tidak mencukupi.");
                    }
                }
            }

            $dataOrder = [
                'user_id'        => $userId,
                'order_code'     => 'ORD-' . strtoupper(substr(md5(time() . uniqid()), 0, 6)),
                'pc_number'      => $pcNumber,
                'total_price'    => $totalPrice,
                'payment_method' => $paymentMethod,
                'status'         => ($paymentMethod == 'QRIS') ? 'paid' : 'pending',
                'created_at'     => date('Y-m-d H:i:s')
            ];

            $orderModel->insert($dataOrder);
            $newOrderId = $orderModel->getInsertID();
            $orderItemsData = [];
            
            foreach ($cartItems as $item) {
                $toppingString = !empty($item->topping) ? (is_array($item->topping) ? implode(', ', $item->topping) : $item->topping) : null;
                $orderItemsData[] = [
                    'order_id'     => $newOrderId,
                    'product_name' => $item->name,   
                    'quantity'     => $item->qty,    
                    'price'        => $item->price,  
                    'note'         => $item->note ?? '',
                    'variant'      => $item->variant ?? null, 
                    'topping'      => $toppingString 
                ];

                if (isset($item->id)) {
                    $db->query("UPDATE products SET stock = stock - ? WHERE id = ?", [$item->qty, $item->id]);
                }
            }

            if (!empty($orderItemsData)) {
                $db->table('order_items')->insertBatch($orderItemsData);
            }

            $db->transComplete(); 
            if ($db->transStatus() === FALSE) throw new \Exception("Gagal menyimpan data.");

            return $this->response->setJSON(['status' => 'success', 'message' => 'Pesanan berhasil dibuat!', 'csrfHash' => csrf_hash()]);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON(['status' => 'error', 'message' => $e->getMessage(), 'csrfHash' => csrf_hash()]);
        }
    }
}