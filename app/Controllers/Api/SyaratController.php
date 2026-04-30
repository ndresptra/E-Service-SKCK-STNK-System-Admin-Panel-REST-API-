<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;

class SyaratController extends ResourceController
{
    protected $modelName = 'App\Models\SyaratModel'; // Menggunakan SyaratModel
    protected $format = 'json';

    /**
     * Menampilkan syarat berdasarkan kategori (STNK atau SKCK).
     * Contoh endpoint: /api/syarat?kategori=stnk
     */
    public function index()
    {
        // Ambil parameter kategori dari query string
        $kategori = $this->request->getGet('kategori');

        // Validasi parameter kategori
        if (!$kategori) {
            return $this->failValidationErrors('Parameter kategori diperlukan (stnk/skck).');
        }

        // Ambil data berdasarkan kategori
        $syarat = $this->model->where('kategori', strtolower($kategori))->findAll();

        // Jika data tidak ditemukan
        if (empty($syarat)) {
            return $this->failNotFound("Syarat untuk kategori '{$kategori}' tidak ditemukan.");
        }

        // Tampilkan data
        return $this->respond([
            'status' => 200,
            'message' => 'Berhasil mengambil data syarat.',
            'data' => $syarat
        ]);
    }
}
