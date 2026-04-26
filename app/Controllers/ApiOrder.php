<?php

namespace App\Controllers;

use App\Models\OrderModel;
use App\Models\ProductModel;
use CodeIgniter\API\ResponseTrait;

class ApiOrder extends BaseController
{
    use ResponseTrait;

    public function create()
    {
        $json = $this->request->getJSON();
        
        if (!$json) return $this->fail('Data JSON tidak ditemukan', 400);

        // Generate Kode
        $orderCode = 'ORD-' . strtoupper(substr(uniqid(), -4));
        
        // Data yang akan masuk ke tabel 'orders'
        // Pastikan nama key di sini SAMA dengan nama kolom di Database
        $dataOrder = [
            'user_id'      => $json->user_id,
            'order_code'   => $orderCode,
            'product_name' => $json->product_name,
            'quantity'     => $json->quantity,
            'price'        => $json->price,
            'table_number' => $json->table_number ?? '-',
            'pc_number'    => $json->table_number ?? '-', 
            'note'         => $json->note ?? '-',
            'total_price'  => ($json->price * $json->quantity),
            
            // TAMBAHKAN INI:
            'payment_method' => $json->payment_method ?? 'Kasir', 
            
            'status'       => 'pending'
        ];

        $orderModel = new OrderModel();
        
        try {
            if ($orderModel->insert($dataOrder)) {
                // Kurangi Stok (Opsional)
                if(isset($json->product_id)){
                    $prodModel = new ProductModel();
                    $produk = $prodModel->find($json->product_id);
                    if($produk) {
                        $newStock = $produk['stock'] - $json->quantity;
                        $prodModel->update($json->product_id, ['stock' => ($newStock < 0 ? 0 : $newStock)]);
                    }
                }
                return $this->respondCreated(['status' => 201, 'message' => 'Order Berhasil', 'code' => $orderCode]);
            } else {
                return $this->fail($orderModel->errors());
            }
        } catch (\Exception $e) {
            return $this->fail('Database Error: ' . $e->getMessage());
        }
    }
}