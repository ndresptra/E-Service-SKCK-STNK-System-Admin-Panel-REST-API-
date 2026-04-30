<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use App\Models\AntrianSkckModel;
use CodeIgniter\HTTP\ResponseInterface;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class AntrianSkckController extends ResourceController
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

        try {
            // Decode the JWT using the secret key and algorithm HS256
            $decoded = JWT::decode($jwt, new Key($this->secretKey, 'HS256'));

            // Log decoded data for debugging
            log_message('debug', 'Decoded JWT: ' . print_r($decoded, true));

            return $decoded; // Return decoded data (stdClass object)
        } catch (\Exception $e) {
            log_message('error', 'JWT Decode Error: ' . $e->getMessage()); // Log any decode errors
            return null; // Return null if decoding fails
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
        if (!$data || empty($data->no_kk) || empty($data->no_akta_lahir) || empty($data->tanggal_antrian)) {
            return $this->respond([
                'error' => 'Missing required fields: no_kk, no_akta_lahir, or tanggal_antrian'
            ], ResponseInterface::HTTP_BAD_REQUEST);
        }

        // Validate date format for tanggal_antrian
        $tanggalAntrian = $data->tanggal_antrian;
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggalAntrian)) {
            return $this->respond([
                'error' => 'Invalid date format for tanggal_antrian. Expected format: YYYY-MM-DD'
            ], ResponseInterface::HTTP_BAD_REQUEST);
        }

        // Log the authenticated user data
        log_message('debug', 'Authenticated user: ' . print_r($user, true));

        // Generate nomor_antrian
        $model = new AntrianSkckModel();
        $existingAntrianCount = $model
            ->where('tanggal_antrian', $tanggalAntrian)
            ->countAllResults();

        $nomorAntrian = $existingAntrianCount + 1; // Nomor antrian mulai dari 1 per hari

        // Prepare data to save to the database
        $dataToSave = [
            'no_kk' => $data->no_kk,
            'no_akta_lahir' => $data->no_akta_lahir,
            'id' => $user->uid, // Assuming 'uid' in JWT payload holds user ID
            'tanggal_antrian' => $tanggalAntrian,
            'nomor_antrian' => $nomorAntrian,
            'status' => 'menunggu', // Default status for new SKCK queue
            'created_at' => date('Y-m-d H:i:s') // Set the creation timestamp
        ];

        // Save data to the database
        try {
            $insertedId = $model->insert($dataToSave);
            return $this->respondCreated([
                'message' => 'Data antrian SKCK berhasil dibuat.',
                'id' => $insertedId,
                'nomor_antrian' => $nomorAntrian
            ]);
        } catch (\Exception $e) {
            return $this->respond([
                'error' => 'Failed to add SKCK queue data',
                'details' => $e->getMessage()
            ], ResponseInterface::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
