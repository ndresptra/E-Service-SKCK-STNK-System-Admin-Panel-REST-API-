<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use Myth\Auth\Models\UserModel;
use CodeIgniter\HTTP\ResponseInterface;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;  // Mengimpor library Firebase\JWT

class AuthApi extends ResourceController
{
    protected $format = 'json';
    protected $userModel; 
    private $secretKey;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->secretKey = getenv('JWT_SECRET'); // Ambil key dari file .env
        helper(['url', 'form', 'security']);
    }

    // Fungsi Register
    public function register()
    {
        $rules = [
            'nik' => 'required|is_unique[users.nik]',
            'email' => 'required|valid_email|is_unique[users.email]',
            'nama_lengkap' => 'required',
            'no_hp' => 'required|numeric',
            'password' => 'required|min_length[6]',
            'password_confirmation' => 'required|matches[password]',
        ];

        if (!$this->validate($rules)) {
            return $this->fail($this->validator->getErrors());
        }

        $data = [
            'nik' => $this->request->getVar('nik'),
            'email' => $this->request->getVar('email'),
            'nama_lengkap' => $this->request->getVar('nama_lengkap'),
            'no_hp' => $this->request->getVar('no_hp'),
            'password_hash' => password_hash($this->request->getVar('password'), PASSWORD_BCRYPT),
        ];

        $this->userModel->insert($data);

        return $this->respondCreated(['message' => 'User registered successfully']);
    }

    // Fungsi Login
    public function login()
    {
        $nik_or_email = $this->request->getVar('nik_or_email');
        $password = $this->request->getVar('password');

        // Cari user berdasarkan NIK atau email
        $user = $this->userModel->where('nik', $nik_or_email)->orWhere('email', $nik_or_email)->first();

        if (!$user || !password_verify($password, $user->password_hash)) {
            return $this->failUnauthorized('Invalid credentials');
        }

        // Buat JWT token
        $issuedAt = time();
        $expirationTime = $issuedAt + 3600; // 1 jam
        $payload = [
            'iat' => $issuedAt,
            'exp' => $expirationTime,
            'uid' => $user->id,  // ID user
        ];

        $token = JWT::encode($payload, $this->secretKey, 'HS256');

        // Kembalikan informasi user beserta token
        return $this->respond([
            'message' => 'Login successful',
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'nik' => $user->nik,
                'email' => $user->email,
                'nama_lengkap' => $user->nama_lengkap,
            ],
        ]);
    }

    // Fungsi Lupa Password
    public function forgotPassword()
    {
        $email = $this->request->getVar('email');
        $user = $this->userModel->where('email', $email)->first();

        if (!$user) {
            return $this->failNotFound('Email not found');
        }

        // Generate reset token
        $resetToken = bin2hex(random_bytes(16));
        $user['reset_hash'] = $resetToken;
        $this->userModel->save($user);

        // Sebagai simulasi, token dikembalikan dalam response
        // Di aplikasi nyata, token ini dikirim melalui email
        return $this->respond([
            'message' => 'Reset token generated',
            'token' => $resetToken
        ]);
    }
}
