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

$routes->get('/profil/edit', 'Profil::edit');
$routes->post('/profil/update', 'Profil::update');

$routes->post('/profil/add_pendidikan', 'Profil::add_pendidikan');
$routes->post('/profil/update_pendidikan/(:num)', 'Profil::update_pendidikan/$1'); // Jalur Edit Baru
$routes->get('/profil/delete_pendidikan/(:num)', 'Profil::delete_pendidikan/$1');

$routes->get('/aktivitas/edit/(:num)', 'Aktivitas::edit/$1');
$routes->post('/aktivitas/update/(:num)', 'Aktivitas::update/$1');

$routes->get('/cv', 'Profil::index');

$routes->get('/cv/tampil/(:num)', 'Profil::tampil/$1');
