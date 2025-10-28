<?php

namespace App\Services;

use App\Models\RiwayatRekomendasi;
use App\Models\HealthInput;
use App\Models\DietRecommendation;

class RiwayatService
{
  protected RiwayatRekomendasi $riwayatModel;
  protected HealthInput $healthInputModel;
  protected DietRecommendation $dietRecommendationModel;

  public function __construct()
  {
    $this->riwayatModel = new RiwayatRekomendasi();
    $this->healthInputModel = new HealthInput();
    $this->dietRecommendationModel = new DietRecommendation();
  }

  /**
   * Tambahkan riwayat baru
   *
   * @param int $userId
   * @param int $idRekomendasi
   * @param string|null $keterangan
   * @return array
   */
  public function addHistory(int $userId, int $idRekomendasi, ?string $keterangan = null): array
  {
    try {
      $idRiwayat = $this->riwayatModel->addHistory($userId, $idRekomendasi, $keterangan);

      if ($idRiwayat) {
        return [
          'success' => true,
          'message' => 'Riwayat berhasil ditambahkan',
          'data' => ['id_riwayat' => $idRiwayat]
        ];
      } else {
        return [
          'success' => false,
          'message' => 'Gagal menambahkan riwayat'
        ];
      }
    } catch (\Exception $e) {
      return [
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
      ];
    }
  }

  /**
   * Ambil riwayat berdasarkan user ID
   *
   * @param int $userId
   * @return array
   */
  public function getHistoryByUserId(int $userId): array
  {
    $riwayat = $this->riwayatModel->findByUserId($userId);

    // Tambahkan informasi tambahan
    foreach ($riwayat as &$item) {
      // Hitung BMI
      if (isset($item['berat_badan']) && isset($item['tinggi_badan'])) {
        $bmi = $this->healthInputModel->calculateBMI($item['berat_badan'], $item['tinggi_badan']);
        $item['bmi'] = $bmi;
        $item['bmi_category'] = $this->healthInputModel->getBMICategory($bmi);
      }

      // Format tanggal
      if (isset($item['waktu_cek'])) {
        $item['waktu_cek_formatted'] = date('d/m/Y H:i', strtotime($item['waktu_cek']));
      }
      if (isset($item['tanggal_rekomendasi'])) {
        $item['tanggal_rekomendasi_formatted'] = date('d/m/Y H:i', strtotime($item['tanggal_rekomendasi']));
      }
      if (isset($item['tanggal_input'])) {
        $item['tanggal_input_formatted'] = date('d/m/Y H:i', strtotime($item['tanggal_input']));
      }

      // Badge status
      $item['status_badge'] = $this->getStatusBadge($item['status'] ?? 'baru');
      $item['diet_badge'] = $this->getDietBadge($item['jenis_diet'] ?? '');
    }

    return $riwayat;
  }

  /**
   * Ambil riwayat dengan pagination
   *
   * @param int $userId
   * @param int $perPage
   * @param int $page
   * @return array
   */
  public function getHistoryPaginated(int $userId, int $perPage = 10, int $page = 1): array
  {
    $pager = \Config\Services::pager();
    $totalCount = $this->riwayatModel->countByUserId($userId);
    $riwayat = $this->riwayatModel->findPaginated($userId, $perPage, $page);

    // Tambahkan informasi tambahan
    foreach ($riwayat as &$item) {
      // Hitung BMI
      if (isset($item['berat_badan']) && isset($item['tinggi_badan'])) {
        $bmi = $this->healthInputModel->calculateBMI($item['berat_badan'], $item['tinggi_badan']);
        $item['bmi'] = $bmi;
        $item['bmi_category'] = $this->healthInputModel->getBMICategory($bmi);
      }

      // Format tanggal
      if (isset($item['waktu_cek'])) {
        $item['waktu_cek_formatted'] = date('d/m/Y H:i', strtotime($item['waktu_cek']));
      }
      if (isset($item['tanggal_rekomendasi'])) {
        $item['tanggal_rekomendasi_formatted'] = date('d/m/Y H:i', strtotime($item['tanggal_rekomendasi']));
      }
      if (isset($item['tanggal_input'])) {
        $item['tanggal_input_formatted'] = date('d/m/Y H:i', strtotime($item['tanggal_input']));
      }

      // Badge status
      $item['status_badge'] = $this->getStatusBadge($item['status'] ?? 'baru');
      $item['diet_badge'] = $this->getDietBadge($item['jenis_diet'] ?? '');
    }

    return [
      'data' => $riwayat,
      'total' => $totalCount,
      'per_page' => $perPage,
      'current_page' => $page,
      'total_pages' => ceil($totalCount / $perPage)
    ];
  }

