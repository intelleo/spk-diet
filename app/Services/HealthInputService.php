<?php

namespace App\Services;

use App\Models\HealthInput;
use App\Models\DietRecommendation;
use App\Models\DietFoodSchedule;
use App\Models\DietFoodRecommendation;
use CodeIgniter\Validation\Validation;

class HealthInputService
{
  protected HealthInput $healthInputModel;
  protected DietRecommendation $dietRecommendationModel;
  protected DietFoodSchedule $foodScheduleModel;
  protected DietFoodRecommendation $foodRecommendationModel;
  protected Validation $validation;
  protected $sawService;

  public function __construct()
  {
    $this->healthInputModel = new HealthInput();
    $this->dietRecommendationModel = new DietRecommendation();
    $this->foodScheduleModel = new DietFoodSchedule();
    $this->foodRecommendationModel = new DietFoodRecommendation();
    $this->validation = \Config\Services::validation();
    $this->sawService = service('sawService');
  }

  /**
   * Simpan data kesehatan baru
   *
   * @param array $data Data kesehatan
   * @return array Result of the save attempt
   */
  public function saveHealthData(array $data): array
  {
    // Set validation rules from the HealthInput model
    $rules = $this->healthInputModel->getValidationRules();
    $this->validation->setRules($rules);

    if (!$this->validation->run($data)) {
      return [
        'success' => false,
        'message' => 'Validasi gagal: ' . implode(', ', $this->validation->getErrors()),
        'errors' => $this->validation->getErrors(),
        'debug_data' => $data // Untuk debugging
      ];
    }

    // Hitung BMI
    $bmi = $this->healthInputModel->calculateBMI($data['berat_badan'], $data['tinggi_badan']);
    $bmiCategory = $this->healthInputModel->getBMICategory($bmi);

    // Tambahkan tanggal_input secara manual
    $data['tanggal_input'] = date('Y-m-d H:i:s');

    // Log data before insert
    log_message('debug', 'HealthInputService - Data to insert: ' . json_encode($data));

    if ($this->healthInputModel->insert($data)) {
      $idInput = $this->healthInputModel->getInsertID();
      log_message('debug', 'HealthInputService - Insert successful, ID: ' . $idInput);

      // Generate rekomendasi diet menggunakan SAW
      $recommendation = $this->generateDietRecommendation($idInput, $data);

      return [
        'success' => true,
        'message' => 'Data kesehatan berhasil disimpan!',
        'data' => [
          'id_input' => $idInput,
          'bmi' => $bmi,
          'bmi_category' => $bmiCategory,
          'recommendation' => $recommendation
        ]
      ];
    } else {
      $errors = $this->healthInputModel->errors();
      log_message('error', 'HealthInputService - Insert failed: ' . json_encode($errors));
      return [
        'success' => false,
        'message' => 'Gagal menyimpan data kesehatan. Silakan coba lagi.',
        'errors' => $errors
      ];
    }
  }

  /**
   * Ambil data kesehatan berdasarkan user ID
   *
   * @param int $userId
   * @return array
   */
  public function getHealthDataByUserId(int $userId): array
  {
    $healthData = $this->healthInputModel->findByUserId($userId);

    // Tambahkan informasi BMI untuk setiap data
    foreach ($healthData as &$data) {
      $data['bmi'] = $this->healthInputModel->calculateBMI($data['berat_badan'], $data['tinggi_badan']);
      $data['bmi_category'] = $this->healthInputModel->getBMICategory($data['bmi']);
    }

    return $healthData;
  }

  /**
   * Ambil data kesehatan terbaru berdasarkan user ID
   *
   * @param int $userId
   * @return array|null
   */
  public function getLatestHealthDataByUserId(int $userId): ?array
  {
    $healthData = $this->healthInputModel->findLatestByUserId($userId);

    if ($healthData) {
      $healthData['bmi'] = $this->healthInputModel->calculateBMI($healthData['berat_badan'], $healthData['tinggi_badan']);
      $healthData['bmi_category'] = $this->healthInputModel->getBMICategory($healthData['bmi']);
    }

    return $healthData;
  }

