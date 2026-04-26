<?php

namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\OrderModel;
use CodeIgniter\API\ResponseTrait;

class ApiAdmin extends BaseController
{
    use ResponseTrait;

    // 1. AMBIL SEMUA DATA (BOOKING & ORDER)
    public function getAllTransactions()
    {
        $bookingModel = new BookingModel();
        $orderModel = new OrderModel();

        // Ambil data terbaru (descending)
        $bookings = $bookingModel->orderBy('id', 'DESC')->findAll();
        $orders   = $orderModel->orderBy('id', 'DESC')->findAll();

        // Kita gabungkan atau kirim terpisah, disini saya kirim terpisah biar rapi
        return response()->setJSON([
            'status' => 200,
            'data' => [
                'bookings' => $bookings, // Data Rental PS
                'orders'   => $orders    // Data Makanan
            ]
        ]);
    }

    // 2. UPDATE STATUS BOOKING (RENTAL PS)
    public function updateBookingStatus($id)
    {
        $json = $this->request->getJSON();
        $status = $json->status; // 'confirmed', 'completed', 'cancelled'

        $model = new BookingModel();
        if ($model->update($id, ['status' => $status])) {
            return response()->setJSON(['status' => 200, 'message' => 'Status Booking Diupdate']);
        }
        return response()->setJSON(['status' => 400, 'message' => 'Gagal Update']);
    }

    // 3. UPDATE STATUS ORDER (MAKANAN)
    public function updateOrderStatus($id)
    {
        $json = $this->request->getJSON();
        $status = $json->status; 

        $model = new OrderModel();
        if ($model->update($id, ['status' => $status])) {
            return response()->setJSON(['status' => 200, 'message' => 'Status Order Diupdate']);
        }
        return response()->setJSON(['status' => 400, 'message' => 'Gagal Update']);
    }

    // 4. AMBIL ITEM DETAIL PESANAN (UNTUK POPUP ADMIN)
    public function getOrderItems($orderId = null)
    {
        $db = \Config\Database::connect();
        
        // Ambil data dari tabel order_items
        $items = $db->table('order_items')
                    ->where('order_id', $orderId)
                    ->get()
                    ->getResultArray();

        if ($items) {
            return response()->setJSON(['status' => 200, 'data' => $items]);
        } else {
            return response()->setJSON(['status' => 404, 'data' => []]);
        }
    }
}