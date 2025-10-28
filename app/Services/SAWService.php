<?php

namespace App\Services;

class SAWService
{
  // Kriteria dan bobot sesuai dokumen
  private $criteria = [
    'C1' => ['name' => 'Usia', 'weight' => 0.05, 'type' => 'cost'],
    'C2' => ['name' => 'Berat Badan', 'weight' => 0.15, 'type' => 'cost'],
    'C3' => ['name' => 'Tinggi Badan', 'weight' => 0.05, 'type' => 'benefit'],
    'C4' => ['name' => 'Kadar Gula Darah', 'weight' => 0.20, 'type' => 'cost'],
    'C5' => ['name' => 'Tekanan Sistolik', 'weight' => 0.15, 'type' => 'cost'],
    'C6' => ['name' => 'Tekanan Diastolik', 'weight' => 0.10, 'type' => 'cost'],
    'C7' => ['name' => 'Kegiatan Harian', 'weight' => 0.10, 'type' => 'benefit'],
    'C8' => ['name' => 'Alergi', 'weight' => 0.10, 'type' => 'cost'],
    'C9' => ['name' => 'Riwayat Penyakit', 'weight' => 0.10, 'type' => 'cost']
  ];

  // Alternatif diet
  private $alternatives = [
    'A1' => ['name' => 'Diet Rendah Garam', 'description' => 'Untuk penderita hipertensi'],
    'A2' => ['name' => 'Diet DM', 'description' => 'Untuk penderita diabetes'],
    'A3' => ['name' => 'Diet Rendah Kalori', 'description' => 'Untuk penderita obesitas']
  ];

  // Matriks evaluasi alternatif berdasarkan kriteria (rating 1-100)
  // Setiap alternatif memiliki rating yang berbeda untuk setiap kriteria
  private $alternativesMatrix = [
    'A1' => [ // Diet Rendah Garam - fokus pada tekanan darah
      'C1' => 80, // Usia
      'C2' => 70, // Berat Badan
      'C3' => 80, // Tinggi Badan
      'C4' => 60, // Kadar Gula Darah
      'C5' => 90, // Tekanan Sistolik (prioritas)
      'C6' => 90, // Tekanan Diastolik (prioritas)
      'C7' => 70, // Kegiatan Harian
      'C8' => 75, // Alergi
      'C9' => 70  // Riwayat Penyakit
    ],
    'A2' => [ // Diet DM - fokus pada gula darah
      'C1' => 70,
      'C2' => 70,
      'C3' => 75,
      'C4' => 90, // Kadar Gula Darah (prioritas)
      'C5' => 70,
      'C6' => 70,
      'C7' => 75,
      'C8' => 70,
      'C9' => 75
    ],
    'A3' => [ // Diet Rendah Kalori - fokus pada berat badan
      'C1' => 75,
      'C2' => 90, // Berat Badan (prioritas)
      'C3' => 85,
      'C4' => 70,
      'C5' => 70,
      'C6' => 70,
      'C7' => 80, // Kegiatan Harian (prioritas)
      'C8' => 75,
      'C9' => 70
    ]
  ];