  /**
   * Ambil statistik riwayat
   *
   * @param int $userId
   * @return array
   */
  public function getHistoryStats(int $userId): array
  {
    $riwayat = $this->getHistoryByUserId($userId);

    $stats = [
      'total_riwayat' => count($riwayat),
      'riwayat_hari_ini' => 0,
      'riwayat_minggu_ini' => 0,
      'riwayat_bulan_ini' => 0,
      'diet_types' => []
    ];

    $today = date('Y-m-d');
    $thisWeek = date('Y-m-d', strtotime('-7 days'));
    $thisMonth = date('Y-m-d', strtotime('-30 days'));

    foreach ($riwayat as $item) {
      $waktuCek = date('Y-m-d', strtotime($item['waktu_cek']));

      if ($waktuCek === $today) {
        $stats['riwayat_hari_ini']++;
      }
      if ($waktuCek >= $thisWeek) {
        $stats['riwayat_minggu_ini']++;
      }
      if ($waktuCek >= $thisMonth) {
        $stats['riwayat_bulan_ini']++;
      }

      // Diet types
      $dietType = $item['jenis_diet'] ?? 'Tidak diketahui';
      if (!isset($stats['diet_types'][$dietType])) {
        $stats['diet_types'][$dietType] = 0;
      }
      $stats['diet_types'][$dietType]++;
    }

    return $stats;
  }

  /**
   * Cari riwayat berdasarkan ID rekomendasi
   *
   * @param int $idRekomendasi
   * @return array
   */
  public function getHistoryByRecommendationId(int $idRekomendasi): array
  {
    return $this->riwayatModel->findByRecommendationId($idRekomendasi);
  }

  /**
   * Hapus riwayat berdasarkan user ID
   *
   * @param int $userId
   * @return array
   */
  public function deleteHistoryByUserId(int $userId): array
  {
    if ($this->riwayatModel->deleteByUserId($userId)) {
      return [
        'success' => true,
        'message' => 'Riwayat berhasil dihapus'
      ];
    } else {
      return [
        'success' => false,
        'message' => 'Gagal menghapus riwayat'
      ];
    }
  }

  /**
   * Get badge untuk status
   *
   * @param string $status
   * @return array
   */
  private function getStatusBadge(string $status): array
  {
    $badges = [
      'baru' => ['class' => 'bg-green-100 text-green-800', 'text' => 'Baru'],
      'selesai' => ['class' => 'bg-blue-100 text-blue-800', 'text' => 'Selesai'],
      'sedang_dilakukan' => ['class' => 'bg-yellow-100 text-yellow-800', 'text' => 'Sedang Dilakukan']
    ];

    return $badges[$status] ?? ['class' => 'bg-gray-100 text-gray-800', 'text' => ucfirst($status)];
  }

  /**
   * Get badge untuk jenis diet
   *
   * @param string $diet
   * @return array
   */
  private function getDietBadge(string $diet): array
  {
    $badges = [
      'Diet Rendah Garam' => ['class' => 'bg-red-100 text-red-800', 'icon' => 'i-health-book'],
      'Diet DM' => ['class' => 'bg-purple-100 text-purple-800', 'icon' => 'i-health-book'],
      'Diet Rendah Kalori' => ['class' => 'bg-orange-100 text-orange-800', 'icon' => 'i-health-book']
    ];

    return $badges[$diet] ?? ['class' => 'bg-gray-100 text-gray-800', 'icon' => 'i-question'];
  }
}
