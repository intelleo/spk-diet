<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\User;
use CodeIgniter\HTTP\ResponseInterface;

class ProfileController extends BaseController
{
  protected $authService;

  public function __construct()
  {
    $this->authService = service('authService');
  }

  /**
   * Tampilkan halaman profil user
   */
  public function index()
  {
    if (!$this->authService->isLoggedIn()) {
      return redirect()->to('/auth')->with('error', 'Silakan login terlebih dahulu');
    }

    $twig = service('twig');
    $currentUser = $this->authService->getCurrentUser();

    // Ambil statistik user
    $healthInputService = service('healthInputService');
    $stats = [
      'total_health_data' => count($healthInputService->getHealthDataByUserId($currentUser['id_user'])),
      'total_recommendations' => count($healthInputService->getDietRecommendationsByUserId($currentUser['id_user']))
    ];

    echo $twig->render('profile.twig', [
      'title' => 'Profil - SPK Diet',
      'current_user' => $currentUser,
      'page_title' => 'Profil Saya',
      'user_stats' => $stats,
      'breadcrumb' => [
        ['name' => 'Dashboard', 'url' => base_url('/dashboard'), 'active' => false],
        ['name' => 'Profil', 'url' => base_url('/profile'), 'active' => true]
      ]
    ]);
  }

  /**
   * Update profil user
   */
  public function update()
  {
    if (!$this->authService->isLoggedIn()) {
      return $this->response->setJSON([
        'success' => false,
        'message' => 'Silakan login terlebih dahulu'
      ]);
    }

    $currentUser = $this->authService->getCurrentUser();

    // Ambil data dari POST atau JSON
    $jsonData = $this->request->getJSON(true);
    $namaLengkap = $this->request->getPost('nama_lengkap') ?? $jsonData['nama_lengkap'] ?? null;

    log_message('info', 'Update Profile Request - ID User: ' . $currentUser['id_user'] . ', Nama: ' . $namaLengkap);

    if (empty($namaLengkap)) {
      return $this->response->setJSON([
        'success' => false,
        'message' => 'Nama lengkap tidak boleh kosong'
      ]);
    }

    // Validasi panjang nama
    if (strlen($namaLengkap) < 2) {
      return $this->response->setJSON([
        'success' => false,
        'message' => 'Nama lengkap minimal 2 karakter'
      ]);
    }

    if (strlen($namaLengkap) > 100) {
      return $this->response->setJSON([
        'success' => false,
        'message' => 'Nama lengkap maksimal 100 karakter'
      ]);
    }

    try {
      // Update menggunakan DB builder langsung
      $db = \Config\Database::connect();
      $builder = $db->table('users');

      $updateResult = $builder->where('id_user', $currentUser['id_user'])
        ->update([
          'nama_lengkap' => $namaLengkap,
          'updated_at' => date('Y-m-d H:i:s')
        ]);

      log_message('info', 'Update Result: ' . ($updateResult ? 'SUCCESS' : 'FAILED'));

      if (!$updateResult) {
        return $this->response->setJSON([
          'success' => false,
          'message' => 'Gagal memperbarui database'
        ]);
      }

      // Update session dengan key individual (sama seperti AuthService)
      $session = session();
      $session->set('nama_lengkap', $namaLengkap);

      return $this->response->setJSON([
        'success' => true,
        'message' => 'Profil berhasil diperbarui!',
        'data' => [
          'nama_lengkap' => $namaLengkap
        ]
      ]);
    } catch (\Exception $e) {
      log_message('error', 'Update Profile Error: ' . $e->getMessage());
      return $this->response->setJSON([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
      ]);
    }
  }

  /**
   * Ubah password user
   */
  public function changePassword()
  {
    if (!$this->authService->isLoggedIn()) {
      return $this->response->setJSON([
        'success' => false,
        'message' => 'Silakan login terlebih dahulu'
      ]);
    }

    $currentUser = $this->authService->getCurrentUser();
    $userModel = new User();

    // Ambil data dari POST atau JSON
    $jsonData = $this->request->getJSON(true);
    $oldPassword = $this->request->getPost('old_password') ?? $jsonData['old_password'] ?? null;
    $newPassword = $this->request->getPost('new_password') ?? $jsonData['new_password'] ?? null;
    $confirmPassword = $this->request->getPost('confirm_password') ?? $jsonData['confirm_password'] ?? null;

    // Validasi input
    if (empty($oldPassword) || empty($newPassword) || empty($confirmPassword)) {
      return $this->response->setJSON([
        'success' => false,
        'message' => 'Semua field harus diisi'
      ]);
    }

    if ($newPassword !== $confirmPassword) {
      return $this->response->setJSON([
        'success' => false,
        'message' => 'Password baru dan konfirmasi password tidak sama'
      ]);
    }

    if (strlen($newPassword) < 6) {
      return $this->response->setJSON([
        'success' => false,
        'message' => 'Password minimal 6 karakter'
      ]);
    }

    // Ambil data user dari database untuk verifikasi password
    $userData = $userModel->find($currentUser['id_user']);
    if (!$userData) {
      return $this->response->setJSON([
        'success' => false,
        'message' => 'User tidak ditemukan'
      ]);
    }

    // Verifikasi password lama
    if (!password_verify($oldPassword, $userData['password'])) {
      return $this->response->setJSON([
        'success' => false,
        'message' => 'Password lama tidak benar'
      ]);
    }

    // Hash password baru
    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

    try {
      // Update menggunakan DB builder langsung
      $db = \Config\Database::connect();
      $builder = $db->table('users');

      $builder->where('id_user', $currentUser['id_user'])
        ->update([
          'password' => $hashedPassword,
          'updated_at' => date('Y-m-d H:i:s')
        ]);

      return $this->response->setJSON([
        'success' => true,
        'message' => 'Password berhasil diubah!'
      ]);
    } catch (\Exception $e) {
      return $this->response->setJSON([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
      ]);
    }
  }

