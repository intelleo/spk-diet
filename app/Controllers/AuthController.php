<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class AuthController extends BaseController
{
    protected $authService;

    public function __construct()
    {
        $this->authService = service('authService');
    }

    /**
     * Tampilkan halaman login/register
     */
    public function index()
    {
        // Jika sudah login, redirect ke home
        if ($this->authService->isLoggedIn()) {
            return redirect()->to('/');
        }

        $twig = service('twig');

        echo $twig->render('Auth.twig', [
            'title' => 'Login & Register',
            'current_user' => $this->authService->getCurrentUser()
        ]);
    }

    /**
     * Proses login
     */
    public function login()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $result = $this->authService->login($username, $password);

        if ($result['success']) {
            return $this->response->setJSON([
                'success' => true,
                'message' => $result['message'],
                'redirect' => base_url('/')
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => $result['message']
            ]);
        }
    }

    /**
     * Proses register
     */
    public function register()
    {
        $data = [
            'username' => $this->request->getPost('username'),
            'password' => $this->request->getPost('password'),
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'foto' => $this->request->getPost('foto')
        ];

        $result = $this->authService->register($data);

        if ($result['success']) {
            return $this->response->setJSON([
                'success' => true,
                'message' => $result['message'],
                'redirect' => base_url('/auth')
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => $result['message'],
                'errors' => $result['errors'] ?? []
            ]);
        }
    }

    /**
     * Proses logout
     */
    public function logout()
    {
        $result = $this->authService->logout();

        if ($result['success']) {
            return redirect()->to('/auth')->with('message', $result['message']);
        } else {
            return redirect()->to('/')->with('error', $result['message']);
        }
    }

    /**
     * Cek status login (untuk AJAX)
     */
    public function checkLogin()
    {
        $isLoggedIn = $this->authService->isLoggedIn();
        $currentUser = $this->authService->getCurrentUser();

        return $this->response->setJSON([
            'is_logged_in' => $isLoggedIn,
            'user' => $currentUser
        ]);
    }
}
