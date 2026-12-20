<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ---------------------------------------------------------------
// Publik
// ---------------------------------------------------------------
$routes->get('/', 'AuthController::index');
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::attempt');
$routes->post('logout', 'AuthController::logout');

// ---------------------------------------------------------------
// Wajib login (admin & kasir)
// ---------------------------------------------------------------
$routes->group('', ['filter' => 'auth'], static function (RouteCollection $routes) {
    $routes->get('dashboard', 'DashboardController::index');

    // Kasir / POS
    $routes->get('pos', 'PosController::index');
    $routes->post('pos/checkout', 'PosController::checkout');

    // Produk (lihat saja)
    $routes->get('products', 'ProductController::index');
    $routes->get('products/low-stock', 'ProductController::lowStock');

    // Transaksi & struk
    $routes->get('transactions', 'TransactionController::index');
    $routes->get('transactions/show/(:num)', 'TransactionController::show/$1');
    $routes->get('transactions/receipt/(:num)', 'TransactionController::receipt/$1');

    // Profil
    $routes->get('profile', 'ProfileController::index');
    $routes->post('profile', 'ProfileController::update');
    $routes->post('profile/password', 'ProfileController::password');

    // -----------------------------------------------------------
    // Khusus admin
    // -----------------------------------------------------------
    $routes->group('', ['filter' => 'role:admin'], static function (RouteCollection $routes) {
        // Produk
        $routes->get('products/create', 'ProductController::create');
        $routes->post('products/store', 'ProductController::store');
        $routes->get('products/edit/(:num)', 'ProductController::edit/$1');
        $routes->post('products/update/(:num)', 'ProductController::update/$1');
        $routes->post('products/delete/(:num)', 'ProductController::delete/$1');
        $routes->get('products/stock/(:num)', 'ProductController::stock/$1');
        $routes->post('products/stock/(:num)', 'ProductController::stockUpdate/$1');

        // Kategori
        $routes->get('categories', 'CategoryController::index');
        $routes->get('categories/create', 'CategoryController::create');
        $routes->post('categories/store', 'CategoryController::store');
        $routes->get('categories/edit/(:num)', 'CategoryController::edit/$1');
        $routes->post('categories/update/(:num)', 'CategoryController::update/$1');
        $routes->post('categories/delete/(:num)', 'CategoryController::delete/$1');

        // Pembatalan transaksi
        $routes->post('transactions/cancel/(:num)', 'TransactionController::cancel/$1');

        // Laporan
        $routes->get('reports', 'ReportController::sales');
        $routes->get('reports/products', 'ReportController::products');
        $routes->get('reports/stock', 'ReportController::stock');

        // Pengguna
        $routes->get('users', 'UserController::index');
        $routes->get('users/create', 'UserController::create');
        $routes->post('users/store', 'UserController::store');
        $routes->get('users/edit/(:num)', 'UserController::edit/$1');
        $routes->post('users/update/(:num)', 'UserController::update/$1');
        $routes->post('users/delete/(:num)', 'UserController::delete/$1');

        // Pengaturan toko
        $routes->get('settings', 'SettingController::index');
        $routes->post('settings', 'SettingController::save');
    });
});
