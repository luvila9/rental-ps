<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ProductModel;

class Product extends BaseController
{
    protected $productModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
    }

    // READ
    public function index()
    {
        if (!in_array(session()->get('role'), ['admin', 'mitra'])) return redirect()->to('/login');

        // Jika Mitra, filter produk berdasarkan ID Kemitraannya
        if (session()->get('role') == 'mitra') {
            $data['products'] = $this->productModel->where('partnership_id', session()->get('partnership_id'))->findAll();
        } else {
            $data['products'] = $this->productModel->findAll();
        }

        return view('backend/products/index', $data);
    }

    // CREATE (Dengan Upload Gambar)
    public function store()
    {
        if (!in_array(session()->get('role'), ['admin', 'mitra'])) return redirect()->to('/login');

        // 1. Ambil file gambar dari form
        $fileGambar = $this->request->getFile('image');
        
        // 2. Cek apakah ada file yang diupload
        if ($fileGambar && $fileGambar->isValid() && ! $fileGambar->hasMoved()) {
            // Generate nama file random agar tidak bentrok
            $namaGambar = $fileGambar->getRandomName();
            // Pindahkan file ke folder public/uploads
            $fileGambar->move('uploads', $namaGambar);
        } else {
            // Jika tidak upload, pakai default (opsional) atau kosongkan
            $namaGambar = 'default.png'; 
        }

        // 3. Simpan ke Database
        $this->productModel->save([
            'partnership_id'=> (session()->get('role') == 'mitra') ? session()->get('partnership_id') : null, // <-- TAMBAHKAN BARIS INI
            'name'        => $this->request->getPost('name'),
            'category'    => $this->request->getPost('category'),
            'brand'       => $this->request->getPost('brand'),
            'price'       => $this->request->getPost('price'),
            'stock'       => $this->request->getPost('stock') ?? 0,
            'description' => $this->request->getPost('description'),
            'image'       => $namaGambar
        ]);

        return redirect()->to('/product')->with('success', 'Produk berhasil ditambahkan');
    }

    // UPDATE (Dengan Logika Ganti Gambar)
    public function update($id)
    {
        if (!in_array(session()->get('role'), ['admin', 'mitra'])) return redirect()->to('/login');

        // 1. Ambil file gambar baru
        $fileGambar = $this->request->getFile('image');
        
        // 2. Ambil nama gambar lama dari input hidden (di view: name="image_lama")
        $namaGambarLama = $this->request->getPost('image_lama');

        // 3. Cek apakah user upload gambar baru?
        if ($fileGambar && $fileGambar->isValid() && ! $fileGambar->hasMoved()) {
            // Generate nama baru
            $namaGambar = $fileGambar->getRandomName();
            // Pindahkan file
            $fileGambar->move('uploads', $namaGambar);
            
            // (Opsional) Hapus file lama jika bukan default
            if ($namaGambarLama != 'default.png' && file_exists('uploads/' . $namaGambarLama)) {
                unlink('uploads/' . $namaGambarLama);
            }
        } else {
            // Jika tidak upload baru, pakai nama lama
            $namaGambar = $namaGambarLama;
        }

        // 4. Update Database
        $this->productModel->update($id, [
            'name'        => $this->request->getPost('name'),
            'category'    => $this->request->getPost('category'),
            'brand'       => $this->request->getPost('brand'),
            'price'       => $this->request->getPost('price'),
            'stock'       => $this->request->getPost('stock'),
            'description' => $this->request->getPost('description'),
            'image'       => $namaGambar // Update nama gambar
        ]);

        return redirect()->to('/product')->with('success', 'Produk berhasil diupdate');
    }

    public function delete($id)
    {
        if (!in_array(session()->get('role'), ['admin', 'mitra'])) return redirect()->to('/login');

        // Cari data berdasarkan ID
        $product = $this->productModel->find($id);

        // Hapus file fisik jika ada dan bukan default
        if ($product['image'] != 'default.png' && file_exists('uploads/' . $product['image'])) {
            unlink('uploads/' . $product['image']);
        }

        $this->productModel->delete($id);
        return redirect()->to('/product')->with('success', 'Produk berhasil dihapus');
    }
}