  /**
   * Hitung rekomendasi diet menggunakan algoritma SAW
   *
   * @param array $healthData Data kesehatan user
   * @return array Hasil rekomendasi
   */
  public function calculateRecommendation(array $healthData): array
  {
    // 1. Hitung IMT dari berat dan tinggi badan
    $bmi = $this->calculateBMI($healthData['berat_badan'], $healthData['tinggi_badan']);

    // 2. Konversi data kesehatan ke rating (0-100)
    $ratings = $this->convertToRatings([
      'usia' => $healthData['usia'],
      'berat_badan' => $healthData['berat_badan'],
      'tinggi_badan' => $healthData['tinggi_badan'],
      'gula_darah' => $healthData['kadar_gula_darah'],
      'sistolik' => $healthData['td_sistolik'],
      'diastolik' => $healthData['td_diastolik'],
      'kegiatan_harian' => $healthData['kegiatan_harian'] ?? 'sedang', // Default jika tidak ada
      'alergi' => $healthData['alergi'] ?? '', // Default jika tidak ada
      'riwayat_penyakit' => $healthData['riwayat_penyakit'] ?? '' // Default jika tidak ada
    ]);

    // 3. Hitung nilai preferensi untuk setiap alternatif
    $preferences = $this->calculatePreferences($ratings);

    // 4. Ranking alternatif
    $ranking = $this->rankAlternatives($preferences);

    // 5. Ambil rekomendasi terbaik
    $bestRecommendation = $ranking[0];

    return [
      'recommendation' => $bestRecommendation,
      'ranking' => $ranking,
      'ratings' => $ratings,
      'bmi' => $bmi,
      'bmi_category' => $this->getBMICategory($bmi),
      'analysis' => $this->analyzeHealthData($healthData, $bmi)
    ];
  }

  /**
   * Hitung BMI
   */
  private function calculateBMI(float $beratBadan, float $tinggiBadan): float
  {
    $tinggiMeter = $tinggiBadan / 100;
    return round($beratBadan / ($tinggiMeter * $tinggiMeter), 2);
  }

  /**
   * Konversi data kesehatan ke rating (0-100)
   */
  private function convertToRatings(array $data): array
  {
    return [
      'C1' => $this->getAgeRating($data['usia']),
      'C2' => $this->getWeightRating($data['berat_badan']),
      'C3' => $this->getHeightRating($data['tinggi_badan']),
      'C4' => $this->getBloodSugarRating($data['gula_darah']),
      'C5' => $this->getSystolicRating($data['sistolik']),
      'C6' => $this->getDiastolicRating($data['diastolik']),
      'C7' => $this->getActivityRating($data['kegiatan_harian']),
      'C8' => $this->getAllergyRating($data['alergi']),
      'C9' => $this->getMedicalHistoryRating($data['riwayat_penyakit'])
    ];
  }

  /**
   * Rating berdasarkan usia
   */
  private function getAgeRating(int $usia): int
  {
    if ($usia < 30) return 60;
    if ($usia <= 40) return 70;
    if ($usia <= 50) return 80;
    if ($usia <= 60) return 90;
    return 95;
  }

  /**
   * Rating berdasarkan berat badan
   */
  private function getWeightRating(float $beratBadan): int
  {
    if ($beratBadan < 50) return 40;      // Terlalu kurus
    if ($beratBadan < 60) return 60;      // Kurus
    if ($beratBadan < 70) return 80;      // Normal rendah
    if ($beratBadan < 80) return 100;     // Normal (terbaik)
    if ($beratBadan < 90) return 70;      // Gemuk ringan
    if ($beratBadan < 100) return 50;     // Gemuk sedang
    return 30;                            // Obesitas
  }

  /**
   * Rating berdasarkan tinggi badan
   */
  private function getHeightRating(float $tinggiBadan): int
  {
    if ($tinggiBadan < 150) return 40;     // Terlalu pendek
    if ($tinggiBadan < 160) return 60;     // Pendek
    if ($tinggiBadan < 170) return 80;     // Normal rendah
    if ($tinggiBadan < 180) return 100;    // Normal (terbaik)
    if ($tinggiBadan < 190) return 80;     // Tinggi
    return 60;                            // Terlalu tinggi
  }

  /**
   * Rating berdasarkan kegiatan harian
   */
  private function getActivityRating(string $kegiatanHarian): int
  {
    // Rating berdasarkan tingkat aktivitas
    $ratings = [
      'rendah' => 40,    // Rendah (Sedentary)
      'sedang' => 70,    // Sedang (Moderate)
      'tinggi' => 100    // Tinggi (Aktif)
    ];

    return $ratings[$kegiatanHarian] ?? 50;
  }

