<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderItemModel extends Model
{
    protected $table            = 'order_items';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    
    // Sesuai tabel order_items di database Anda
    protected $allowedFields    = [
        'order_id', 
        'product_name', 
        'variant', 
        'topping', 
        'quantity', 
        'price', 
        'note'
    ];
    
    protected $useTimestamps = false;
}