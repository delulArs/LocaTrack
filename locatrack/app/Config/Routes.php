<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

# ---------- WEB (HTML) ----------
$routes->get('/', 'Home::index');
$routes->get('login', 'Home::login');
$routes->post('login', 'AuthController::login');
$routes->get('register', 'Home::register');
$routes->post('register', 'AuthController::register');
$routes->get('logout', 'Home::logout');
$routes->get('dashboard', 'Home::dashboard', ['filter' => 'auth']);

# PRODUCTS  (vendor)
$routes->group('products', ['filter' => 'auth'], function ($r) {
    $r->get('/', 'ProductController::index');
    $r->post('save', 'ProductController::save');
    $r->post('delete/(:num)', 'ProductController::delete/$1');
});

# ORDERS  (customer)
$routes->group('orders', ['filter' => 'auth'], function ($r) {
    $r->get('/', 'OrderController::index');
    $r->post('create', 'OrderController::create');
    $r->post('cancel/(:num)', 'OrderController::cancel/$1');
});

# ADMIN  (HTML CRUD)
$routes->group('admin', ['filter' => 'auth'], function ($r) {
    $r->get('users', 'AdminController::users');
    $r->post('users/save', 'AdminController::saveUser');
    $r->post('users/delete/(:num)', 'AdminController::deleteUser/$1');
    $r->get('vendors', 'AdminController::vendors');
    $r->get('vendors/approve/(:num)', 'AdminController::approveVendor/$1');
    $r->get('products', 'AdminController::products');
    $r->get('orders', 'AdminController::orders');
});

# LIVE MAP
$routes->get('map', function () {
    return view('map'); }, ['filter' => 'auth']);

# ---------- API (JSON) ----------
$routes->group('api', ['namespace' => 'App\Controllers\Api'], function ($r) {
    $r->post('register', 'Auth::register');
    $r->post('login', 'Auth::login');
    $r->group('', ['filter' => 'auth'], function ($r) {
        $r->resource('products');
        $r->resource('vendors');
        $r->resource('orders');
        $r->post('orders/(:num)/status', 'Orders::setStatus/$1');
    });
});