<?php

namespace App\Models;

use CodeIgniter\Model;

class DietRecommendation extends Model
{
    protected $table            = 'diet_recommendations';
    protected $primaryKey       = 'id_rekomendasi';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['id_input', 'jenis_diet', 'target_kalori', 'catatan', 'status', 'tanggal_rekomendasi', 'saw_result'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'tanggal_rekomendasi';
    protected $updatedField  = null; // Tidak ada kolom updated_at di tabel diet_recommendations
    protected $deletedField  = null; // Tidak ada kolom deleted_at di tabel diet_recommendations

    // Validation
    protected $validationRules      = [
        'id_input' => 'required|integer',
        'jenis_diet' => 'required|in_list[Diet Rendah Garam,Diet DM,Diet Rendah Kalori]',
        'target_kalori' => 'permit_empty|integer|greater_than[0]',
        'catatan' => 'permit_empty',
        'status' => 'permit_empty|in_list[baru,selesai]'
    ];
    protected $validationMessages   = [
        'id_input' => [
            'required' => 'ID Input harus diisi',
            'integer' => 'ID Input harus berupa angka'
        ],
        'jenis_diet' => [
            'required' => 'Jenis diet harus diisi',
            'in_list' => 'Jenis diet tidak valid'
        ],
        'target_kalori' => [
            'integer' => 'Target kalori harus berupa angka',
            'greater_than' => 'Target kalori harus lebih dari 0'
        ],
        'status' => [
            'in_list' => 'Status tidak valid'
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
     * Cari rekomendasi berdasarkan ID input
     */
    public function findByInputId(int $inputId)
    {
        return $this->where('id_input', $inputId)->orderBy('tanggal_rekomendasi', 'DESC')->findAll();
    }

    /**
     * Cari rekomendasi terbaru berdasarkan ID input
     */
    public function findLatestByInputId(int $inputId)
    {
        return $this->where('id_input', $inputId)->orderBy('tanggal_rekomendasi', 'DESC')->first();
    }

    /**
     * Cari rekomendasi berdasarkan user ID (melalui join dengan health_inputs)
     */
    public function findByUserId(int $userId, ?int $limit = null)
    {
        $query = $this->select('diet_recommendations.*, health_inputs.tanggal_input, health_inputs.usia, health_inputs.jenis_kelamin, health_inputs.berat_badan, health_inputs.tinggi_badan')
            ->join('health_inputs', 'health_inputs.id_input = diet_recommendations.id_input')
            ->where('health_inputs.id_user', $userId)
            ->orderBy('diet_recommendations.tanggal_rekomendasi', 'DESC');

        if ($limit) {
            $query = $query->limit($limit);
        }

        return $query->findAll();
    }

    /**
     * Update status rekomendasi
     */
    public function updateStatus(int $idRekomendasi, string $status): bool
    {
        return $this->update($idRekomendasi, ['status' => $status]);
    }

    /**
     * Hitung jumlah rekomendasi berdasarkan status
     */
    public function countByStatus(string $status): int
    {
        return $this->where('status', $status)->countAllResults();
    }
}
