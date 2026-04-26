<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table            = 'orders';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true; 
    
    protected $allowedFields    = [
        'user_id', 
        'order_code',
        'product_name', // WAJIB ADA
        'quantity',     // WAJIB ADA
        'price',        // WAJIB ADA
        'table_number', // WAJIB ADA
        'pc_number',    // Cadangan
        'note',         // WAJIB ADA
        'total_price', 
        'payment_method', 
        'status', 
    ];
}