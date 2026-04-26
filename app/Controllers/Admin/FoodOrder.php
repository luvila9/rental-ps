<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class FoodOrder extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function index()
    {
        if (!in_array(session()->get('role'), ['admin', 'mitra'])) return redirect()->to('/login');

        $builder = $this->db->table('orders');
        $builder->select('orders.*, users.username as name'); 
        $builder->join('users', 'users.id = orders.user_id', 'left');
        
        if (session()->get('role') == 'mitra') {
            // 1. Ambil ID Akun yang sedang login
            $userId = session()->get('id_user') ?? session()->get('id');
            
            // 2. Ambil data user dari DB
            $userDb = $this->db->table('users')->where('id', $userId)->get()->getRowArray();
            $partnershipId = $userDb['partnership_id'] ?? null;
            
            // 3. Cari nama cabangnya
            $lokasiMitra = 'UNKNOWN';
            if ($partnershipId) {
                $mitra = $this->db->table('partnerships')->where('id', $partnershipId)->get()->getRowArray();
                $lokasiMitra = $mitra['name'] ?? 'UNKNOWN';
            }
            
            // 4. Filter pesanan makanan hanya untuk cabang tersebut
            $builder->like('orders.pc_number', $lokasiMitra);
        }

        $builder->orderBy('orders.created_at', 'DESC');
        $orders = $builder->get()->getResultArray();

        foreach ($orders as &$order) {
            $itemBuilder = $this->db->table('order_items');
            $itemBuilder->select('product_name, quantity as qty, price, note, variant, topping'); 
            $itemBuilder->where('order_id', $order['id']);
            $items = $itemBuilder->get()->getResultArray();
            
            $order['order_items'] = $items;
            $order['notes'] = null; 
            
            $summary = [];
            foreach($items as $item){
                $summary[] = $item['qty'] . 'x ' . $item['product_name'];
            }
            $order['items_summary'] = implode(', ', $summary);
        }

        $data['title'] = 'Daftar Pesanan F&B';
        $data['orders'] = $orders; 

        return view('backend/admin/food_order/index', $data); 
    }

    public function status($id, $status)
    {
        if (!in_array(session()->get('role'), ['admin', 'mitra'])) return redirect()->to('/login');
        
        $allowedStatus = ['pending', 'cooking', 'served', 'completed', 'cancelled'];
        if (!in_array($status, $allowedStatus)) return redirect()->back()->with('error', 'Status tidak valid!');
        
        $this->db->table('orders')->where('id', $id)->update(['status' => $status]);
        
        $msg = 'Status pesanan berhasil diperbarui.';
        if($status == 'cooking') $msg = 'Pesanan masuk ke dapur (Diproses).';
        if($status == 'served') $msg = 'Pesanan selesai dan diantar.';

        return redirect()->back()->with('success', $msg);
    }

    public function delete($id)
    {
        if (!in_array(session()->get('role'), ['admin', 'mitra'])) return redirect()->to('/login');
        
        $this->db->table('order_items')->where('order_id', $id)->delete();
        $this->db->table('orders')->where('id', $id)->delete();
        
        return redirect()->back()->with('success', 'Data pesanan berhasil dihapus.');
    }
}