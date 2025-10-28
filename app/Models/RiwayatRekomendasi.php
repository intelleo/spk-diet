<?php

namespace App\Models;

use CodeIgniter\Model;

class RiwayatRekomendasi extends Model
{
  protected $table            = 'riwayat_rekomendasi';
  protected $primaryKey       = 'id_riwayat';
  protected $useAutoIncrement = true;
  protected $returnType       = 'array';
  protected $useSoftDeletes   = false;
  protected $protectFields    = true;
  protected $allowedFields    = ['id_user', 'id_rekomendasi', 'waktu_cek', 'keterangan'];

  protected bool $allowEmptyInserts = false;
  protected bool $updateOnlyChanged = true;

  protected array $casts = [];
  protected array $castHandlers = [];

  // Dates
  protected $useTimestamps = false;
  protected $dateFormat    = 'datetime';
  protected $createdField  = 'waktu_cek';
  protected $updatedField  = null;
  protected $deletedField  = null;

  // Validation
  protected $validationRules      = [
    'id_user' => 'required|integer',
    'id_rekomendasi' => 'required|integer',
    'keterangan' => 'permit_empty|string'
  ];
  protected $validationMessages   = [
    'id_user' => [
      'required' => 'ID User harus diisi',
      'integer' => 'ID User harus berupa angka'
    ],
    'id_rekomendasi' => [
      'required' => 'ID Rekomendasi harus diisi',
      'integer' => 'ID Rekomendasi harus berupa angka'
    ]
  ];
  protected $skipValidation       = false;
  protected $cleanValidationRules = true;

  // Callbacks
  protected $allowCallbacks = true;
  protected $beforeInsert   = [];
  protected $afterInsert    = [];
  protected $beforeUpdate   = [];
  protected $afterUpdate    = [];
  protected $beforeFind     = [];
  protected $afterFind      = [];
  protected $beforeDelete   = [];
  protected $afterDelete    = [];

  /**
   * Tambahkan riwayat baru
   *
   * @param int $userId
   * @param int $idRekomendasi
   * @param string|null $keterangan
   * @return int|false ID riwayat atau false jika gagal
   */
  public function addHistory(int $userId, int $idRekomendasi, ?string $keterangan = null): int|false
  {
    $data = [
      'id_user' => $userId,
      'id_rekomendasi' => $idRekomendasi,
      'waktu_cek' => date('Y-m-d H:i:s'),
      'keterangan' => $keterangan ?? "User melihat rekomendasi diet"
    ];

    if ($this->insert($data)) {
      return $this->getInsertID();
    }

    return false;
  }

  /**
   * Cari riwayat berdasarkan user ID
   *
   * @param int $userId
   * @return array
   */
  public function findByUserId(int $userId): array
  {
    return $this->select('riwayat_rekomendasi.*, diet_recommendations.jenis_diet, diet_recommendations.target_kalori, diet_recommendations.status, diet_recommendations.tanggal_rekomendasi, health_inputs.usia, health_inputs.berat_badan, health_inputs.tinggi_badan, health_inputs.kadar_gula_darah, health_inputs.td_sistolik, health_inputs.td_diastolik, health_inputs.tanggal_input')
      ->join('diet_recommendations', 'diet_recommendations.id_rekomendasi = riwayat_rekomendasi.id_rekomendasi')
      ->join('health_inputs', 'health_inputs.id_input = diet_recommendations.id_input')
      ->where('riwayat_rekomendasi.id_user', $userId)
      ->orderBy('riwayat_rekomendasi.waktu_cek', 'DESC')
      ->findAll();
  }

  /**
   * Cari riwayat dengan pagination
   *
   * @param int $userId
   * @param int $perPage
   * @param int $page
   * @return array
   */
  public function findPaginated(int $userId, int $perPage = 10, int $page = 1): array
  {
    return $this->select('riwayat_rekomendasi.*, diet_recommendations.jenis_diet, diet_recommendations.target_kalori, diet_recommendations.status, diet_recommendations.tanggal_rekomendasi, health_inputs.usia, health_inputs.berat_badan, health_inputs.tinggi_badan, health_inputs.kadar_gula_darah, health_inputs.td_sistolik, health_inputs.td_diastolik, health_inputs.tanggal_input')
      ->join('diet_recommendations', 'diet_recommendations.id_rekomendasi = riwayat_rekomendasi.id_rekomendasi')
      ->join('health_inputs', 'health_inputs.id_input = diet_recommendations.id_input')
      ->where('riwayat_rekomendasi.id_user', $userId)
      ->orderBy('riwayat_rekomendasi.waktu_cek', 'DESC')
      ->paginate($perPage, 'riwayat', $page);
  }

  /**
   * Hitung total riwayat berdasarkan user ID
   *
   * @param int $userId
   * @return int
   */
  public function countByUserId(int $userId): int
  {
    return $this->where('id_user', $userId)->countAllResults();
  }

  /**
   * Cari riwayat berdasarkan ID rekomendasi
   *
   * @param int $idRekomendasi
   * @return array
   */
  public function findByRecommendationId(int $idRekomendasi): array
  {
    return $this->where('id_rekomendasi', $idRekomendasi)->findAll();
  }

  /**
   * Hapus riwayat berdasarkan user ID
   *
   * @param int $userId
   * @return bool
   */
  public function deleteByUserId(int $userId): bool
  {
    return $this->where('id_user', $userId)->delete();
  }
}
