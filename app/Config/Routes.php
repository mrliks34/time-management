<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// Halaman Utama langsung ke Login
$routes->get('/', 'Auth::login');

// Tambahin ini biar alamat /auth/login dikenali
$routes->get('/auth/login', 'Auth::login');

// Proses Login (POST)
$routes->post('/auth/process_login', 'Auth::process_login');

// Dashboard
$routes->get('/dashboard', 'Dashboard::index');

// Logout
$routes->get('/auth/logout', 'Auth::logout');

$routes->get('/aktivitas/create', 'Aktivitas::create');
$routes->post('/aktivitas/store', 'Aktivitas::store');
$routes->get('/aktivitas/delete/(:num)', 'Aktivitas::delete/$1');
