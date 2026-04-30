<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use App\Models\AntrianHistoryModel;
use Firebase\JWT\JWT;
use Firebase\JWT\Key; // Perbarui untuk mendukung versi terbaru JWT
use CodeIgniter\HTTP\ResponseInterface;

class AntrianHistory extends ResourceController
{
    protected $modelName = 'App\Models\AntrianHistoryModel';
    protected $format = 'json';
    private $secretKey;

    public function __construct()
    {
        $this->secretKey = getenv('JWT_SECRET'); // Ambil kunci rahasia dari .env
    }

    // Method untuk mendapatkan riwayat antrian SKCK dan STNK berdasarkan ID pengguna
    public function index()
    {
        // Ambil token dari header Authorization
        $authHeader = $this->request->getHeaderLine('Authorization');
        if (!$authHeader || strpos($authHeader, 'Bearer ') !== 0) {
            log_message('error', 'Header Authorization tidak ada atau salah format.');
            return $this->failUnauthorized('Token Authorization diperlukan.');
        }

        // Ekstrak token JWT dari header Authorization
        $jwt = str_replace('Bearer ', '', $authHeader);

        // Decode token JWT untuk mendapatkan ID pengguna
        try {
            $decoded = JWT::decode($jwt, new Key($this->secretKey, 'HS256'));
            $userId = $decoded->uid;

            // Log token yang telah ter-decode untuk keperluan debugging
            log_message('debug', 'Decoded JWT: ' . print_r($decoded, true));

            // Ambil riwayat SKCK dan STNK berdasarkan ID pengguna
            $riwayatSkck = $this->model->getAntrianSkckByUserId($userId);
            $riwayatStnk = $this->model->getAntrianStnkByUserId($userId);

            // Respon data
            return $this->respond([
                'status' => 200,
                'message' => 'Berhasil mengambil riwayat antrian.',
                'data' => [
                    'skck' => $riwayatSkck,
                    'stnk' => $riwayatStnk,
                ],
            ], 200);

        } catch (\Exception $e) {
            // Log error jika token tidak valid atau telah kedaluwarsa
            log_message('error', 'Error decoding JWT: ' . $e->getMessage());
            return $this->failUnauthorized('Token tidak valid atau telah kedaluwarsa.');
        }
    }
}
