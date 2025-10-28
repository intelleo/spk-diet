<?php

namespace App\Controllers;

class Home extends BaseController
{
    protected $authService;

    public function __construct()
    {
        $this->authService = service('authService');
    }

    public function index()
    {
        // Jika user sudah login, redirect ke dashboard
        if ($this->authService->isLoggedIn()) {
            return redirect()->to('/dashboard');
        }

        $twig = service('twig');

        echo $twig->render('home.twig', [
            'title' => 'SPK Diet - Sistem Pendukung Keputusan Diet',
            'description' => 'Sistem pendukung keputusan untuk membantu Anda menentukan diet yang tepat berdasarkan data kesehatan pribadi.',
            'features' => [
                [
                    'icon' => 'ri-heart-pulse-line',
                    'title' => 'Input Data Kesehatan',
                    'description' => 'Masukkan data kesehatan Anda seperti berat badan, tinggi badan, gula darah, dan tekanan darah.'
                ],
                [
                    'icon' => 'ri-lightbulb-line',
                    'title' => 'Rekomendasi Diet',
                    'description' => 'Dapatkan rekomendasi diet yang sesuai dengan kondisi kesehatan Anda.'
                ],
                [
                    'icon' => 'ri-history-line',
                    'title' => 'Riwayat Data',
                    'description' => 'Pantau perkembangan kesehatan Anda dari waktu ke waktu.'
                ],
                [
                    'icon' => 'ri-shield-check-line',
                    'title' => 'Aman & Terpercaya',
                    'description' => 'Data kesehatan Anda aman dan hanya digunakan untuk memberikan rekomendasi yang tepat.'
                ]
            ]
        ]);
    }
}
