<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// --- HALAMAN UTAMA (LANDING PAGE) ---
// Kalau belum login -> Muncul CV (Tamu)
// Kalau sudah login -> Masuk Dashboard
$routes->get('/', 'Home::index');


// --- OTENTIKASI (LOGIN/LOGOUT) ---
// PERBAIKAN: Arahkan '/auth' langsung ke 'Auth::login' (bukan index)
$routes->get('/auth', 'Auth::login');
$routes->get('/auth/login', 'Auth::login');
$routes->post('/auth/process_login', 'Auth::process_login');
$routes->get('/auth/logout', 'Auth::logout');


// --- DASHBOARD (BACKEND) ---
$routes->get('/dashboard', 'Dashboard::index');


// --- FITUR AKTIVITAS (CRUD) ---
$routes->get('/aktivitas/create', 'Aktivitas::create');
$routes->post('/aktivitas/store', 'Aktivitas::store');
$routes->get('/aktivitas/edit/(:num)', 'Aktivitas::edit/$1');
$routes->post('/aktivitas/update/(:num)', 'Aktivitas::update/$1');
$routes->get('/aktivitas/delete/(:num)', 'Aktivitas::delete/$1');


// --- FITUR PROFIL (CRUD BIODATA & PENDIDIKAN) ---
$routes->get('/profil/edit', 'Profil::edit');
$routes->post('/profil/update', 'Profil::update');

$routes->post('/profil/add_pendidikan', 'Profil::add_pendidikan');
$routes->post('/profil/update_pendidikan/(:num)', 'Profil::update_pendidikan/$1');
$routes->get('/profil/delete_pendidikan/(:num)', 'Profil::delete_pendidikan/$1');


// --- FITUR CV (FRONTEND PUBLIK) ---
$routes->get('/cv', 'Profil::index');
$routes->get('/cv/tampil/(:num)', 'Profil::tampil/$1');

$routes->get('/dashboard', 'Dashboard::index');
$routes->get('/dashboard/load_data', 'Dashboard::load_data');

$routes->get('/aktivitas/toggle/(:num)', 'Aktivitas::toggle_status/$1');

// --- UPDATE ROUTE PROFIL ---
$routes->get('/profil/edit', 'Profil::edit');
$routes->post('/profil/update', 'Profil::update');

// PENDIDIKAN
$routes->post('/profil/save_pendidikan', 'Profil::save_pendidikan'); // Gabungan Add & Update
$routes->get('/profil/delete_pendidikan/(:num)', 'Profil::delete_pendidikan/$1');

// PENGALAMAN & ORGANISASI
$routes->post('/profil/save_pengalaman', 'Profil::save_pengalaman'); // Gabungan Add & Update
$routes->get('/profil/delete_pengalaman/(:num)', 'Profil::delete_pengalaman/$1');

// SKILL
$routes->post('/profil/add_skill', 'Profil::add_skill');
$routes->get('/profil/delete_skill/(:num)', 'Profil::delete_skill/$1');

// CV TAMPIL
$routes->get('/cv/tampil/(:num)', 'Profil::tampil/$1');
