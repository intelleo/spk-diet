<?php

namespace App\Models;

use CodeIgniter\Model;

class HealthInput extends Model
{
    protected $table            = 'health_inputs';
    protected $primaryKey       = 'id_input';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['id_user', 'usia', 'jenis_kelamin', 'berat_badan', 'tinggi_badan', 'kadar_gula_darah', 'td_sistolik', 'td_diastolik', 'kegiatan_harian', 'alergi', 'riwayat_penyakit', 'tanggal_input'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'tanggal_input';
    protected $updatedField  = null; // Tidak ada kolom updated_at di tabel health_inputs
    protected $deletedField  = null; // Tidak ada kolom deleted_at di tabel health_inputs

    // Validation
    protected $validationRules      = [
        'id_user' => 'required|integer',
        'usia' => 'required|integer|greater_than[0]|less_than[150]',
        'jenis_kelamin' => 'required|in_list[L,P]',
        'berat_badan' => 'required|decimal|greater_than[0]',
        'tinggi_badan' => 'required|decimal|greater_than[0]',
        'kadar_gula_darah' => 'required|integer|greater_than_equal_to[0]',
        'td_sistolik' => 'required|integer|greater_than_equal_to[0]',
        'td_diastolik' => 'required|integer|greater_than_equal_to[0]',
        'kegiatan_harian' => 'permit_empty|in_list[rendah,sedang,tinggi]',
        'alergi' => 'permit_empty',
        'riwayat_penyakit' => 'permit_empty'
    ];
    protected $validationMessages   = [
        'id_user' => [
            'required' => 'ID User harus diisi',
            'integer' => 'ID User harus berupa angka'
        ],
        'usia' => [
            'required' => 'Usia harus diisi',
            'integer' => 'Usia harus berupa angka',
            'greater_than' => 'Usia harus lebih dari 0',
            'less_than' => 'Usia harus kurang dari 150'
        ],
        'jenis_kelamin' => [
            'required' => 'Jenis kelamin harus diisi',
            'in_list' => 'Jenis kelamin harus L atau P'
        ],
        'berat_badan' => [
            'required' => 'Berat badan harus diisi',
            'decimal' => 'Berat badan harus berupa angka',
            'greater_than' => 'Berat badan harus lebih dari 0'
        ],
        'tinggi_badan' => [
            'required' => 'Tinggi badan harus diisi',
            'decimal' => 'Tinggi badan harus berupa angka',
            'greater_than' => 'Tinggi badan harus lebih dari 0'
        ],
        'kadar_gula_darah' => [
            'required' => 'Kadar gula darah harus diisi',
            'integer' => 'Kadar gula darah harus berupa angka',
            'greater_than_equal_to' => 'Kadar gula darah tidak boleh negatif'
        ],
        'td_sistolik' => [
            'required' => 'Tekanan darah sistolik harus diisi',
            'integer' => 'Tekanan darah sistolik harus berupa angka',
            'greater_than_equal_to' => 'Tekanan darah sistolik tidak boleh negatif'
        ],
        'td_diastolik' => [
            'required' => 'Tekanan darah diastolik harus diisi',
            'integer' => 'Tekanan darah diastolik harus berupa angka',
            'greater_than_equal_to' => 'Tekanan darah diastolik tidak boleh negatif'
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
     * Cari data kesehatan berdasarkan user ID
     */
    public function findByUserId(int $userId, ?int $limit = null)
    {
        $query = $this->where('id_user', $userId)->orderBy('tanggal_input', 'DESC');

        if ($limit) {
            $query = $query->limit($limit);
        }

        return $query->findAll();
    }

    /**
     * Cari data kesehatan terbaru berdasarkan user ID
     */
    public function findLatestByUserId(int $userId)
    {
        return $this->where('id_user', $userId)->orderBy('tanggal_input', 'DESC')->first();
    }

    /**
     * Hitung BMI (Body Mass Index)
     */
    public function calculateBMI(float $beratBadan, float $tinggiBadan): float
    {
        $tinggiMeter = $tinggiBadan / 100;
        return round($beratBadan / ($tinggiMeter * $tinggiMeter), 2);
    }

    /**
     * Kategori BMI
     */
    public function getBMICategory(float $bmi): string
    {
        if ($bmi < 18.5) {
            return 'Kurus';
        } elseif ($bmi >= 18.5 && $bmi < 25) {
            return 'Normal';
        } elseif ($bmi >= 25 && $bmi < 30) {
            return 'Gemuk';
        } else {
            return 'Obesitas';
        }
    }
}