  /**
   * Update foto profil
   */
  public function updateFoto()
  {
    if (!$this->authService->isLoggedIn()) {
      return $this->response->setJSON([
        'success' => false,
        'message' => 'Silakan login terlebih dahulu'
      ]);
    }

    $currentUser = $this->authService->getCurrentUser();
    $file = $this->request->getFile('foto');

    // Validasi file
    if (!$file || !$file->isValid()) {
      return $this->response->setJSON([
        'success' => false,
        'message' => 'File tidak valid atau tidak diupload'
      ]);
    }

    // Validasi tipe file
    if (!$file->hasMoved()) {
      $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
      if (!in_array($file->getMimeType(), $allowedTypes)) {
        return $this->response->setJSON([
          'success' => false,
          'message' => 'File harus berupa gambar (JPEG, PNG, atau GIF)'
        ]);
      }

      // Validasi ukuran file (max 2MB)
      if ($file->getSize() > 2048000) {
        return $this->response->setJSON([
          'success' => false,
          'message' => 'Ukuran file maksimal 2MB'
        ]);
      }

      // Generate nama file unik
      $newName = 'profile_' . $currentUser['id_user'] . '_' . time() . '.' . $file->getExtension();

      // Pindahkan file ke folder uploads
      if (!$file->move(ROOTPATH . 'public/uploads', $newName)) {
        return $this->response->setJSON([
          'success' => false,
          'message' => 'Gagal mengupload file'
        ]);
      }

      $fotoPath = 'uploads/' . $newName;

      try {
        // Update database
        $db = \Config\Database::connect();
        $builder = $db->table('users');

        $updateResult = $builder->where('id_user', $currentUser['id_user'])
          ->update([
            'foto' => $fotoPath,
            'updated_at' => date('Y-m-d H:i:s')
          ]);

        if ($updateResult) {
          // Update session
          $session = session();
          $session->set('foto', $fotoPath);

          // Hapus foto lama jika ada
          if (!empty($currentUser['foto']) && file_exists(ROOTPATH . 'public/' . $currentUser['foto'])) {
            @unlink(ROOTPATH . 'public/' . $currentUser['foto']);
          }

          return $this->response->setJSON([
            'success' => true,
            'message' => 'Foto profil berhasil diupload!',
            'data' => [
              'foto' => $fotoPath
            ]
          ]);
        } else {
          // Jika update gagal, hapus file yang sudah diupload
          @unlink(ROOTPATH . 'public/' . $fotoPath);

          return $this->response->setJSON([
            'success' => false,
            'message' => 'Gagal memperbarui database'
          ]);
        }
      } catch (\Exception $e) {
        // Hapus file jika terjadi error
        @unlink(ROOTPATH . 'public/' . $fotoPath);

        return $this->response->setJSON([
          'success' => false,
          'message' => 'Error: ' . $e->getMessage()
        ]);
      }
    }

    return $this->response->setJSON([
      'success' => false,
      'message' => 'File tidak valid'
    ]);
  }

  /**
   * Refresh session user - ambil data terbaru dari database
   */
  public function refreshSession()
  {
    if (!$this->authService->isLoggedIn()) {
      return $this->response->setJSON([
        'success' => false,
        'message' => 'Silakan login terlebih dahulu'
      ]);
    }

    $currentUser = $this->authService->getCurrentUser();
    $userModel = new User();

    // Ambil data terbaru dari database
    $updatedUser = $userModel->find($currentUser['id_user']);

    if ($updatedUser) {
      // Update session dengan key individual
      $session = session();
      $session->set('nama_lengkap', $updatedUser['nama_lengkap']);
      if (isset($updatedUser['foto'])) {
        $session->set('foto', $updatedUser['foto']);
      }

      return $this->response->setJSON([
        'success' => true,
        'data' => $updatedUser
      ]);
    }

    return $this->response->setJSON([
      'success' => false,
      'message' => 'Gagal refresh session'
    ]);
  }
}