  /**
   * Update data kesehatan
   *
   * @param int $idInput
   * @param array $data
   * @return array
   */
  public function updateHealthData(int $idInput, array $data): array
  {
    // Set validation rules from the HealthInput model
    $this->validation->setRules($this->healthInputModel->getValidationRules());

    if (!$this->validation->run($data)) {
      return [
        'success' => false,
        'message' => 'Validasi gagal',
        'errors' => $this->validation->getErrors()
      ];
    }

    // Hitung BMI
    $bmi = $this->healthInputModel->calculateBMI($data['berat_badan'], $data['tinggi_badan']);
    $bmiCategory = $this->healthInputModel->getBMICategory($bmi);

    // Tambahkan informasi BMI ke data
    $data['bmi'] = $bmi;
    $data['bmi_category'] = $bmiCategory;

    if ($this->healthInputModel->update($idInput, $data)) {
      return [
        'success' => true,
        'message' => 'Data kesehatan berhasil diperbarui!',
        'data' => [
          'bmi' => $bmi,
          'bmi_category' => $bmiCategory
        ]
      ];
    } else {
      return [
        'success' => false,
        'message' => 'Gagal memperbarui data kesehatan. Silakan coba lagi.',
        'errors' => $this->healthInputModel->errors()
      ];
    }
  }

  /**
   * Hapus data kesehatan
   *
   * @param int $idInput
   * @return array
   */
  public function deleteHealthData(int $idInput): array
  {
    if ($this->healthInputModel->delete($idInput)) {
      return [
        'success' => true,
        'message' => 'Data kesehatan berhasil dihapus!'
      ];
    } else {
      return [
        'success' => false,
        'message' => 'Gagal menghapus data kesehatan. Silakan coba lagi.'
      ];
    }
  }

  /**
   * Analisis kesehatan berdasarkan data terbaru
   *
   * @param array $healthData
   * @return array
   */
  public function analyzeHealthData(array $healthData): array
  {
    $analysis = [
      'bmi_status' => $healthData['bmi_category'],
      'blood_pressure_status' => $this->analyzeBloodPressure($healthData['td_sistolik'], $healthData['td_diastolik']),
      'blood_sugar_status' => $this->analyzeBloodSugar($healthData['kadar_gula_darah']),
      'recommendations' => []
    ];

    // Generate recommendations based on analysis
    $analysis['recommendations'] = $this->generateRecommendations($analysis);

    return $analysis;
  }

  /**
   * Analisis tekanan darah
   */
  private function analyzeBloodPressure(int $sistolik, int $diastolik): string
  {
    if ($sistolik < 120 && $diastolik < 80) {
      return 'Normal';
    } elseif ($sistolik < 130 && $diastolik < 80) {
      return 'Elevated';
    } elseif ($sistolik < 140 || $diastolik < 90) {
      return 'Stage 1 Hypertension';
    } else {
      return 'Stage 2 Hypertension';
    }
  }

  /**
   * Analisis kadar gula darah
   */
  private function analyzeBloodSugar(int $gulaDarah): string
  {
    if ($gulaDarah < 100) {
      return 'Normal';
    } elseif ($gulaDarah < 126) {
      return 'Pre-diabetes';
    } else {
      return 'Diabetes';
    }
  }

  /**
   * Generate rekomendasi berdasarkan analisis
   */
  private function generateRecommendations(array $analysis): array
  {
    $recommendations = [];

    // BMI recommendations
    if ($analysis['bmi_status'] === 'Kurus') {
      $recommendations[] = 'Pertimbangkan untuk menambah berat badan dengan diet sehat dan olahraga';
    } elseif ($analysis['bmi_status'] === 'Gemuk' || $analysis['bmi_status'] === 'Obesitas') {
      $recommendations[] = 'Pertimbangkan diet rendah kalori untuk menurunkan berat badan';
    }

    // Blood pressure recommendations
    if (strpos($analysis['blood_pressure_status'], 'Hypertension') !== false) {
      $recommendations[] = 'Konsultasikan dengan dokter untuk tekanan darah tinggi';
      $recommendations[] = 'Pertimbangkan diet rendah garam';
    }

    // Blood sugar recommendations
    if ($analysis['blood_sugar_status'] === 'Pre-diabetes' || $analysis['blood_sugar_status'] === 'Diabetes') {
      $recommendations[] = 'Konsultasikan dengan dokter untuk kadar gula darah';
      $recommendations[] = 'Pertimbangkan diet DM (Diabetes Melitus)';
    }

    return $recommendations;
  }