  /**
   * Rating berdasarkan alergi
   */
  private function getAllergyRating(string $alergi): int
  {
    // Convert comma-separated string to array
    $alergiArray = explode(',', $alergi);

    // Jumlah alergi yang dimiliki
    $count = count(array_filter($alergiArray, function ($item) {
      return !empty($item);
    }));

    // Rating berdasarkan jumlah alergi
    if ($count == 0) return 100;         // Tidak ada alergi
    if ($count == 1) return 80;          // 1 alergi
    if ($count == 2) return 60;          // 2 alergi
    if ($count == 3) return 40;          // 3 alergi
    if ($count == 4) return 25;          // 4 alergi
    return 10;                            // 5+ alergi
  }

  /**
   * Rating berdasarkan riwayat penyakit
   */
  private function getMedicalHistoryRating(string $riwayatPenyakit): int
  {
    // Convert comma-separated string to array
    $riwayatArray = explode(',', $riwayatPenyakit);

    // Jumlah riwayat yang dimiliki
    $count = count(array_filter($riwayatArray, function ($item) {
      return !empty($item);
    }));

    // Rating berdasarkan jumlah riwayat
    if ($count == 0) return 100; // Tidak ada riwayat
    if ($count == 1) return 80;  // 1 riwayat
    if ($count == 2) return 60;  // 2 riwayat
    if ($count == 3) return 40;  // 3 riwayat
    if ($count == 4) return 25;  // 4 riwayat
    return 10;                    // 5+ riwayat
  }

  /**
   * Rating berdasarkan kadar gula darah sesuai dataset
   */
  private function getBloodSugarRating(int $gulaDarah): int
  {
    if ($gulaDarah < 100) return 100;     // Normal: < 100 mg/dL
    if ($gulaDarah < 126) return 60;      // Prediabetes: 100-125 mg/dL
    return 20;                             // Diabetes: ≥ 126 mg/dL
  }

  /**
   * Rating berdasarkan tekanan darah sistolik sesuai dataset
   */
  private function getSystolicRating(int $sistolik): int
  {
    if ($sistolik < 120) return 100;      // Normal: < 120
    if ($sistolik < 130) return 70;       // 120-129
    if ($sistolik < 140) return 40;       // 130-139
    return 20;                             // ≥ 140 (Hipertensi)
  }

  /**
   * Rating berdasarkan tekanan darah diastolik sesuai dataset
   */
  private function getDiastolicRating(int $diastolik): int
  {
    if ($diastolik < 80) return 100;       // Normal: < 80
    if ($diastolik < 90) return 70;       // 80-89
    if ($diastolik < 100) return 40;      // 90-99
    return 20;                             // ≥ 100 (Hipertensi)
  }

  /**
   * Hitung nilai preferensi untuk setiap alternatif
   */
  private function calculatePreferences(array $ratings): array
  {
    $preferences = [];

    foreach ($this->alternatives as $altKey => $alternative) {
      $totalScore = 0;
      $details = [];

      foreach ($this->criteria as $critKey => $criterion) {
        // Gunakan rating dari user untuk kriteria kesehatan
        $userRating = $ratings[$critKey];

        // Gunakan rating dari matriks alternatif untuk kecocokan diet
        $alternativRating = $this->alternativesMatrix[$altKey][$critKey];

        // Kombinasi: rating user × rating alternatif / 100
        // Semakin tinggi rating user dan rating alternatif, semakin tinggi skor
        $combinedRating = ($userRating * $alternativRating) / 100;

        $weight = $criterion['weight'];
        $score = $combinedRating * $weight;

        $totalScore += $score;
        $details[$critKey] = [
          'name' => $criterion['name'],
          'rating' => $userRating,
          'alt_rating' => $alternativRating,
          'combined_rating' => round($combinedRating, 2),
          'weight' => $weight,
          'score' => round($score, 4)
        ];
      }

      $preferences[$altKey] = [
        'alternative_code' => $altKey,  // A1, A2, A3
        'alternative_name' => $alternative['name'],
        'alternative_description' => $alternative['description'],
        'total_score' => round($totalScore, 4),
        'details' => $details
      ];
    }

    return $preferences;
  }

