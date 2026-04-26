<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table            = 'products';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    
    // Pastikan 'image' ada di sini
    protected $allowedFields    = [
        'partnership_id',
        'name', 
        'category', 
        'price', 
        'stock', 
        'brand', 
        'image', // << PENTING: Kolom untuk menyimpan nama file gambar
        'description',
        'created_at',
        'updated_at'
    ];

    protected $useTimestamps = true;
}