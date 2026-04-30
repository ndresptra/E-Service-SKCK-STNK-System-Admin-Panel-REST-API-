<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use App\Models\AntrianStnkModel;
use CodeIgniter\HTTP\ResponseInterface;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class AntrianStnkController extends ResourceController
{
    private $secretKey;

    public function __construct()
    {
        $this->secretKey = getenv('JWT_SECRET'); // Mengambil kunci rahasia JWT dari .env
    }
    // Private method to decode JWT and get authenticated user
    private function getAuthenticatedUser()
    {
        $authHeader = $this->request->getHeaderLine('Authorization');
        if (!$authHeader || strpos($authHeader, 'Bearer ') !== 0) {
            log_message('error', 'Authorization header missing or malformed.');
            return null;
        }

        $jwt = str_replace('Bearer ', '', $authHeader);
        log_message('debug', 'Received JWT: ' . $jwt);  // Log the received JWT

        try {
            // Decode the JWT with the JWT_SECRET and algorithm specified
            $decoded = JWT::decode($jwt, new Key($this->secretKey, 'HS256'));

            // Log the decoded JWT to check its structure
            log_message('debug', 'Decoded JWT: ' . print_r($decoded, true));

            return $decoded;  // Return decoded data (stdClass object)
        } catch (\Exception $e) {
            log_message('error', 'JWT Decode Error: ' . $e->getMessage());  // Log any decode errors
            return null;  // Return null if decoding fails
        }
    }

    // Method to create a new SKCK queue entry
    public function create()
    {
        // Validate the token and get user data
        $user = $this->getAuthenticatedUser();
        if (!$user) {
            return $this->respond([
                'error' => 'Unauthorized: Invalid or expired token'
            ], ResponseInterface::HTTP_UNAUTHORIZED);
        }

        // Get data from the JSON request
        $data = $this->request->getJSON();
        if (
            !$data ||
            empty($data->tanggal_antrian) || // Validate `tanggal_antrian`
            empty($data->nama_lengkap) ||
            empty($data->nama_pemilik) ||
            empty($data->alamat) ||
            empty($data->nomor_telepon) ||
            empty($data->nomor_rangka) ||
            empty($data->nomor_mesin) ||
            empty($data->jenis_kendaraan) ||
            empty($data->merek) ||
            empty($data->tahun_pembuatan) ||
            empty($data->warna) ||
            empty($data->jenis_permohonan)
        ) {
            return $this->respond([
                'error' => 'Missing required fields: Please provide all mandatory fields.'
            ], ResponseInterface::HTTP_BAD_REQUEST);
        }

        // Validate date format for tanggal_antrian
        $tanggalAntrian = $data->tanggal_antrian;
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggalAntrian)) {
            return $this->respond([
                'error' => 'Invalid date format for tanggal_antrian. Expected format: YYYY-MM-DD'
            ], ResponseInterface::HTTP_BAD_REQUEST);
        }

        // Get `nomor_antrian` for the specified `tanggal_antrian`
        $model = new AntrianStnkModel();
        $countAntrianHariIni = $model
            ->where('tanggal_antrian', $data->tanggal_antrian)
            ->countAllResults();

        $nomorAntrian = $countAntrianHariIni + 1;

        // Prepare data to save to the database
        $dataToSave = [
            'tanggal_antrian' => $data->tanggal_antrian,
            'nomor_antrian' => $nomorAntrian,
            'nama_lengkap' => $data->nama_lengkap,
            'nama_pemilik' => $data->nama_pemilik,
            'alamat' => $data->alamat,
            'nomor_telepon' => $data->nomor_telepon,
            'nomor_rangka' => $data->nomor_rangka,
            'nomor_mesin' => $data->nomor_mesin,
            'jenis_kendaraan' => $data->jenis_kendaraan,
            'merek' => $data->merek,
            'tahun_pembuatan' => $data->tahun_pembuatan,
            'warna' => $data->warna,
            'jenis_permohonan' => $data->jenis_permohonan,
            'id' => $user->uid, // Assuming 'uid' in JWT payload holds user ID
            'status' => 'menunggu', // Default status for new SKCK queue
            'created_at' => date('Y-m-d H:i:s') // Set the creation timestamp
        ];

        try {
            $insertedId = $model->insert($dataToSave);
            return $this->respondCreated([
                'message' => 'Data antrian STNK berhasil dibuat.',
                'id' => $insertedId,
                'nomor_antrian' => $nomorAntrian
            ]);
        } catch (\Exception $e) {
            return $this->respond([
                'error' => 'Failed to add STNK queue data',
                'details' => $e->getMessage()
            ], ResponseInterface::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