  /**
   * Ranking alternatif berdasarkan nilai preferensi
   */
  private function rankAlternatives(array $preferences): array
  {
    // Urutkan berdasarkan total score (descending)
    uasort($preferences, function ($a, $b) {
      return $b['total_score'] <=> $a['total_score'];
    });

    $ranking = [];
    $rank = 1;

    foreach ($preferences as $altKey => $preference) {
      $ranking[] = [
        'rank' => $rank,
        'alternative_code' => $preference['alternative_code'],
        'alternative_name' => $preference['alternative_name'],
        'alternative_description' => $preference['alternative_description'],
        'total_score' => $preference['total_score'],
        'details' => $preference['details']
      ];
      $rank++;
    }

    return $ranking;
  }

  /**
   * Kategori IMT berdasarkan dataset
   */
  private function getBMICategory(float $bmi): string
  {
    if ($bmi < 18.5) return 'Kurus';
    if ($bmi < 25) return 'Normal';
    if ($bmi < 30) return 'Gemuk';
    if ($bmi < 35) return 'Obesitas I';
    return 'Obesitas II+';
  }

  /**
   * Analisis data kesehatan
   */
  private function analyzeHealthData(array $healthData, float $bmi): array
  {
    return [
      'bmi_status' => $this->getBMICategory($bmi),
      'blood_pressure_status' => $this->analyzeBloodPressure($healthData['td_sistolik'], $healthData['td_diastolik']),
      'blood_sugar_status' => $this->analyzeBloodSugar($healthData['kadar_gula_darah']),
      'age_category' => $this->getAgeCategory($healthData['usia']),
      'weight_status' => $this->analyzeWeight($healthData['berat_badan']),
      'height_status' => $this->analyzeHeight($healthData['tinggi_badan']),
      'activity_status' => $this->analyzeActivity($healthData['kegiatan_harian'] ?? 'sedang'),
      'allergy_status' => $this->analyzeAllergy($healthData['alergi'] ?? ''),
      'medical_history_status' => $this->analyzeMedicalHistory($healthData['riwayat_penyakit'] ?? ''),
      'risk_factors' => $this->identifyRiskFactors($healthData, $bmi)
    ];
  }

  /**
   * Analisis berat badan
   */
  private function analyzeWeight(float $beratBadan): string
  {
    if ($beratBadan < 50) return 'Terlalu kurus';
    if ($beratBadan < 60) return 'Kurus';
    if ($beratBadan < 70) return 'Normal rendah';
    if ($beratBadan < 80) return 'Normal';
    if ($beratBadan < 90) return 'Gemuk ringan';
    if ($beratBadan < 100) return 'Gemuk sedang';
    return 'Obesitas';
  }

  /**
   * Analisis tinggi badan
   */
  private function analyzeHeight(float $tinggiBadan): string
  {
    if ($tinggiBadan < 150) return 'Terlalu pendek';
    if ($tinggiBadan < 160) return 'Pendek';
    if ($tinggiBadan < 170) return 'Normal rendah';
    if ($tinggiBadan < 180) return 'Normal';
    if ($tinggiBadan < 190) return 'Tinggi';
    return 'Terlalu tinggi';
  }

  /**
   * Analisis kegiatan harian sesuai dataset
   */
  private function analyzeActivity(string $kegiatanHarian): string
  {
    $activityMap = [
      'rendah' => 'Rendah (Sedentary) - Duduk lama di depan komputer',
      'sedang' => 'Sedang (Moderate) - Jalan kaki, mengajar, pekerjaan lapangan ringan',
      'tinggi' => 'Tinggi (Aktif) - Aktivitas fisik berat, sering olahraga'
    ];

    return $activityMap[$kegiatanHarian] ?? 'Tidak diketahui';
  }

