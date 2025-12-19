<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Auth::login');
$routes->get('/dashboard', 'Dashboard::index');
$routes->post('/auth/process_login', 'Auth::process_login');
$routes->get('/auth/logout', 'Auth::logout');
