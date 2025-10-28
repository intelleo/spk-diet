<?php

namespace App\Services;

use App\Models\User;
use CodeIgniter\HTTP\ResponseInterface;

class AuthService
{
  protected $userModel;
  protected $session;

  public function __construct()
  {
    $this->userModel = new User();
    $this->session = \Config\Services::session();
  }

  /**
   * Register user baru
   */
  public function register(array $data): array
  {
    try {
      // Validasi data
      $validation = $this->validateRegistrationData($data);
      if (!$validation['success']) {
        return $validation;
      }

      // Cek apakah username sudah ada
      if ($this->userModel->findByUsername($data['username'])) {
        return [
          'success' => false,
          'message' => 'Username sudah digunakan',
          'errors' => ['username' => 'Username sudah digunakan']
        ];
      }

      // Simpan user baru
      $userData = [
        'username' => $data['username'],
        'password' => $data['password'],
        'nama_lengkap' => $data['nama_lengkap'],
        'foto' => $data['foto'] ?? null
      ];

      $userId = $this->userModel->insert($userData);

      if ($userId) {
        return [
          'success' => true,
          'message' => 'Registrasi berhasil',
          'data' => [
            'id_user' => $userId,
            'username' => $data['username'],
            'nama_lengkap' => $data['nama_lengkap']
          ]
        ];
      } else {
        return [
          'success' => false,
          'message' => 'Gagal menyimpan data user',
          'errors' => $this->userModel->errors()
        ];
      }
    } catch (\Exception $e) {
      return [
        'success' => false,
        'message' => 'Terjadi kesalahan: ' . $e->getMessage()
      ];
    }
  }

  /**
   * Login user
   */
  public function login(string $username, string $password): array
  {
    try {
      // Validasi input
      if (empty($username) || empty($password)) {
        return [
          'success' => false,
          'message' => 'Username dan password harus diisi'
        ];
      }

      // Cari user berdasarkan username
      $user = $this->userModel->findByUsername($username);

      if (!$user) {
        return [
          'success' => false,
          'message' => 'Username atau password salah'
        ];
      }

      // Verifikasi password
      if (!$this->userModel->verifyPassword($password, $user['password'])) {
        return [
          'success' => false,
          'message' => 'Username atau password salah'
        ];
      }

      // Set session
      $this->setUserSession($user);

      return [
        'success' => true,
        'message' => 'Login berhasil',
        'data' => [
          'id_user' => $user['id_user'],
          'username' => $user['username'],
          'nama_lengkap' => $user['nama_lengkap'],
          'foto' => $user['foto']
        ]
      ];
    } catch (\Exception $e) {
      return [
        'success' => false,
        'message' => 'Terjadi kesalahan: ' . $e->getMessage()
      ];
    }
  }

  /**
   * Logout user
   */
  public function logout(): array
  {
    try {
      $this->session->destroy();

      return [
        'success' => true,
        'message' => 'Logout berhasil'
      ];
    } catch (\Exception $e) {
      return [
        'success' => false,
        'message' => 'Terjadi kesalahan: ' . $e->getMessage()
      ];
    }
  }

  /**
   * Cek apakah user sudah login
   */
  public function isLoggedIn(): bool
  {
    return $this->session->has('user_id');
  }

  /**
   * Ambil data user yang sedang login
   */
  public function getCurrentUser(): ?array
  {
    if (!$this->isLoggedIn()) {
      return null;
    }

    return [
      'id_user' => $this->session->get('user_id'),
      'username' => $this->session->get('username'),
      'nama_lengkap' => $this->session->get('nama_lengkap'),
      'foto' => $this->session->get('foto')
    ];
  }

  /**
   * Validasi data registrasi
   */
  private function validateRegistrationData(array $data): array
  {
    $errors = [];

    // Validasi username
    if (empty($data['username'])) {
      $errors['username'] = 'Username harus diisi';
    } elseif (strlen($data['username']) < 3) {
      $errors['username'] = 'Username minimal 3 karakter';
    } elseif (strlen($data['username']) > 50) {
      $errors['username'] = 'Username maksimal 50 karakter';
    }

    // Validasi password
    if (empty($data['password'])) {
      $errors['password'] = 'Password harus diisi';
    } elseif (strlen($data['password']) < 6) {
      $errors['password'] = 'Password minimal 6 karakter';
    }

    // Validasi nama lengkap
    if (empty($data['nama_lengkap'])) {
      $errors['nama_lengkap'] = 'Nama lengkap harus diisi';
    } elseif (strlen($data['nama_lengkap']) < 2) {
      $errors['nama_lengkap'] = 'Nama lengkap minimal 2 karakter';
    } elseif (strlen($data['nama_lengkap']) > 100) {
      $errors['nama_lengkap'] = 'Nama lengkap maksimal 100 karakter';
    }

    if (!empty($errors)) {
      return [
        'success' => false,
        'message' => 'Data tidak valid',
        'errors' => $errors
      ];
    }

    return ['success' => true];
  }

  /**
   * Set session user
   */
  private function setUserSession(array $user): void
  {
    $sessionData = [
      'user_id' => $user['id_user'],
      'username' => $user['username'],
      'nama_lengkap' => $user['nama_lengkap'],
      'foto' => $user['foto'],
      'is_logged_in' => true
    ];

    $this->session->set($sessionData);
  }
}