  /**
   * Analisis alergi sesuai dataset
   */
  private function analyzeAllergy(string $alergi): string
  {
    if (empty($alergi)) return 'Tidak ada alergi';

    $alergiArray = explode(',', $alergi);
    $alergiCount = count(array_filter($alergiArray, function ($item) {
      return !empty(trim($item));
    }));

    $alergiNames = [
      'seafood' => 'Seafood',
      'telur' => 'Telur',
      'susu' => 'Susu Sapi/Laktosa',
      'kacang' => 'Kacang Tanah',
      'gluten' => 'Gluten'
    ];

    $detected = [];
    foreach ($alergiArray as $item) {
      $item = trim($item);
      if (!empty($item) && isset($alergiNames[$item])) {
        $detected[] = $alergiNames[$item];
      }
    }

    if (empty($detected)) return 'Tidak ada alergi';
    return implode(', ', $detected);
  }

  /**
   * Analisis riwayat penyakit sesuai dataset
   */
  private function analyzeMedicalHistory(string $riwayatPenyakit): string
  {
    if (empty($riwayatPenyakit)) return 'Tidak ada riwayat penyakit';

    $riwayatArray = explode(',', $riwayatPenyakit);
    $riwayatCount = count(array_filter($riwayatArray, function ($item) {
      return !empty(trim($item));
    }));

    $riwayatNames = [
      'kolesterol' => 'Kolesterol Tinggi',
      'asam_urat' => 'Asam Urat',
      'maag' => 'Maag / Asam Lambung',
      'anemia' => 'Anemia',
      'ginjal' => 'Ginjal Ringan',
      'diabetes_turunan' => 'Diabetes Turunan',
      'hipertensi_turunan' => 'Hipertensi Turunan'
    ];

    $detected = [];
    foreach ($riwayatArray as $item) {
      $item = trim($item);
      if (!empty($item) && isset($riwayatNames[$item])) {
        $detected[] = $riwayatNames[$item];
      }
    }

    if (empty($detected)) return 'Tidak ada riwayat penyakit';
    return implode(', ', $detected);
  }

  /**
   * Analisis tekanan darah sesuai dataset
   */
  private function analyzeBloodPressure(int $sistolik, int $diastolik): string
  {
    if ($sistolik < 120 && $diastolik < 80) {
      return 'Normal';
    } elseif ($sistolik < 130 && $diastolik < 90) {
      return 'Elevated';
    } elseif ($sistolik < 140 && $diastolik < 100) {
      return 'Stage 1 Hypertension';
    } else {
      return 'Stage 2 Hypertension (Kritis)';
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
      return 'Prediabetes';
    } else {
      return 'Diabetes';
    }
  }

  /**
   * Kategori usia
   */
  private function getAgeCategory(int $usia): string
  {
    if ($usia < 30) return 'Muda';
    if ($usia < 50) return 'Dewasa';
    if ($usia < 65) return 'Pra-lansia';
    return 'Lansia';
  }

  /**
   * Identifikasi faktor risiko
   */
  private function identifyRiskFactors(array $healthData, float $bmi): array
  {
    $riskFactors = [];

    // BMI risk
    if ($bmi >= 30) {
      $riskFactors[] = 'Obesitas';
    } elseif ($bmi >= 25) {
      $riskFactors[] = 'Kelebihan berat badan';
    } elseif ($bmi < 18.5) {
      $riskFactors[] = 'Kekurangan berat badan';
    }

    // Blood pressure risk
    if ($healthData['td_sistolik'] >= 140 || $healthData['td_diastolik'] >= 90) {
      $riskFactors[] = 'Hipertensi';
    }

    // Blood sugar risk
    if ($healthData['kadar_gula_darah'] >= 126) {
      $riskFactors[] = 'Diabetes';
    } elseif ($healthData['kadar_gula_darah'] >= 100) {
      $riskFactors[] = 'Pre-diabetes';
    }

    // Age risk
    if ($healthData['usia'] >= 65) {
      $riskFactors[] = 'Usia lanjut';
    }

    return $riskFactors;
  }

