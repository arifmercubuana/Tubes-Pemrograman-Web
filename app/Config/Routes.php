<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ====================================================================
// RUTE PUBLIK — Bisa diakses tanpa login
// ====================================================================

// Root URL redirect ke login
$routes->get('/', function() {
    return redirect()->to('/login');
});

// Halaman Login (GET = tampilkan form, POST = proses login)
$routes->get('/login',  'AuthController::index');
$routes->post('/login', 'AuthController::login');

// Halaman Register (GET = tampilkan form, POST = proses register)
$routes->get('/register',  'AuthController::registerForm');
$routes->post('/register', 'AuthController::register');

// Logout
$routes->get('/logout', 'AuthController::logout');


// ====================================================================
// RUTE TERPROTEKSI — Wajib login (menggunakan filter 'authguard')
// ====================================================================

$routes->group('', ['filter' => 'authguard'], function($routes) {

    // Dashboard
    $routes->get('/dashboard', 'DashboardController::index');

    // ----------------------------------------------------------------
    // Kategori (CRUD)
    // ----------------------------------------------------------------
    $routes->get('/category',              'CategoryController::index');
    $routes->get('/category/create',       'CategoryController::create');
    $routes->post('/category/store',       'CategoryController::store');
    $routes->get('/category/edit/(:num)',  'CategoryController::edit/$1');
    $routes->post('/category/update/(:num)', 'CategoryController::update/$1');
    $routes->get('/category/delete/(:num)', 'CategoryController::delete/$1');

    // ----------------------------------------------------------------
    // Transaksi (CRUD)
    // ----------------------------------------------------------------
    $routes->get('/transaction',                 'TransactionController::index');
    $routes->get('/transaction/create',          'TransactionController::create');
    $routes->post('/transaction/store',          'TransactionController::store');
    $routes->get('/transaction/edit/(:num)',     'TransactionController::edit/$1');
    $routes->post('/transaction/update/(:num)',  'TransactionController::update/$1');
    $routes->get('/transaction/delete/(:num)',   'TransactionController::delete/$1');
});

// ====================================================================
// RUTE ADMIN — Wajib login + role admin (menggunakan filter 'adminguard')
// ====================================================================

$routes->group('admin', ['filter' => 'adminguard'], function($routes) {

    // ----------------------------------------------------------------
    // Manajemen User (CRUD)
    // ----------------------------------------------------------------
    $routes->get('users',                  'AdminController::index');
    $routes->get('users/create',           'AdminController::create');
    $routes->post('users/store',           'AdminController::store');
    $routes->get('users/edit/(:num)',      'AdminController::edit/$1');
    $routes->post('users/update/(:num)',   'AdminController::update/$1');
    $routes->get('users/delete/(:num)',    'AdminController::delete/$1');
});