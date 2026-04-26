<?php

namespace App\Controllers;

use App\Models\ProductModel;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\RESTful\ResourceController;

class ApiProduk extends ResourceController
{
    use ResponseTrait;
    
    // Kita set modelName agar bisa langsung pakai $this->model
    protected $modelName = 'App\Models\ProductModel';
    protected $format    = 'json';

    // 1. AMBIL SEMUA DATA (GET)
    public function index()
    {
        $data = $this->model->findAll();
        
        // Cek jika data kosong
        if (!$data) {
            return $this->respond([
                'status'  => 404,
                'message' => 'Belum ada data produk',
                'data'    => []
            ]);
        }

        return $this->respond([
            'status' => 200,
            'data'   => $data
        ]);
    }

    // 2. TAMBAH DATA (POST) - Support Upload Gambar
    public function create()
    {
        // A. Coba ambil dari Form Data (Untuk Upload Gambar)
        $name = $this->request->getPost('name');

        // B. Jika Form Data kosong, coba ambil dari JSON Raw Body (Fallback)
        if (!$name) {
            $json = $this->request->getJSON();
            if ($json) {
                // Logika Simpan via JSON (Tanpa Gambar / Default)
                $data = [
                    'name'        => $json->name,
                    'category'    => $json->category,
                    'price'       => (int) $json->price,
                    'stock'       => (int) $json->stock,
                    'brand'       => $json->brand,
                    'description' => $json->description,
                    'image'       => 'default.jpg'
                ];
                
                if ($this->model->insert($data)) {
                    return $this->respondCreated(['status' => 201, 'message' => 'Produk berhasil ditambahkan (JSON)']);
                }
                return $this->fail('Gagal menyimpan data JSON');
            }
            return $this->fail('Data tidak ditemukan (Harap gunakan Form-Data atau JSON)', 400);
        }

        // C. Logika Simpan via Form Data (Dengan Upload Gambar)
        $data = [
            'name'        => $this->request->getPost('name'),
            'category'    => $this->request->getPost('category'),
            'price'       => (int) $this->request->getPost('price'),
            'stock'       => (int) $this->request->getPost('stock'),
            'brand'       => $this->request->getPost('brand'),
            'description' => $this->request->getPost('description'),
        ];

        // Handle File Upload
        $file = $this->request->getFile('image'); // Key dari Flutter harus 'image'
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName(); // Generate nama unik
            
            // Pastikan folder uploads ada
            if (!is_dir('uploads')) {
                mkdir('uploads', 0777, true);
            }
            
            $file->move('uploads', $newName);  // Pindah ke folder public/uploads
            $data['image'] = $newName;
        } else {
            $data['image'] = 'default.jpg';
        }

        if ($this->model->insert($data)) {
            return $this->respondCreated(['status' => 201, 'message' => 'Produk berhasil ditambahkan (Multipart)']);
        } else {
            return $this->fail('Gagal menyimpan data Multipart');
        }
    }

    // 3. UPDATE DATA (POST/PUT) - Support Update Gambar
    public function update($id = null)
    {
        // Cek data lama
        $produkLama = $this->model->find($id);
        if (!$produkLama) return $this->failNotFound('Produk tidak ditemukan');

        // A. Coba ambil dari Form Data (Prioritas untuk Upload)
        // Kita gunakan getPost() karena metode update gambar biasanya via POST di CI4
        $name = $this->request->getPost('name');

        if ($name) {
            // --- LOGIKA FORM DATA ---
            $data = [
                'name'        => $this->request->getPost('name'),
                'category'    => $this->request->getPost('category'),
                'price'       => (int) $this->request->getPost('price'),
                'stock'       => (int) $this->request->getPost('stock'),
                'brand'       => $this->request->getPost('brand'),
                'description' => $this->request->getPost('description'),
            ];

            // Cek Upload Gambar Baru
            $file = $this->request->getFile('image');
            if ($file && $file->isValid() && !$file->hasMoved()) {
                // Hapus gambar lama jika bukan default (Opsional)
                // if ($produkLama['image'] != 'default.jpg' && file_exists('uploads/' . $produkLama['image'])) {
                //    unlink('uploads/' . $produkLama['image']);
                // }

                $newName = $file->getRandomName();
                
                if (!is_dir('uploads')) {
                    mkdir('uploads', 0777, true);
                }

                $file->move('uploads', $newName);
                $data['image'] = $newName;
            }
        } else {
            // --- LOGIKA JSON (Fallback) ---
            $json = $this->request->getJSON();
            if (!$json) return $this->fail('Data kosong', 400);

            $data = [
                'name'        => $json->name,
                'category'    => $json->category,
                'price'       => (int) $json->price,
                'stock'       => (int) $json->stock,
                'brand'       => $json->brand,
                'description' => $json->description,
            ];
            // JSON tidak bisa handle file, jadi image tidak diubah
        }

        // Hapus field kosong/null dari array $data agar tidak menimpa data lama dengan kosong
        $data = array_filter($data, function($value) { return !is_null($value) && $value !== ''; });

        if ($this->model->update($id, $data)) {
            return $this->respond(['status' => 200, 'message' => 'Berhasil Update']);
        } else {
            return $this->fail('Gagal Update');
        }
    }

    // 4. DELETE DATA (DELETE/GET)
    public function delete($id = null)
    {
        $data = $this->model->find($id);
        
        if ($data) {
            // Hapus gambar dari folder jika perlu
            // if ($data['image'] != 'default.jpg' && file_exists('uploads/' . $data['image'])) {
            //    unlink('uploads/' . $data['image']);
            // }

            $this->model->delete($id);
            return $this->respondDeleted(['status' => 200, 'message' => 'Berhasil Hapus']);
        } else {
            return $this->failNotFound('Data tidak ditemukan');
        }
    }
}