  /**
   * Generate target kalori berdasarkan rekomendasi diet
   */
  public function generateTargetCalories(array $healthData, string $dietType): int
  {
    $bmi = $this->calculateBMI($healthData['berat_badan'], $healthData['tinggi_badan']);
    $usia = $healthData['usia'];
    $jenisKelamin = $healthData['jenis_kelamin'];

    // BMR (Basal Metabolic Rate) menggunakan rumus Harris-Benedict
    if ($jenisKelamin === 'L') {
      $bmr = 88.362 + (13.397 * $healthData['berat_badan']) + (4.799 * $healthData['tinggi_badan']) - (5.677 * $usia);
    } else {
      $bmr = 447.593 + (9.247 * $healthData['berat_badan']) + (3.098 * $healthData['tinggi_badan']) - (4.330 * $usia);
    }

    // Base kalori berdasarkan aktivitas
    $kegiatanHarian = $healthData['kegiatan_harian'] ?? 'sedang';
    $baseCalories = [
      'rendah' => 1000,   // Sedentary
      'sedang' => 1200,   // Moderate
      'tinggi' => 1400    // Aktif
    ];

    $targetCalories = $baseCalories[$kegiatanHarian] ?? 1200;

    // Adjust berdasarkan jenis diet
    switch ($dietType) {
      case 'Diet Rendah Kalori':
        return max(800, $targetCalories - 200); // ± 900-1.100
      case 'Diet DM':
        return max(800, $targetCalories + 200); // ± 1.200-1.400
      case 'Diet Rendah Garam':
        return $targetCalories; // ± 1.000-1.200
      default:
        return $targetCalories;
    }
  }

  /**
   * Generate catatan rekomendasi
   */
  public function generateRecommendationNotes(array $analysis, string $dietType): string
  {
    $notes = [];

    // BMI notes
    if ($analysis['bmi_status'] === 'Obesitas I' || $analysis['bmi_status'] === 'Obesitas II' || $analysis['bmi_status'] === 'Obesitas III') {
      $notes[] = "BMI menunjukkan obesitas. Diet rendah kalori direkomendasikan untuk menurunkan berat badan.";
    } elseif ($analysis['bmi_status'] === 'Gemuk') {
      $notes[] = "BMI menunjukkan kelebihan berat badan. Perlu kontrol kalori dan olahraga teratur.";
    } elseif ($analysis['bmi_status'] === 'Kurus') {
      $notes[] = "BMI menunjukkan kekurangan berat badan. Perlu asupan kalori yang cukup.";
    }

    // Blood pressure notes
    if (strpos($analysis['blood_pressure_status'], 'Hypertension') !== false) {
      $notes[] = "Tekanan darah tinggi terdeteksi. Diet rendah garam sangat direkomendasikan.";
    }

    // Blood sugar notes
    if ($analysis['blood_sugar_status'] === 'Diabetes') {
      $notes[] = "Kadar gula darah tinggi. Diet DM (Diabetes Melitus) diperlukan untuk mengontrol gula darah.";
    } elseif ($analysis['blood_sugar_status'] === 'Pre-diabetes') {
      $notes[] = "Kadar gula darah menunjukkan pre-diabetes. Perlu kontrol karbohidrat dan gula.";
    }

    // Risk factors
    if (!empty($analysis['risk_factors'])) {
      $notes[] = "Faktor risiko yang teridentifikasi: " . implode(', ', $analysis['risk_factors']) . ".";
    }

    // Diet specific notes
    switch ($dietType) {
      case 'Diet Rendah Garam':
        $notes[] = "Batasi konsumsi garam maksimal 1 sendok teh per hari. Hindari makanan olahan dan fast food.";
        break;
      case 'Diet DM':
        $notes[] = "Kontrol asupan karbohidrat kompleks. Makan dalam porsi kecil tapi sering (5-6 kali sehari).";
        break;
      case 'Diet Rendah Kalori':
        $notes[] = "Fokus pada makanan tinggi serat dan protein. Hindari makanan berlemak dan tinggi gula.";
        break;
    }

    return implode(' ', $notes);
  }
}
