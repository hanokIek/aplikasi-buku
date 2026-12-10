<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'BukuController::home');

$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attempt');
$routes->post('Auth/attempt', 'Auth::attempt');
$routes->post('auth/attempt', 'Auth::attempt');
$routes->get('register', 'Auth::register');
$routes->post('Auth/store', 'Auth::store');
$routes->get('logout', 'Auth::logout');

$routes->get('buku/home', 'BukuController::home');
$routes->get('buku/tentang', 'BukuController::tentang');

$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('buku', 'BukuController::index');
    $routes->get('buku/tambah', 'BukuController::tambah');
    $routes->post('buku/simpan', 'BukuController::simpan');
    $routes->get('buku/edit/(:num)', 'BukuController::edit/$1');
    $routes->post('buku/update/(:num)', 'BukuController::update/$1');
});
$routes->get('buku/hapus/(:num)', 'BukuController::hapus/$1', ['filter' => 'admin']);