  /**
   * Generate rekomendasi diet menggunakan algoritma SAW
   *
   * @param int $idInput
   * @param array $healthData
   * @return array
   */
  public function generateDietRecommendation(int $idInput, array $healthData): array
  {
    try {
      // Hitung rekomendasi menggunakan SAW
      $sawResult = $this->sawService->calculateRecommendation($healthData);

      $bestRecommendation = $sawResult['recommendation'];

      // Generate target kalori
      $targetCalories = $this->sawService->generateTargetCalories($healthData, $bestRecommendation['alternative_name']);

      // Generate catatan rekomendasi
      $notes = $this->sawService->generateRecommendationNotes($sawResult['analysis'], $bestRecommendation['alternative_name']);

      // Ambil data makanan dan jadwal berdasarkan jenis diet
      $jenisDietCode = $bestRecommendation['alternative_code']; // A1, A2, A3
      $schedules = $this->foodScheduleModel->getByDietType($jenisDietCode);
      $foodRecommendations = $this->foodRecommendationModel->getByDietType($jenisDietCode);

      // Simpan rekomendasi ke database
      $recommendationData = [
        'id_input' => $idInput,
        'jenis_diet' => $bestRecommendation['alternative_name'],
        'target_kalori' => $targetCalories,
        'catatan' => $notes,
        'status' => 'baru',
        'tanggal_rekomendasi' => date('Y-m-d H:i:s')
      ];

      // Tambahkan schedules dan food_recommendations ke saw_result
      $sawResultWithData = $sawResult;
      if ($schedules !== false && $schedules !== null) {
        $sawResultWithData['schedules'] = $schedules;
      }
      if ($foodRecommendations !== false && $foodRecommendations !== null) {
        $sawResultWithData['food_recommendations'] = $foodRecommendations;
      }

      // Encode saw_result sebagai JSON
      $recommendationData['saw_result'] = json_encode($sawResultWithData);

      if ($this->dietRecommendationModel->insert($recommendationData)) {
        $recommendationData['id_rekomendasi'] = $this->dietRecommendationModel->getInsertID();
        $recommendationData['saw_result'] = $sawResultWithData;

        return $recommendationData;
      } else {
        return [
          'error' => 'Gagal menyimpan rekomendasi',
          'saw_result' => $sawResult
        ];
      }
    } catch (\Exception $e) {
      return [
        'error' => 'Gagal generate rekomendasi: ' . $e->getMessage()
      ];
    }
  }

  /**
   * Ambil rekomendasi diet berdasarkan user ID
   *
   * @param int $userId
   * @param int|null $limit
   * @return array
   */
  public function getDietRecommendationsByUserId(int $userId, ?int $limit = null): array
  {
    return $this->dietRecommendationModel->findByUserId($userId, $limit);
  }

  /**
   * Ambil rekomendasi terbaru berdasarkan user ID
   *
   * @param int $userId
   * @return array|null
   */
  public function getLatestDietRecommendationByUserId(int $userId): ?array
  {
    $recommendations = $this->dietRecommendationModel->findByUserId($userId);
    if (empty($recommendations)) {
      return null;
    }

    $latest = $recommendations[0];

    // Decode saw_result dari JSON jika ada
    if (isset($latest['saw_result']) && !empty($latest['saw_result'])) {
      $sawResult = json_decode($latest['saw_result'], true);

      if ($sawResult && isset($sawResult['recommendation']['alternative_code'])) {
        $jenisDietCode = $sawResult['recommendation']['alternative_code'];

        // Extract schedules and food_recommendations from saw_result
        $latest['schedules'] = $sawResult['schedules'] ?? [];
        $latest['food_recommendations'] = $sawResult['food_recommendations'] ?? [];
        $latest['saw_result'] = $sawResult;
      }
    }

    return $latest;
  }

  /**
   * Update status rekomendasi
   *
   * @param int $idRekomendasi
   * @param string $status
   * @return array
   */
  public function updateRecommendationStatus(int $idRekomendasi, string $status): array
  {
    if ($this->dietRecommendationModel->updateStatus($idRekomendasi, $status)) {
      return [
        'success' => true,
        'message' => 'Status rekomendasi berhasil diperbarui!'
      ];
    } else {
      return [
        'success' => false,
        'message' => 'Gagal memperbarui status rekomendasi.'
      ];
    }
  }

  /**
   * Hitung statistik rekomendasi
   *
   * @param int $userId
   * @return array
   */
  public function getRecommendationStats(int $userId): array
  {
    $recommendations = $this->getDietRecommendationsByUserId($userId);

    $stats = [
      'total_recommendations' => count($recommendations),
      'new_recommendations' => 0,
      'completed_recommendations' => 0,
      'diet_types' => []
    ];

    foreach ($recommendations as $rec) {
      if ($rec['status'] === 'baru') {
        $stats['new_recommendations']++;
      } elseif ($rec['status'] === 'selesai') {
        $stats['completed_recommendations']++;
      }

      $dietType = $rec['jenis_diet'];
      if (!isset($stats['diet_types'][$dietType])) {
        $stats['diet_types'][$dietType] = 0;
      }
      $stats['diet_types'][$dietType]++;
    }

    return $stats;
  }
}
