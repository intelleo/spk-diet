<?php

namespace Config;

use CodeIgniter\Config\BaseService;


class Services extends BaseService
{

    public static function twig($getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('twig');
        }

        $loader = new \Twig\Loader\FilesystemLoader(APPPATH . 'Views');

        $twig = new \Twig\Environment($loader, [
            'cache' => false, // disable cache sepenuhnya untuk development
            'debug' => true, // aktifkan debug
            'auto_reload' => true, // reload template otomatis saat ada perubahan
            'autoescape' => 'html', // biar aman dari XSS
        ]);

        // Tambahkan global variable (optional)
        $twig->addGlobal('base_url', base_url());

        // Tambahkan fungsi base_url untuk Twig
        $twig->addFunction(new \Twig\TwigFunction('base_url', function ($path = '') {
            return base_url($path);
        }));
        $twig->addFunction(new \Twig\TwigFunction('site_url', function ($path = '') {
            return site_url($path);
        }));

        return $twig;
    }

    /**
     * AuthService - Service untuk authentication
     */
    public static function authService($getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('authService');
        }

        return new \App\Services\AuthService();
    }

    /**
     * HealthInputService - Service untuk data kesehatan
     */
    public static function healthInputService($getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('healthInputService');
        }

        return new \App\Services\HealthInputService();
    }

    /**
     * SAWService - Service untuk algoritma SAW
     */
    public static function sawService($getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('sawService');
        }

        return new \App\Services\SAWService();
    }

    /**
     * RiwayatService - Service untuk riwayat rekomendasi
     */
    public static function riwayatService($getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('riwayatService');
        }

        return new \App\Services\RiwayatService();
    }
}
