<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\BookingModel; // Pastikan Model ini ada
use App\Models\OrderModel;   // Pastikan Model ini ada

class ApiHistory extends ResourceController
{
    protected $format = 'json';

    public function index($user_id = null)
    {
        if (!$user_id) return $this->fail('User ID tidak ditemukan');

        $db = \Config\Database::connect();

        // 1. Ambil History Booking PS
        // Kita join dengan tabel products/users jika perlu info tambahan, tapi query simple ini cukup
        $builderBooking = $db->table('bookings');
        $builderBooking->where('user_id', $user_id);
        $builderBooking->orderBy('created_at', 'DESC');
        $bookings = $builderBooking->get()->getResultArray();

        // 2. Ambil History Pesanan Makanan
        $builderOrder = $db->table('orders');
        $builderOrder->where('user_id', $user_id);
        $builderOrder->orderBy('created_at', 'DESC');
        $orders = $builderOrder->get()->getResultArray();

        return $this->respond([
            'status' => 200,
            'data' => [
                'bookings' => $bookings,
                'orders'   => $orders
            ]
        ]);
    }
}