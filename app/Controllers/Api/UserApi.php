<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use Myth\Auth\Models\UserModel;
use CodeIgniter\HTTP\ResponseInterface;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class UserApi extends ResourceController
{
    private $secretKey;

    public function __construct()
    {
        // Ensure the JWT_SECRET is set in your .env file
        $this->secretKey = getenv('JWT_SECRET');
    }

    // Private method to decode JWT and get authenticated user
    private function getAuthenticatedUser()
    {
        // Retrieve the Authorization header
        $authHeader = $this->request->getHeaderLine('Authorization');
        if (empty($authHeader) || strpos($authHeader, 'Bearer ') !== 0) {
            // Log error if the Authorization header is missing or malformed
            log_message('error', 'Authorization header missing or malformed.');
            return null;
        }

        // Extract the JWT from the Authorization header
        $jwt = substr($authHeader, 7); // Remove "Bearer " from the header

        try {
            // Decode the JWT and return the payload (user data)
            $decoded = JWT::decode($jwt, new Key($this->secretKey, 'HS256'));
            return $decoded;
        } catch (\Exception $e) {
            // Log error and return a null user
            log_message('error', 'JWT Decode Error: ' . $e->getMessage());
            return null;
        }
    }

    // Method to get user info based on valid JWT token
    public function getUserInfo()
    {
        // Validate token and fetch authenticated user data
        $user = $this->getAuthenticatedUser();
        if (!$user) {
            // Return an Unauthorized error if the token is invalid or missing
            return $this->respond([
                'error' => 'Unauthorized: Invalid or expired token'
            ], ResponseInterface::HTTP_UNAUTHORIZED);
        }

        // Fetch user data from the database using the decoded user ID
        $userModel = new UserModel();
        $userData = $userModel->find($user->uid); // Ensure 'uid' is the property in the JWT payload

        if (!$userData) {
            // Return a Not Found error if user data is not available
            return $this->respond([
                'error' => 'User not found'
            ], ResponseInterface::HTTP_NOT_FOUND);
        }

        // Return the user data as a successful response
        return $this->respond([
            'nama_lengkap' => $userData->nama_lengkap ?? null, // Use object notation here
            'email' => $userData->email ?? null,               // Use object notation here
            'nik' => $userData->nik ?? null                    // Use object notation here
        ]);
    }
}
