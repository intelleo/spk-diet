<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class DashboardController extends BaseController
{
    protected $authService;
    protected $healthInputService;
    protected $riwayatService;

    public function __construct()
    {
        $this->authService = service('authService');
        $this->healthInputService = service('healthInputService');
        $this->riwayatService = service('riwayatService');
    }

    /**
     * Tampilkan halaman dashboard utama
     */
    public function index()
    {
        // Cek apakah user sudah login
        if (!$this->authService->isLoggedIn()) {
            return redirect()->to('/auth')->with('error', 'Silakan login terlebih dahulu');
        }

        $twig = service('twig');
        $currentUser = $this->authService->getCurrentUser();

        // Ambil data kesehatan terbaru
        $latestHealthData = $this->healthInputService->getLatestHealthDataByUserId($currentUser['id_user']);

        // Ambil rekomendasi terbaru
        $latestRecommendation = $this->healthInputService->getLatestDietRecommendationByUserId($currentUser['id_user']);

        // Ambil statistik rekomendasi
        $recommendationStats = $this->healthInputService->getRecommendationStats($currentUser['id_user']);

        // Ambil aktivitas terbaru (data kesehatan dan rekomendasi)
        $recentActivities = $this->getRecentActivities($currentUser['id_user']);

        echo $twig->render('dashboard.twig', [
            'title' => 'Dashboard - SPK Diet',
            'current_user' => $currentUser,
            'page_title' => 'Dashboard',
            'latest_health_data' => $latestHealthData,
            'latest_recommendation' => $latestRecommendation,
            'recommendation_stats' => $recommendationStats,
            'recent_activities' => $recentActivities,
            'breadcrumb' => [
                ['name' => 'Dashboard', 'url' => base_url('/dashboard'), 'active' => true]
            ]
        ]);
    }

    /**
     * Ambil aktivitas terbaru user
     */
    private function getRecentActivities($userId)
    {
        $activities = [];

        // Ambil data kesehatan terbaru (5 terakhir)
        $healthInputs = $this->healthInputService->getHealthDataByUserId($userId, 5);
        foreach ($healthInputs as $health) {
            $activities[] = [
                'type' => 'health_input',
                'title' => 'Input Data Kesehatan',
                'description' => 'Berat: ' . $health['berat_badan'] . 'kg, Tinggi: ' . $health['tinggi_badan'] . 'cm',
                'date' => $health['tanggal_input'],
                'icon' => 'ri-heart-pulse-line',
                'color' => 'text-blue-600',
                'bg_color' => 'bg-blue-100'
            ];
        }

        // Ambil rekomendasi terbaru (5 terakhir)
        $recommendations = $this->healthInputService->getDietRecommendationsByUserId($userId, 5);
        foreach ($recommendations as $rec) {
            $activities[] = [
                'type' => 'recommendation',
                'title' => 'Rekomendasi Diet',
                'description' => $rec['jenis_diet'] . ' - ' . $rec['target_kalori'] . ' kalori/hari',
                'date' => $rec['tanggal_rekomendasi'],
                'icon' => 'ri-lightbulb-line',
                'color' => 'text-green-600',
                'bg_color' => 'bg-green-100'
            ];
        }

        // Urutkan berdasarkan tanggal (terbaru dulu)
        usort($activities, function ($a, $b) {
            return strtotime($b['date']) - strtotime($a['date']);
        });

        // Ambil 8 aktivitas terbaru
        return array_slice($activities, 0, 8);
    }

    /**
     * Tampilkan halaman input data kesehatan
     */
    public function healthInput()
    {
        if (!$this->authService->isLoggedIn()) {
            return redirect()->to('/auth')->with('error', 'Silakan login terlebih dahulu');
        }

        $twig = service('twig');
        $currentUser = $this->authService->getCurrentUser();

        // Ambil data kesehatan terbaru jika ada
        $latestHealthData = $this->healthInputService->getLatestHealthDataByUserId($currentUser['id_user']);

        echo $twig->render('health-input.twig', [
            'title' => 'Input Data Kesehatan - SPK Diet',
            'current_user' => $currentUser,
            'page_title' => 'Input Data Kesehatan',
            'latest_health_data' => $latestHealthData,
            'breadcrumb' => [
                ['name' => 'Dashboard', 'url' => base_url('/dashboard'), 'active' => false],
                ['name' => 'Input Data Kesehatan', 'url' => base_url('/dashboard/health-input'), 'active' => true]
            ]
        ]);
    }

    /**
     * Proses simpan data kesehatan
     */
    public function saveHealthData()
    {
        if (!$this->authService->isLoggedIn()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Silakan login terlebih dahulu'
            ]);
        }

        $currentUser = $this->authService->getCurrentUser();

        // Log all POST data untuk debugging
        $postData = $this->request->getPost();
        log_message('debug', 'POST Data Received: ' . json_encode($postData));

        $data = [
            'id_user' => $currentUser['id_user'],
            'usia' => $this->request->getPost('usia'),
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
            'berat_badan' => $this->request->getPost('berat_badan'),
            'tinggi_badan' => $this->request->getPost('tinggi_badan'),
            'kadar_gula_darah' => $this->request->getPost('kadar_gula_darah'),
            'td_sistolik' => $this->request->getPost('td_sistolik'),
            'td_diastolik' => $this->request->getPost('td_diastolik'),
            'kegiatan_harian' => $this->request->getPost('kegiatan_harian') ?? '',
            'alergi' => $this->request->getPost('alergi') ?? '',
            'riwayat_penyakit' => $this->request->getPost('riwayat_penyakit') ?? ''
        ];

        // Log processed data
        log_message('debug', 'Processed Data: ' . json_encode($data));

        $result = $this->healthInputService->saveHealthData($data);

        // Log result
        log_message('debug', 'Save Result: ' . json_encode($result));

        return $this->response->setJSON($result);
    }

    /**
     * Tampilkan halaman riwayat data kesehatan
     */
    public function healthHistory()
    {
        if (!$this->authService->isLoggedIn()) {
            return redirect()->to('/auth')->with('error', 'Silakan login terlebih dahulu');
        }

        $twig = service('twig');
        $currentUser = $this->authService->getCurrentUser();

        // Ambil semua data kesehatan user
        $healthHistory = $this->healthInputService->getHealthDataByUserId($currentUser['id_user']);

        echo $twig->render('health-history.twig', [
            'title' => 'Riwayat Data Kesehatan - SPK Diet',
            'current_user' => $currentUser,
            'page_title' => 'Riwayat Data Kesehatan',
            'health_history' => $healthHistory,
            'breadcrumb' => [
                ['name' => 'Dashboard', 'url' => base_url('/dashboard'), 'active' => false],
                ['name' => 'Riwayat Data Kesehatan', 'url' => base_url('/dashboard/health-history'), 'active' => true]
            ]
        ]);
    }

    /**
     * Tampilkan halaman rekomendasi diet
     */
    public function recommendations()
    {
        if (!$this->authService->isLoggedIn()) {
            return redirect()->to('/auth')->with('error', 'Silakan login terlebih dahulu');
        }

        $twig = service('twig');
        $currentUser = $this->authService->getCurrentUser();

        // Ambil rekomendasi terbaru
        $latestRecommendation = $this->healthInputService->getLatestDietRecommendationByUserId($currentUser['id_user']);

        // Ambil data makanan dan jadwal untuk rekomendasi terbaru
        $schedules = [];
        $foodRecommendations = [];

        if ($latestRecommendation && isset($latestRecommendation['saw_result']['recommendation']['alternative_code'])) {
            $jenisDietCode = $latestRecommendation['saw_result']['recommendation']['alternative_code'];

            $foodScheduleModel = new \App\Models\DietFoodSchedule();
            $foodRecommendationModel = new \App\Models\DietFoodRecommendation();

            $schedules = $foodScheduleModel->getByDietType($jenisDietCode);
            $foodRecommendations = $foodRecommendationModel->getByDietType($jenisDietCode);
        }

        // Tambahkan ke latest recommendation
        if ($latestRecommendation) {
            $latestRecommendation['schedules'] = $schedules;
            $latestRecommendation['food_recommendations'] = $foodRecommendations;
        }

        // Ambil semua rekomendasi
        $recommendations = $this->healthInputService->getDietRecommendationsByUserId($currentUser['id_user']);

        // Ambil statistik rekomendasi
        $recommendationStats = $this->healthInputService->getRecommendationStats($currentUser['id_user']);

        echo $twig->render('recommendations.twig', [
            'title' => 'Rekomendasi Diet - SPK Diet',
            'current_user' => $currentUser,
            'page_title' => 'Rekomendasi Diet',
            'latest_recommendation' => $latestRecommendation,
            'recommendations' => $recommendations,
            'recommendation_stats' => $recommendationStats,
            'breadcrumb' => [
                ['name' => 'Dashboard', 'url' => base_url('/dashboard'), 'active' => false],
                ['name' => 'Rekomendasi Diet', 'url' => base_url('/dashboard/recommendations'), 'active' => true]
            ]
        ]);
    }

    /**
     * Update status rekomendasi
     */
    public function updateRecommendationStatus()
    {
        if (!$this->authService->isLoggedIn()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Silakan login terlebih dahulu'
            ]);
        }

        $idRekomendasi = $this->request->getPost('id_rekomendasi') ?? $this->request->getJSON(true)['id_rekomendasi'] ?? null;
        $status = $this->request->getPost('status') ?? $this->request->getJSON(true)['status'] ?? null;

        if (!$idRekomendasi || !$status) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Data tidak lengkap'
            ]);
        }

        $result = $this->healthInputService->updateRecommendationStatus($idRekomendasi, $status);

        return $this->response->setJSON($result);
    }

    /**
     * Tampilkan halaman riwayat rekomendasi
     */
    public function riwayat()
    {
        if (!$this->authService->isLoggedIn()) {
            return redirect()->to('/auth')->with('error', 'Silakan login terlebih dahulu');
        }

        $twig = service('twig');
        $currentUser = $this->authService->getCurrentUser();

        // Ambil semua rekomendasi diet user
        $allRecommendations = $this->healthInputService->getDietRecommendationsByUserId($currentUser['id_user']);

        // Format data untuk riwayat
        $riwayatData = [];
        $healthInputModel = new \App\Models\HealthInput();

        foreach ($allRecommendations as $rec) {
            // Ambil data health input berdasarkan id_input
            $healthInput = $healthInputModel->find($rec['id_input']);

            if ($healthInput) {
                // Hitung BMI
                $bmi = $healthInputModel->calculateBMI($healthInput['berat_badan'], $healthInput['tinggi_badan']);
                $bmiCategory = $healthInputModel->getBMICategory($bmi);

                $riwayatData[] = [
                    'id_rekomendasi' => $rec['id_rekomendasi'],
                    'id_riwayat' => $rec['id_rekomendasi'], // Untuk compatibility dengan view
                    'id_input' => $rec['id_input'],
                    'jenis_diet' => $rec['jenis_diet'],
                    'target_kalori' => $rec['target_kalori'],
                    'catatan' => $rec['catatan'],
                    'status' => $rec['status'],
                    'tanggal_rekomendasi' => $rec['tanggal_rekomendasi'],
                    'tanggal_input' => $healthInput['tanggal_input'],
                    'usia' => $healthInput['usia'],
                    'jenis_kelamin' => $healthInput['jenis_kelamin'],
                    'berat_badan' => $healthInput['berat_badan'],
                    'tinggi_badan' => $healthInput['tinggi_badan'],
                    'kadar_gula_darah' => $healthInput['kadar_gula_darah'],
                    'td_sistolik' => $healthInput['td_sistolik'],
                    'td_diastolik' => $healthInput['td_diastolik'],
                    'bmi' => $bmi,
                    'bmi_category' => $bmiCategory,
                    'waktu_cek_formatted' => date('d/m/Y H:i', strtotime($rec['tanggal_rekomendasi'])),
                    'tanggal_rekomendasi_formatted' => date('d/m/Y H:i', strtotime($rec['tanggal_rekomendasi'])),
                    'tanggal_input_formatted' => date('d/m/Y H:i', strtotime($healthInput['tanggal_input']))
                ];
            }
        }

        // Hitung statistik
        $riwayatStats = [
            'total_riwayat' => count($riwayatData),
            'riwayat_hari_ini' => 0,
            'riwayat_minggu_ini' => 0,
            'riwayat_bulan_ini' => 0
        ];

        $today = date('Y-m-d');
        $thisWeek = date('Y-m-d', strtotime('-7 days'));
        $thisMonth = date('Y-m-d', strtotime('-30 days'));

        foreach ($riwayatData as $item) {
            $tanggal = date('Y-m-d', strtotime($item['tanggal_rekomendasi']));

            if ($tanggal === $today) $riwayatStats['riwayat_hari_ini']++;
            if ($tanggal >= $thisWeek) $riwayatStats['riwayat_minggu_ini']++;
            if ($tanggal >= $thisMonth) $riwayatStats['riwayat_bulan_ini']++;
        }

        echo $twig->render('riwayat.twig', [
            'title' => 'Riwayat Rekomendasi - SPK Diet',
            'current_user' => $currentUser,
            'page_title' => 'Riwayat Rekomendasi Diet',
            'riwayat_data' => $riwayatData,
            'riwayat_stats' => $riwayatStats,
            'breadcrumb' => [
                ['name' => 'Dashboard', 'url' => base_url('/dashboard'), 'active' => false],
                ['name' => 'Riwayat Rekomendasi', 'url' => base_url('/dashboard/riwayat'), 'active' => true]
            ]
        ]);
    }

    /**
     * Tampilkan detail riwayat
     */
    public function detailRiwayat($idRiwayat)
    {
        if (!$this->authService->isLoggedIn()) {
            return redirect()->to('/auth')->with('error', 'Silakan login terlebih dahulu');
        }

        $twig = service('twig');
        $currentUser = $this->authService->getCurrentUser();

        // Ambil detail rekomendasi berdasarkan ID rekomendasi
        $dietRecommendationModel = new \App\Models\DietRecommendation();
        $healthInputModel = new \App\Models\HealthInput();

        $rec = $dietRecommendationModel->find($idRiwayat);

        if (!$rec) {
            return redirect()->to('/dashboard/riwayat')->with('error', 'Data rekomendasi tidak ditemukan');
        }

        // Ambil data health input - pastikan return array
        $healthInput = $healthInputModel->find($rec['id_input']);

        if (!$healthInput) {
            return redirect()->to('/dashboard/riwayat')->with('error', 'Data kesehatan tidak ditemukan');
        }

        // Convert to array if needed
        if (is_object($healthInput)) {
            $healthInput = (array)$healthInput;
        }
        if (is_object($rec)) {
            $rec = (array)$rec;
        }

        // Hitung BMI
        $bmi = $healthInputModel->calculateBMI($healthInput['berat_badan'], $healthInput['tinggi_badan']);
        $bmiCategory = $healthInputModel->getBMICategory($bmi);

        // Gabungkan data
        $riwayat = array_merge($rec, $healthInput);
        $riwayat['waktu_cek'] = $rec['tanggal_rekomendasi'];
        $riwayat['waktu_cek_formatted'] = date('d/m/Y H:i:s', strtotime($rec['tanggal_rekomendasi']));
        $riwayat['tanggal_rekomendasi_formatted'] = date('d/m/Y H:i:s', strtotime($rec['tanggal_rekomendasi']));
        $riwayat['tanggal_input_formatted'] = date('d/m/Y H:i:s', strtotime($healthInput['tanggal_input']));
        $riwayat['bmi'] = $bmi;
        $riwayat['bmi_category'] = $bmiCategory;

        // Decode saw_result dan extract schedules + food_recommendations
        if (isset($rec['saw_result']) && !empty($rec['saw_result'])) {
            $sawResult = json_decode($rec['saw_result'], true);

            if ($sawResult) {
                $riwayat['saw_result'] = $sawResult;
                $riwayat['schedules'] = $sawResult['schedules'] ?? [];
                $riwayat['food_recommendations'] = $sawResult['food_recommendations'] ?? [];
            }
        }

        echo $twig->render('riwayat-detail.twig', [
            'title' => 'Detail Riwayat - SPK Diet',
            'current_user' => $currentUser,
            'page_title' => 'Detail Riwayat',
            'riwayat' => $riwayat,
            'bmi' => $bmi,
            'bmi_category' => $bmiCategory,
            'breadcrumb' => [
                ['name' => 'Dashboard', 'url' => base_url('/dashboard'), 'active' => false],
                ['name' => 'Riwayat Rekomendasi', 'url' => base_url('/dashboard/riwayat'), 'active' => false],
                ['name' => 'Detail Riwayat', 'url' => base_url('/dashboard/riwayat/detail/' . $idRiwayat), 'active' => true]
            ]
        ]);
    }

    /**
     * Tambahkan log riwayat saat user melihat rekomendasi
     */
    public function addRiwayatLog()
    {
        if (!$this->authService->isLoggedIn()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Silakan login terlebih dahulu'
            ]);
        }

        $currentUser = $this->authService->getCurrentUser();
        $idRekomendasi = $this->request->getPost('id_rekomendasi') ?? $this->request->getJSON(true)['id_rekomendasi'] ?? null;

        if (!$idRekomendasi) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'ID Rekomendasi tidak ditemukan'
            ]);
        }

        $result = $this->riwayatService->addHistory($currentUser['id_user'], $idRekomendasi);

        return $this->response->setJSON($result);
    }
}
