<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// Auth Routes
$routes->group('auth', function ($routes) {
  $routes->get('/', 'AuthController::index');
  $routes->post('login', 'AuthController::login');
  $routes->post('register', 'AuthController::register');
  $routes->get('logout', 'AuthController::logout');
  $routes->get('check', 'AuthController::checkLogin');
});

// Profile Routes (Protected)
$routes->group('profile', function ($routes) {
  $routes->get('/', 'ProfileController::index');
  $routes->post('update', 'ProfileController::update');
  $routes->post('update-foto', 'ProfileController::updateFoto');
  $routes->post('change-password', 'ProfileController::changePassword');
  $routes->get('refresh-session', 'ProfileController::refreshSession');
});

// Dashboard Routes (Protected)
$routes->group('dashboard', function ($routes) {
  $routes->get('/', 'DashboardController::index');
});

// Health Input Routes (Protected)
$routes->group('health-input', function ($routes) {
  $routes->get('/', 'DashboardController::healthInput');
  $routes->post('save', 'DashboardController::saveHealthData');
});

// Health History Routes (Protected)
$routes->group('health-history', function ($routes) {
  $routes->get('/', 'DashboardController::healthHistory');
});

// Recommendations Routes (Protected)
$routes->group('recommendations', function ($routes) {
  $routes->get('/', 'DashboardController::recommendations');
  $routes->post('update-status', 'DashboardController::updateRecommendationStatus');
});

// Riwayat Routes (Protected)
$routes->group('riwayat', function ($routes) {
  $routes->get('/', 'DashboardController::riwayat');
  $routes->get('detail/(:num)', 'DashboardController::detailRiwayat/$1');
  $routes->post('add-log', 'DashboardController::addRiwayatLog');
});
